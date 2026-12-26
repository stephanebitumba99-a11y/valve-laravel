<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Models\Publication;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PublicationController extends Controller
{
    private const VERSION_KEY = 'publications:version';
    private const TTL = 300; // 5 minutes

    public function index(Request $request): JsonResponse
    {
        $perPage = min(max($request->integer('per_page', 10), 1), 50);

        $key = 'publications:index:' . md5(json_encode([
            $this->version(),
            $request->getSchemeAndHttpHost(),
            $request->query('search'),
            $request->query('category'),
            $request->query('degre_urgence'),
            $perPage,
            $request->integer('page', 1),
        ]));

        $publications = $this->cached($key, fn () => Publication::query()
            ->when($request->search, fn ($q, $s) => $q->where(fn ($q) => $q
                ->where('titre', 'like', "%{$s}%")
                ->orWhere('reference', 'like', "%{$s}%")
                ->orWhere('texte', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->when($request->degre_urgence, fn ($q, $v) => $q->where('degre_urgence', $v))
            ->latest()
            ->paginate($perPage)
            ->toArray());

        return response()->json($publications);
    }

    public function store(StorePublicationRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('piece_jointe')) {
            $data['piece_jointe'] = $request->file('piece_jointe')->store('pieces_jointes', 'public');
        }

        $publication = Publication::create($data);

        $this->invalider();

        return response()->json($publication, 201);
    }

    public function show(Publication $publication): JsonResponse
    {
        return response()->json($publication);
    }

    public function update(UpdatePublicationRequest $request, Publication $publication): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('piece_jointe')) {
            if ($publication->piece_jointe) {
                Storage::disk('public')->delete($publication->piece_jointe);
            }
            $data['piece_jointe'] = $request->file('piece_jointe')->store('pieces_jointes', 'public');
        }

        $publication->update($data);

        $this->invalider();

        return response()->json($publication);
    }

    public function destroy(Publication $publication): JsonResponse
    {
        if ($publication->piece_jointe) {
            Storage::disk('public')->delete($publication->piece_jointe);
        }

        $publication->delete();

        $this->invalider();

        return response()->json(['message' => 'Publication supprimée.']);
    }

    /** Version courante du cache ; '0' si le cache est indisponible. */
    private function version(): string
    {
        try {
            return (string) Cache::get(self::VERSION_KEY, '0');
        } catch (Throwable $e) {
            return '0';
        }
    }

    /** Lit le cache ; si indisponible, interroge directement MySQL. */
    private function cached(string $key, Closure $callback): mixed
    {
        try {
            return Cache::remember($key, self::TTL, $callback);
        } catch (Throwable $e) {
            Log::warning('Cache indisponible : ' . $e->getMessage());
            return $callback();
        }
    }

    /** Change la version : toutes les anciennes entrées deviennent inutilisées. */
    private function invalider(): void
    {
        try {
            Cache::forever(self::VERSION_KEY, (string) microtime(true));
        } catch (Throwable $e) {
            Log::warning('Invalidation du cache impossible : ' . $e->getMessage());
        }
    }
}
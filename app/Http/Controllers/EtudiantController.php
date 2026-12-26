<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;
use App\Models\Etudiant;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class EtudiantController extends Controller
{
    private const VERSION_KEY = 'etudiants:version';
    private const TTL = 300; // 5 minutes

    public function index(Request $request): JsonResponse
    {
        $key = 'etudiants:index:' . md5(json_encode([
            $this->version(),
            $request->getSchemeAndHttpHost(),
            $request->integer('page', 1),
        ]));

        $etudiants = $this->cached($key, fn () => Etudiant::latest()
            ->paginate(15)
            ->toArray());

        return response()->json($etudiants);
    }

    public function store(StoreEtudiantRequest $request): JsonResponse
    {
        $etudiant = Etudiant::create($request->validated());

        $this->invalider();

        return response()->json($etudiant, 201);
    }

    public function show(Etudiant $etudiant): JsonResponse
    {
        return response()->json($etudiant->load('commentaires'));
    }

    public function update(UpdateEtudiantRequest $request, Etudiant $etudiant): JsonResponse
    {
        $etudiant->update($request->validated());

        $this->invalider();

        return response()->json($etudiant);
    }

    public function destroy(Etudiant $etudiant): JsonResponse
    {
        $etudiant->delete();

        $this->invalider();

        return response()->json(['message' => 'Étudiant supprimé.']);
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

    /** Change la version : les anciennes entrées ne sont plus utilisées. */
    private function invalider(): void
    {
        try {
            Cache::forever(self::VERSION_KEY, (string) microtime(true));
        } catch (Throwable $e) {
            Log::warning('Invalidation du cache impossible : ' . $e->getMessage());
        }
    }
}
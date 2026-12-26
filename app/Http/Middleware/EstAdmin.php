<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EstAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->role === 'admin', 403, 'Accès réservé à l\'administration.');

        return $next($request);
    }
}
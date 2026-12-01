<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Dipakai sebagai `admin` (default: admin saja) atau `role:admin,kasir`.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $roles = $roles ?: ['admin'];

        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Halaman ini hanya untuk admin.');
        }

        return $next($request);
    }
}
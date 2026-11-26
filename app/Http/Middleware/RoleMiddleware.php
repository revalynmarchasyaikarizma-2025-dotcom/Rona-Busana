<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->role) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        if (!in_array($user->role->nama_role, $roles)) {
            abort(403, 'Akses ditolak. Kamu tidak memiliki izin.');
        }

        return $next($request);
    }
}

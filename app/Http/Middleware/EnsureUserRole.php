<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        abort_unless($user?->role === $role, 403);
        abort_if($role === 'penghuni' && ! $user->tenant()->exists(), 403, 'Akun belum terhubung dengan data penghuni. Hubungi admin kos.');

        return $next($request);
    }
}

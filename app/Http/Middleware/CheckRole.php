<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $hasRequiredRole = $user !== null && in_array($user->role, $roles, true);
        $hasTemporaryPetugasAccess = $user !== null
            && in_array('petugas', $roles, true)
            && $user->hasActiveTemporaryAdminAccess();

        if (! $hasRequiredRole && ! $hasTemporaryPetugasAccess) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}

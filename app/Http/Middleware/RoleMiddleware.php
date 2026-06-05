<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        $user = auth()->user();

        if (!$user) {

            abort(401);
        }

        if (!$user->isActive()) {

            abort(403);
        }

        $userRole = strtolower(
            $user->role?->kode_role
        );

        $allowedRoles = array_map(
            fn($role) => strtolower($role),
            $roles
        );

        if (!in_array($userRole, $allowedRoles)) {

            abort(403);
        }

        return $next($request);
    }
}
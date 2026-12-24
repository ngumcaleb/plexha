<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $wantsJson = $request->is('api/*') || $request->expectsJson();

        if (! $user) {
            return $wantsJson ? response()->json(['message' => 'Unauthenticated.'], 401) : abort(401);
        }

        $allowed = array_map(
            fn (string $role) => UserRole::tryFrom($role),
            $roles
        );

        if (! in_array($user->role, $allowed, true)) {
            return $wantsJson
                ? response()->json(['message' => 'You do not have permission to perform this action.'], 403)
                : abort(403);
        }

        return $next($request);
    }
}

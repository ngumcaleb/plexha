<?php

namespace App\Http\Middleware;

use App\Enums\UserStatus;
use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $wantsJson = $request->is('api/*') || $request->expectsJson();

        if (! $user) {
            return $wantsJson ? response()->json(['message' => 'Unauthenticated.'], 401) : abort(401);
        }

        if ($user->status !== UserStatus::Active) {
            if ($request->hasSession()) {
                auth()->guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            $token = $user->currentAccessToken();
            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }

            auth()->forgetGuards();

            if (! $wantsJson) {
                return redirect()->route($request->is('student*') ? 'student.login' : ($request->is('business*') ? 'business.login' : 'admin.login'))
                    ->withErrors(['email' => 'Your account is not active. Please contact support.']);
            }

            return response()->json(['message' => 'Your account is not active. Please contact support.'], 403);
        }

        return $next($request);
    }
}

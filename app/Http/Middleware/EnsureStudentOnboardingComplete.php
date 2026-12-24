<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentOnboardingComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->routeIs('student.*')
            || $request->routeIs('student.onboarding', 'student.onboarding.complete')) {
            return $next($request);
        }

        $profile = $request->user()?->studentProfile;
        if (! ($profile?->preferences['onboarding_completed'] ?? false)) {
            return redirect()->route('student.onboarding');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $ecole = $user->ecole;

        if (!$ecole || $ecole->hasCompletedOnboarding()) {
            return $next($request);
        }

        if ($request->routeIs('onboarding.*', 'logout')) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'error' => 'Veuillez terminer la configuration initiale de votre établissement.',
            ], 403);
        }

        return redirect()
            ->route('onboarding.index')
            ->with('info', 'Terminez la configuration de votre établissement pour accéder à l\'application.');
    }
}

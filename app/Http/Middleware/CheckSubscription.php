<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $ecole = Auth::user()->ecole;

        if (!$ecole || $ecole->canUseApplication()) {
            return $next($request);
        }

        if ($request->routeIs('subscription.*', 'onboarding.*', 'logout')) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'error' => 'Votre essai gratuit est terminé. Passez en Premium pour continuer.',
            ], 403);
        }

        return redirect()
            ->route('subscription.upgrade')
            ->with('error', 'Votre essai gratuit de 30 jours est terminé. Passez en Premium pour continuer à utiliser OptiSchool.');
    }
}

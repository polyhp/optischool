<?php

namespace App\Http\Middleware;

use App\Services\SchoolYearService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveYearForMutations
{
    /** Routes autorisées en mode consultation (lecture ou changement d'année affichée). */
    protected array $exemptRoutes = [
        'settings.switch-year',
        'settings.update-active-year',
        'onboarding.*',
        'logout',
        'admin.logo',
        'auth.check-access',
        'presences.load-students',
        'notes.load-details',
        'notes.check-existing',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || $request->isMethodSafe()) {
            return $next($request);
        }

        foreach ($this->exemptRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                return $next($request);
            }
        }

        if (!SchoolYearService::isViewingInactiveYear()) {
            return $next($request);
        }

        $message = 'Vous consultez une année scolaire non active. Définissez-la comme année active dans les paramètres pour pouvoir ajouter ou modifier des données.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => $message], 403);
        }

        return redirect()
            ->back()
            ->with('error', $message);
    }
}

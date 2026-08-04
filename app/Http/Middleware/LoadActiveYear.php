<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\AnneeScolaire;
use App\Services\SchoolYearService;
use Symfony\Component\HttpFoundation\Response;

class LoadActiveYear
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $ecole = $user->ecole;

            View::share('onboardingLocked', $ecole && !$ecole->hasCompletedOnboarding());

            if (!session()->has('active_annee_id')) {
                $activeYearId = SchoolYearService::activeYearIdFromDb();

                if (!$activeYearId) {
                    $firstYear = AnneeScolaire::orderBy('libelle', 'desc')->first();
                    $activeYearId = $firstYear ? $firstYear->IdAnneeScolaire : null;
                }

                if ($activeYearId) {
                    session(['active_annee_id' => $activeYearId]);
                }
            }

            $activeYearId = session('active_annee_id');
            $activeAnnee = $activeYearId ? AnneeScolaire::find($activeYearId) : null;
            $allAnnees = $ecole
                ? AnneeScolaire::where('ecole_id', $ecole->id)->orderBy('libelle', 'desc')->get()
                : collect();

            View::share('activeAnnee', $activeAnnee);
            View::share('allAnnees', $allAnnees);
            View::share('isViewingInactiveYear', SchoolYearService::isViewingInactiveYear());
            View::share('dbActiveAnnee', SchoolYearService::activeAnnee());
        }

        return $next($request);
    }
}

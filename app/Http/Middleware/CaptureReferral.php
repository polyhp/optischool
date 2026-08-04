<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CaptureReferral
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if referral parameter is in query string (e.g. ?ref=POLY2026)
        if ($request->has('ref')) {
            $referralCode = $request->query('ref');
            
            // Ignore numeric school IDs or requests that specify a subscription plan
            if (!is_numeric($referralCode) && !$request->has('plan')) {
                // Store it in session
                session(['opti_referral_code' => $referralCode]);

                // Store it in a cookie (valid for 30 days)
                cookie()->queue('opti_referral_code', $referralCode, 60 * 24 * 30);
            }
        }

        // Automatic association for logged-in school admins
        if (Auth::check()) {
            $user = Auth::user();
            $ecole = $user->ecole;
            $code = session('opti_referral_code') ?? $request->cookie('opti_referral_code');

            if ($ecole && empty($ecole->referral_code) && !empty($code)) {
                $ecole->update(['referral_code' => $code]);
                logger("School {$ecole->id} automatically associated to commercial {$code} via middleware.");
            }
        }

        return $next($request);
    }
}

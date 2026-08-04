<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'super-admin') {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['error' => 'Accès réservé aux super-administrateurs.'], 403);
        }

        return redirect()->route('dashboard')->with('error', 'Accès réservé aux super-administrateurs.');
    }
}

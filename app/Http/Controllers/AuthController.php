<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show login view.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            $ecole = Auth::user()->ecole()->first();
            if ($ecole && !$ecole->hasCompletedOnboarding()) {
                return redirect()->route('onboarding.index')
                    ->with('info', 'Reprise de votre configuration à l\'étape : ' . $ecole->onboardingStepLabel() . '.');
            }

            return redirect()->route('dashboard');
        }
        return view('login');
    }

    /**
     * Handle authentication request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ]);

        // Support logging in with email OR username
        $loginType = filter_var($request->identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $request->identity,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Check if user is active
            if (isset($user->is_active) && !$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()
                    ->withInput($request->only('identity', 'remember'))
                    ->withErrors([
                        'identity' => 'Votre compte a été suspendu par l\'administrateur.',
                    ]);
            }

            // Check if school is active
            $ecole = $user->ecole()->first();
            if ($ecole && !$ecole->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()
                    ->withInput($request->only('identity', 'remember'))
                    ->withErrors([
                        'identity' => 'Votre établissement a été suspendu.',
                    ]);
            }

            // Log successful login
            SystemLog::create([
                'ecole_id' => $user->ecole_id,
                'user_id' => $user->id,
                'action' => "Connexion réussie de l'utilisateur '{$user->name}' (Rôle: {$user->role}).",
                'ip_address' => $request->ip(),
            ]);

            // If super-admin, redirect to super-admin dashboard
            if ($user->role === 'super-admin') {
                return redirect()->route('super-admin.dashboard');
            }

            if ($ecole && !$ecole->hasCompletedOnboarding()) {
                return redirect()->route('onboarding.index')
                    ->with('info', 'Reprise de votre configuration à l\'étape : ' . $ecole->onboardingStepLabel() . '.');
            }

            return redirect()->intended(route('dashboard'));
        }

        return redirect()->back()
            ->withInput($request->only('identity', 'remember'))
            ->withErrors([
                'identity' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
            ]);
    }

    /**
     * Terminate user session.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            SystemLog::create([
                'ecole_id' => $user->ecole_id,
                'user_id' => $user->id,
                'action' => "Déconnexion de l'utilisateur '{$user->name}'.",
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    public function checkPageAccess(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['has_access' => false]);
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json(['has_access' => false]);
        }

        // Fetch fresh user from DB to check if they still exist
        $dbUser = User::find($user->id);
        if (!$dbUser) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return response()->json(['has_access' => false]);
        }

        // Admins and Super-Admins have access to everything
        if ($dbUser->role === 'admin' || $dbUser->role === 'super-admin') {
            return response()->json(['has_access' => true]);
        }

        $path = $request->query('path');
        if (!$path) {
            return response()->json(['has_access' => true]);
        }

        // Clean leading slashes
        $path = ltrim($path, '/');

        // Block employees from accessing administrator-only paths
        if (str_starts_with($path, 'admin')) {
            return response()->json(['has_access' => false]);
        }

        $targetRefer = null;

        if (str_starts_with($path, 'apprenants')) {
            $targetRefer = 'creerApprenant.php';
        } elseif (str_starts_with($path, 'presences')) {
            $targetRefer = 'presence.php';
        } elseif (str_starts_with($path, 'paiements')) {
            $targetRefer = 'paie.php';
        } elseif (str_starts_with($path, 'notes')) {
            $targetRefer = 'note.php';
        } elseif (str_starts_with($path, 'bulletins')) {
            $targetRefer = 'bulletin.php';
        } elseif (str_starts_with($path, 'depenses')) {
            $targetRefer = 'depenses.php';
        } elseif (str_starts_with($path, 'salaires')) {
            $targetRefer = 'salaire.php';
        } elseif (str_starts_with($path, 'employes')) {
            $targetRefer = 'employes.php';
        } elseif (str_starts_with($path, 'lessons')) {
            $targetRefer = 'lessons.php';
        } elseif (str_starts_with($path, 'settings')) {
            $targetRefer = 'settings.php';
        }

        if ($targetRefer) {
            $submenu = \Illuminate\Support\Facades\DB::table('submenus')->where('refer', $targetRefer)->first();
            if ($submenu) {
                $hasPermission = \Illuminate\Support\Facades\DB::table('user_menu_permissions')
                    ->where('user_id', $user->id)
                    ->where('idsubmenu', $submenu->idsubmenu)
                    ->exists();

                if (!$hasPermission) {
                    return response()->json(['has_access' => false]);
                }
            }
        }

        return response()->json(['has_access' => true]);
    }
}

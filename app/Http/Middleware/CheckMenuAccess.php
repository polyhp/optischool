<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckMenuAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Fetch fresh user from DB to verify existence
        $dbUser = \App\Models\User::find($user->id);
        if (!$dbUser) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Votre compte a été supprimé ou désactivé.');
        }

        // Check if user is suspended
        if (isset($dbUser->is_active) && !$dbUser->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Votre compte a été suspendu par l\'administrateur.');
        }

        // Check if school is suspended
        $ecole = $dbUser->ecole()->first();
        if ($ecole && !$ecole->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->with('error', 'Votre établissement a été suspendu.');
        }

        // Redirect super-admins away from school-specific routes
        if ($dbUser->role === 'super-admin') {
            if ($request->is('super-admin*')) {
                return $next($request);
            }
            return redirect()->route('super-admin.dashboard');
        }

        // 1. Admins have access to everything
        if ($dbUser->role === 'admin' || ($dbUser->employe && $dbUser->employe->typeEmploye && strtolower($dbUser->employe->typeEmploye->libelletypesemploye) === 'admin')) {
            return $next($request);
        }

        $path = $request->path();

        // Parents : téléchargement / aperçu / signature / ajax-html du bulletin de leurs enfants (contrôle métier dans NoteController)
        if ($dbUser->role === 'parent' && (str_starts_with($path, 'bulletins/') || preg_match('#^bulletins/#', $path))) {
            return $next($request);
        }

        // Parents : téléchargement de leurs reçus de paiement en ligne (contrôle métier dans PaiementController)
        if ($dbUser->role === 'parent' && (str_starts_with($path, 'paiements/recu/') || preg_match('#^paiements/recu/#', $path))) {
            return $next($request);
        }

        // 2. Map request paths to submenu 'refer' values
        
        // Block employees from accessing administrator-only paths
        if (str_starts_with($path, 'admin')) {
            return redirect()->route('dashboard')->with('error', "Accès refusé. Ce menu est réservé aux administrateurs de l'école.");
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
            $tab = $request->query('tab');
            if ($tab === 'fees') {
                $targetRefer = 'definirScolarite.php';
            } elseif ($tab === 'evals') {
                $targetRefer = 'typeEv.php';
            } elseif ($tab === 'school') {
                $targetRefer = 'perso.php';
            } else {
                $targetRefer = 'settings.php';
            }

            // If they access the general /settings page, let them through if they have permission to ANY settings-related refer
            if ($targetRefer === 'settings.php') {
                $settingsRefers = ['settings.php', 'definirScolarite.php', 'typeEv.php', 'perso.php'];
                $hasAnySettingPermission = DB::table('submenus')
                    ->whereIn('refer', $settingsRefers)
                    ->whereIn('idsubmenu', function($q) use ($user) {
                        $q->select('idsubmenu')
                          ->from('user_menu_permissions')
                          ->where('user_id', $user->id);
                    })
                    ->exists();
                if ($hasAnySettingPermission) {
                    return $next($request);
                }
            }
        }

        if ($targetRefer) {
            // Find submenu id
            $submenu = DB::table('submenus')->where('refer', $targetRefer)->first();
            if ($submenu) {
                // Check if user has permission
                $hasPermission = DB::table('user_menu_permissions')
                    ->where('user_id', $user->id)
                    ->where('idsubmenu', $submenu->idsubmenu)
                    ->exists();

                if (!$hasPermission) {
                    return redirect()->route('dashboard')->with('error', "Accès refusé. Vous n'avez pas l'habilitation nécessaire pour accéder à ce menu.");
                }
            }
        }

        return $next($request);
    }
}

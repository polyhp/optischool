<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\User;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SuperAdminController extends Controller
{
    /**
     * Dashboard Overview
     */
    public function dashboard()
    {
        // 1. KPI Stats
        $totalSchools = Ecole::count();
        $activeSchools = Ecole::where('is_active', true)->count();
        $suspendedSchools = Ecole::where('is_active', false)->count();
        
        $totalUsers = User::where('role', '!=', 'super-admin')->count();
        
        $premiumPrice = config('opticlass.premium_price', 20000);
        $premiumSchoolsCount = Ecole::where('plan', 'premium')->count();
        $totalRevenue = $premiumSchoolsCount * $premiumPrice;

        // 2. Suspicious Keywords
        $suspiciousKeywords = ['refusé', 'refuse', 'interdit', 'échouée', 'echouee', 'suspect', 'tentative', 'supprim', 'purge', 'force', 'invalide', 'erreur', 'bloqué', 'bloque', 'hack', 'attack', 'fail'];
        
        $suspiciousLogsQuery = SystemLog::query();
        $suspiciousLogsQuery->where(function($q) use ($suspiciousKeywords) {
            foreach ($suspiciousKeywords as $keyword) {
                $q->orWhere('action', 'like', "%{$keyword}%");
            }
        });
        
        $suspiciousLogs = $suspiciousLogsQuery->with(['user', 'ecole'])
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        // 3. Travel Anomalies Detection (IP changes within 1 hour for same user)
        $recentLogs = SystemLog::with(['user', 'ecole'])
            ->where('created_at', '>=', now()->subDays(3))
            ->orderBy('id', 'desc')
            ->get();

        $travelAlerts = [];
        $grouped = $recentLogs->groupBy('user_id');
        foreach ($grouped as $userId => $userLogs) {
            if (!$userId) continue;
            // Sort ascending to track chronologically
            $userLogs = $userLogs->sortBy('created_at');
            $lastLog = null;
            foreach ($userLogs as $log) {
                if ($lastLog && $lastLog->ip_address !== $log->ip_address) {
                    $timeDiff = Carbon::parse($log->created_at)->diffInMinutes(Carbon::parse($lastLog->created_at));
                    if ($timeDiff < 60 && $lastLog->ip_address && $log->ip_address) {
                        $travelAlerts[] = [
                            'user' => $log->user,
                            'school' => $log->ecole,
                            'ip1' => $lastLog->ip_address,
                            'ip2' => $log->ip_address,
                            'loc1' => $lastLog->location ?? 'Inconnue',
                            'loc2' => $log->location ?? 'Inconnue',
                            'time_diff' => $timeDiff,
                            'date' => $log->created_at,
                        ];
                    }
                }
                $lastLog = $log;
            }
        }

        // Limit travel alerts on dashboard to 5
        $travelAlerts = array_slice(array_reverse($travelAlerts), 0, 5);

        // Recent generic logs
        $recentLogsList = SystemLog::with(['user', 'ecole'])
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();

        return view('super_admin.dashboard', compact(
            'totalSchools',
            'activeSchools',
            'suspendedSchools',
            'totalUsers',
            'totalRevenue',
            'suspiciousLogs',
            'travelAlerts',
            'recentLogsList'
        ));
    }

    /**
     * List of Schools
     */
    public function schools(Request $request)
    {
        $search = $request->input('search');
        $plan = $request->input('plan');

        $query = Ecole::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($plan) {
            $query->where('plan', $plan);
        }

        $schools = $query->orderBy('id', 'desc')->paginate(15);

        return view('super_admin.schools', compact('schools', 'search', 'plan'));
    }

    /**
     * Suspend School
     */
    public function suspendSchool($id)
    {
        $school = Ecole::findOrFail($id);
        $school->update(['is_active' => false]);

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "SUSPENSION : L'établissement '{$school->name}' (ID: {$school->id}) a été suspendu par le super-administrateur.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'établissement '{$school->name}' a été suspendu avec succès.");
    }

    /**
     * Reactivate School
     */
    public function reactivateSchool($id)
    {
        $school = Ecole::findOrFail($id);
        $school->update(['is_active' => true]);

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "ACTIVATION : L'établissement '{$school->name}' (ID: {$school->id}) a été réactivé par le super-administrateur.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'établissement '{$school->name}' a été réactivé avec succès.");
    }

    /**
     * Delete School
     */
    public function deleteSchool($id)
    {
        $school = Ecole::findOrFail($id);
        $schoolName = $school->name;

        // Clean school reference in users or cascade
        DB::table('users')->where('ecole_id', $school->id)->delete();
        $school->delete();

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "SUPPRESSION : L'établissement '{$schoolName}' (ID: {$id}) et tous ses utilisateurs associés ont été supprimés.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'établissement '{$schoolName}' a été définitivement supprimé.");
    }

    /**
     * List of Users
     */
    public function users(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $query = User::with('ecole');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->orderBy('id', 'desc')->paginate(20);

        return view('super_admin.users', compact('users', 'search', 'role'));
    }

    /**
     * Suspend User
     */
    public function suspendUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', "Vous ne pouvez pas suspendre votre propre compte.");
        }

        $user->update(['is_active' => false]);

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "SUSPENSION : L'utilisateur '{$user->name}' (Identifiant: {$user->username}, Rôle: {$user->role}) a été suspendu.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'utilisateur '{$user->name}' a été suspendu.");
    }

    /**
     * Reactivate User
     */
    public function reactivateUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "ACTIVATION : L'utilisateur '{$user->name}' (Identifiant: {$user->username}, Rôle: {$user->role}) a été réactivé.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'utilisateur '{$user->name}' a été réactivé.");
    }

    /**
     * Delete User
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', "Vous ne pouvez pas supprimer votre propre compte.");
        }

        $userName = $user->name;
        $userRole = $user->role;
        $user->delete();

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "SUPPRESSION : L'utilisateur '{$userName}' (Rôle: {$userRole}) a été supprimé.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'utilisateur '{$userName}' a été supprimé.");
    }

    /**
     * Action logs list
     */
    public function logs(Request $request)
    {
        $search = $request->input('search');
        $ecole_id = $request->input('ecole_id');
        $suspiciousOnly = $request->has('suspicious');

        $query = SystemLog::with(['user', 'ecole']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($ecole_id) {
            $query->where('ecole_id', $ecole_id);
        }

        if ($suspiciousOnly) {
            $suspiciousKeywords = ['refusé', 'refuse', 'interdit', 'échouée', 'echouee', 'suspect', 'tentative', 'supprim', 'purge', 'force', 'invalide', 'erreur', 'bloqué', 'bloque', 'hack', 'attack', 'fail'];
            $query->where(function($q) use ($suspiciousKeywords) {
                foreach ($suspiciousKeywords as $keyword) {
                    $q->orWhere('action', 'like', "%{$keyword}%");
                }
            });
        }

        $logs = $query->orderBy('id', 'desc')->paginate(30);
        $schools = Ecole::all();

        return view('super_admin.logs', compact('logs', 'schools', 'search', 'ecole_id', 'suspiciousOnly'));
    }

    /**
     * Admin Invitations List & Form
     */
    public function invitations()
    {
        $invitations = User::where('role', 'super-admin')
            ->whereNotNull('activation_token')
            ->orderBy('id', 'desc')
            ->get();

        return view('super_admin.invitations', compact('invitations'));
    }

    /**
     * Send Super-Admin Invitation
     */
    public function sendInvitation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
        ]);

        $email = strtolower(trim($request->email));

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            return back()->with('error', "Un utilisateur avec cette adresse email existe déjà.");
        }

        $token = Str::random(40);

        $invitedUser = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make(Str::random(16)),
            'role' => 'super-admin',
            'activation_token' => $token,
            'is_active' => true,
            'ecole_id' => null,
        ]);

        // Send Email
        $invitationLink = route('invite.accept', $token);
        
        try {
            Mail::html("
                <h2>Invitation Super-Administrateur OptiSchool</h2>
                <p>Bonjour <strong>" . e($request->name) . "</strong>,</p>
                <p>Vous avez été invité à rejoindre l'équipe d'administration système d'OptiSchool en tant que <strong>Super-Administrateur</strong>.</p>
                <p>Cliquez sur le lien ci-dessous pour configurer votre mot de passe et activer votre accès :</p>
                <p><a href='{$invitationLink}' style='padding: 10px 20px; background-color: #1e3a8a; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Activer mon Compte</a></p>
                <p>Si le bouton ne fonctionne pas, copiez-collez ce lien : {$invitationLink}</p>
                <p>Cordialement,<br>L'équipe OptiSchool</p>
            ", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Invitation Super-Administrateur OptiSchool');
            });
        } catch (\Exception $e) {
            logger('Email sending failed during super-admin invitation: ' . $e->getMessage());
        }

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "INVITATION : Invitation de super-administrateur envoyée à '{$request->name}' ({$email}).",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'invitation a été envoyée avec succès à {$email}.");
    }

    /**
     * Cancel Super-Admin Invitation
     */
    public function cancelInvitation($id)
    {
        $user = User::where('id', $id)
            ->where('role', 'super-admin')
            ->whereNotNull('activation_token')
            ->firstOrFail();

        $email = $user->email;
        $user->delete();

        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => "ANNULATION INVITATION : L'invitation de super-administrateur pour {$email} a été annulée.",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', "L'invitation pour {$email} a été annulée.");
    }
}

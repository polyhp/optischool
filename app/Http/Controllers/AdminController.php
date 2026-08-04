<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ecole;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Update the school's logo.
     */
    public function updateLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = Auth::user();
        $ecole = Ecole::find($user->ecole_id);

        if (!$ecole) {
            return redirect()->back()->with('error', 'École introuvable.');
        }

        if ($request->file('logo')) {
            // Delete old logo file if it exists
            if ($ecole->logo) {
                Storage::disk('public')->delete($ecole->logo);
            }

            // Store new logo
            $path = $request->file('logo')->store('logos', 'public');
            $ecole->update(['logo' => $path]);

            // Auditing log
            SystemLog::create([
                'ecole_id' => $ecole->id,
                'user_id' => $user->id,
                'action' => "Le logo de l'école a été mis à jour.",
                'ip_address' => $request->ip(),
            ]);

            return redirect()->back()->with('success', 'Le logo de votre école a été mis à jour avec succès.');
        }

        return redirect()->back()->with('error', 'Erreur lors du téléchargement du logo.');
    }

    /**
     * View and configure menu access permissions for employees.
     */
    public function permissions(Request $request)
    {
        $user = Auth::user();
        
        // Fetch all employees of this school
        $employees = User::where('ecole_id', $user->ecole_id)
            ->where('role', 'employe')
            ->with(['employe.typeEmploye'])
            ->get();

        $selectedEmployeeId = $request->input('employee_id', $employees->first()?->id);
        $selectedEmployee = $selectedEmployeeId ? User::with(['employe.typeEmploye'])->find($selectedEmployeeId) : null;

        // Fetch all menus and their submenus
        $menusRaw = DB::table('menus')->orderBy('ordreMenu')->get();
        
        $menus = [];
        $submenusGrouped = [];
        foreach ($menusRaw as $m) {
            $subs = DB::table('submenus')
                ->where('idmenu', $m->idmenu)
                ->whereNotNull('refer')
                ->where('refer', '<>', '')
                ->orderBy('ordre')
                ->get();
                
            if ($subs->isNotEmpty()) {
                $menus[] = $m;
                $submenusGrouped[$m->idmenu] = $subs;
            }
        }

        // Fetch permissions for selected employee
        $activePermissions = [];
        if ($selectedEmployee) {
            $activePermissions = DB::table('user_menu_permissions')
                ->where('user_id', $selectedEmployee->id)
                ->pluck('idsubmenu')
                ->toArray();
        }

        return view('admin.permissions', compact(
            'employees',
            'selectedEmployee',
            'menus',
            'submenusGrouped',
            'activePermissions'
        ));
    }

    /**
     * Save employee menu permissions.
     */
    public function updatePermissions(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'submenus' => 'nullable|array',
            'submenus.*' => 'integer',
        ]);

        $user = Auth::user();
        $targetUser = User::findOrFail($request->user_id);

        // Security check: Make sure the target user belongs to the same school!
        if ($targetUser->ecole_id !== $user->ecole_id) {
            abort(403, 'Action non autorisée.');
        }

        DB::transaction(function () use ($request, $targetUser, $user) {
            // Delete old permissions
            DB::table('user_menu_permissions')
                ->where('user_id', $targetUser->id)
                ->delete();

            // Insert new permissions
            if ($request->has('submenus') && is_array($request->submenus)) {
                $inserts = [];
                foreach ($request->submenus as $submenuId) {
                    $inserts[] = [
                        'user_id' => $targetUser->id,
                        'idsubmenu' => $submenuId,
                        'ecole_id' => $user->ecole_id,
                    ];
                }
                DB::table('user_menu_permissions')->insert($inserts);
            }

            // Auditing log
            SystemLog::create([
                'ecole_id' => $user->ecole_id,
                'user_id' => $user->id,
                'action' => "Mise à jour des habilitations de l'employé '{$targetUser->name}'.",
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('admin.permissions', ['employee_id' => $targetUser->id])
            ->with('success', 'Les habilitations d\'accès aux menus ont été enregistrées avec succès.');
    }

    /**
     * Display school administrative logs.
     */
    public function logs(Request $request)
    {
        $user = Auth::user();

        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['created_at', 'action', 'ip_address'];
        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }

        $query = SystemLog::with('user')
            ->where('ecole_id', $user->ecole_id);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->input('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->input('date_fin'));
        }

        if ($sortBy === 'action') {
            $query->orderBy('action', $sortDir);
        } elseif ($sortBy === 'ip_address') {
            $query->orderBy('ip_address', $sortDir);
        } else {
            $query->orderBy('created_at', $sortDir);
        }

        $logs = $query->paginate(50)->withQueryString();

        $logUsers = User::where('ecole_id', $user->ecole_id)
            ->whereIn('id', SystemLog::where('ecole_id', $user->ecole_id)->whereNotNull('user_id')->distinct()->pluck('user_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.logs', compact('logs', 'logUsers', 'sortBy', 'sortDir'));
    }

    /**
     * Delete selected logs for the current school.
     */
    public function destroyLogs(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'log_ids' => 'required|array|min:1',
            'log_ids.*' => 'integer|exists:system_logs,id',
        ]);

        $deleted = SystemLog::where('ecole_id', $user->ecole_id)
            ->whereIn('id', $request->input('log_ids'))
            ->delete();

        SystemLog::create([
            'ecole_id' => $user->ecole_id,
            'user_id' => $user->id,
            'action' => "Suppression de {$deleted} entrée(s) du journal d'audit.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.logs', $request->only(['search', 'user_id', 'date_debut', 'date_fin', 'sort_by', 'sort_dir']))
            ->with('success', "{$deleted} log(s) supprimé(s) avec succès.");
    }

    /**
     * Delete all logs matching current filters (with confirmation).
     */
    public function purgeLogs(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'confirm' => 'required|accepted',
        ]);

        $query = SystemLog::where('ecole_id', $user->ecole_id);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->input('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->input('date_fin'));
        }

        $deleted = $query->delete();

        SystemLog::create([
            'ecole_id' => $user->ecole_id,
            'user_id' => $user->id,
            'action' => "Purge du journal d'audit : {$deleted} entrée(s) supprimée(s).",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.logs')->with('success', "Purge effectuée : {$deleted} log(s) supprimé(s).");
    }
}

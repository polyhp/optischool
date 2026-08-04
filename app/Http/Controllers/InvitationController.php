<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employe;
use App\Models\ParentModel;
use App\Models\SystemLog;
use App\Rules\BeninPhoneNumber;
use App\Services\UsernameGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    /**
     * Show the profile configuration view for the invited employee or parent.
     */
    public function showSetup($token)
    {
        $user = User::withoutGlobalScopes()->where('activation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Ce lien d\'invitation est invalide ou a déjà été utilisé.');
        }

        // Get associated details
        $employe = $user->employe_id ? Employe::find($user->employe_id) : null;
        $parent = $user->parent_id ? ParentModel::find($user->parent_id) : null;

        return view('invite_setup', compact('user', 'employe', 'parent', 'token'));
    }

    /**
     * Process employee/parent setup, set username/password, clear token, and login.
     */
    public function setup(Request $request, $token)
    {
        $user = User::withoutGlobalScopes()->where('activation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Lien invalide.');
        }

        $rules = [
            'password' => 'required|string|min:8|confirmed',
        ];

        if ($user->role !== 'super-admin') {
            $rules['tel'] = ['required', 'string', new BeninPhoneNumber()];
            $rules['sexe'] = 'required|string|in:M,F';
            $rules['adresse'] = 'required|string|max:100';
        }

        $request->validate($rules);

        // 1. Update User Credentials
        if (empty($user->username)) {
            $user->username = app(UsernameGenerator::class)->generateFromPersonName($user->name);
        }
        $user->password = Hash::make($request->password);
        $user->activation_token = null; // Clear token so link becomes single-use
        $user->save();

        // 2. Update Employee Profile Details if employee
        if ($user->employe_id) {
            $employe = Employe::find($user->employe_id);
            if ($employe) {
                $employe->update([
                    'tel' => $request->tel,
                    'sexe' => $request->sexe,
                    'adresse' => $request->adresse,
                ]);
            }
        }

        // 3. Update Parent Profile Details if parent
        if ($user->parent_id) {
            $parent = ParentModel::find($user->parent_id);
            if ($parent) {
                $parent->update([
                    'TelephoneParent' => $request->tel,
                    'SexeParent' => $request->sexe,
                    'AdresseParent' => $request->adresse,
                ]);
            }
        }

        // 4. Log activation
        SystemLog::create([
            'ecole_id' => $user->ecole_id,
            'user_id' => $user->id,
            'action' => "Compte activé avec succès par '{$user->name}' (Identifiant: {$user->username}).",
            'ip_address' => $request->ip(),
        ]);

        // 5. Autologin
        Auth::login($user);

        if ($user->role === 'super-admin') {
            return redirect()->route('super-admin.dashboard')->with('success', 'Votre compte super-administrateur a été configuré avec succès ! Bienvenue.');
        }

        return redirect()->route('dashboard')->with('success', 'Votre compte a été configuré avec succès ! Bienvenue.');
    }
}

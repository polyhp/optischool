<?php

namespace App\Http\Controllers;

use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user->load('ecole');

        return view('account.index', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->temp_password = null;
        $user->save();

        SystemLog::create([
            'ecole_id' => $user->ecole_id,
            'user_id' => $user->id,
            'action' => "Mot de passe modifié depuis la configuration du compte ({$user->username}).",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Votre mot de passe a été mis à jour avec succès.');
    }
}

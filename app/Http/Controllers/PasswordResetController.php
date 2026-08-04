<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    /**
     * Show the request form (step 1: email).
     */
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Look up all accounts linked to an email (step 2: account selection).
     */
    public function lookupAccounts(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $accounts = User::withoutGlobalScopes()
            ->with('ecole')
            ->where('email', $request->email)
            ->orderBy('name')
            ->get();

        if ($accounts->isEmpty()) {
            return back()->withErrors([
                'email' => 'Aucun compte n\'est enregistré avec cette adresse e-mail.',
            ])->withInput();
        }

        return view('auth.forgot-password-select', [
            'email' => $request->email,
            'accounts' => $accounts,
        ]);
    }

    /**
     * Generate OTP for the selected account and send via email.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::withoutGlobalScopes()
            ->where('id', $request->user_id)
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'user_id' => 'Le compte sélectionné est invalide pour cette adresse e-mail.',
            ])->withInput();
        }

        $otp = sprintf('%06d', random_int(0, 999999));

        DB::table('password_reset_tokens')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'email' => $user->email,
                'token' => $otp,
                'created_at' => now(),
            ]
        );

        $usernameLabel = $user->username ?: 'non attribué';
        logger("OTP generated for user #{$user->id} ({$user->email}): {$otp}");

        try {
            Mail::html("<h2>Réinitialisation de votre mot de passe</h2>
                       <p>Vous avez demandé la réinitialisation du mot de passe pour le compte suivant sur <strong>OptiSchool</strong> :</p>
                       <ul>
                           <li><strong>Identifiant :</strong> {$usernameLabel}</li>
                           <li><strong>Nom :</strong> " . e($user->name) . "</li>
                       </ul>
                       <p>Votre code de vérification OTP est : <strong style='font-size: 24px; letter-spacing: 2px; color: #1e3a8a;'>{$otp}</strong></p>
                       <p>Ce code est valide pendant 15 minutes.</p>
                       <br>
                       <p>Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet e-mail en toute sécurité.</p>
                       <p>Cordialement,<br>L'équipe OptiSchool</p>", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Code de réinitialisation de mot de passe - OptiSchool');
            });
        } catch (\Exception $e) {
            logger('Mail error during password reset OTP: ' . $e->getMessage());

            return back()->withErrors([
                'email' => 'Une erreur est survenue lors de l\'envoi de l\'e-mail. Veuillez réessayer.',
            ])->withInput();
        }

        return redirect()->route('password.reset', [
            'email' => $user->email,
            'user_id' => $user->id,
        ])->with('success', 'Un code OTP a été envoyé à votre adresse e-mail pour le compte sélectionné.');
    }

    /**
     * Show the reset verification and password update form.
     */
    public function showResetForm(Request $request)
    {
        $user = null;

        if ($request->filled('user_id')) {
            $user = User::withoutGlobalScopes()
                ->where('id', $request->query('user_id'))
                ->where('email', $request->query('email'))
                ->first();
        }

        return view('auth.reset-password', [
            'email' => $request->query('email'),
            'user' => $user,
        ]);
    }

    /**
     * Validate OTP and reset password for the selected account.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'user_id' => 'required|integer|exists:users,id',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::withoutGlobalScopes()
            ->where('id', $request->user_id)
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'user_id' => 'Le compte sélectionné est invalide.',
            ])->withInput();
        }

        $record = DB::table('password_reset_tokens')->where('user_id', $user->id)->first();

        if (!$record || $record->token !== $request->otp || Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return back()->withErrors([
                'otp' => 'Le code OTP de réinitialisation est invalide ou a expiré.',
            ])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->temp_password = null;
        $user->save();

        DB::table('password_reset_tokens')->where('user_id', $user->id)->delete();

        return redirect()->route('login')
            ->with('success', 'Votre mot de passe a été réinitialisé avec succès. Connectez-vous avec votre identifiant : ' . ($user->username ?: $user->email));
    }

    /**
     * Human-readable role label for account selection.
     */
    public static function roleLabel(?string $role): string
    {
        return match ($role) {
            'admin' => 'Administrateur',
            'parent' => 'Parent',
            'employe' => 'Employé',
            default => ucfirst((string) $role),
        };
    }
}

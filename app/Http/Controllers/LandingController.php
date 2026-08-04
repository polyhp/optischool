<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\User;
use App\Models\SystemLog;
use App\Models\RegistrationVerification;
use App\Rules\BeninPhoneNumber;
use App\Services\UsernameGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\SchoolSubscription;
use App\Services\OptiComService;

class LandingController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $ecole = Auth::user()->ecole()->first();
            if ($ecole && !$ecole->hasCompletedOnboarding()) {
                return redirect()->route('onboarding.index')
                    ->with('info', 'Reprise de votre configuration à l\'étape : ' . $ecole->onboardingStepLabel() . '.');
            }

            return redirect()->route('dashboard');
        }
        return view('landing');
    }

    /**
     * Step 1 — validate registration data and send OTP by email.
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:100',
            'admin_name' => 'required|string|max:100',
            'admin_email' => 'required|email|max:100',
            'admin_phone' => ['required', 'string', new BeninPhoneNumber()],
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        $email = strtolower(trim($request->admin_email));

        if (User::where('email', $email)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Cet email administrateur est déjà utilisé.');
        }

        if (Ecole::where('email', $email)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Cet email est déjà associé à un établissement.');
        }

        $otp = sprintf('%06d', random_int(0, 999999));
        $expiresAt = now()->addMinutes(config('opticlass.registration_otp_minutes', 15));

        RegistrationVerification::updateOrCreate(
            ['email' => $email],
            [
                'otp' => $otp,
                'school_name' => $request->school_name,
                'admin_name' => $request->admin_name,
                'admin_phone' => $request->admin_phone,
                'password_hash' => encrypt($request->admin_password),
                'expires_at' => $expiresAt,
            ]
        );

        if (!$this->sendRegistrationOtp($email, $otp, $request->admin_name)) {
            return redirect()->back()->withInput()->with('error', 'Impossible d\'envoyer le code OTP. Vérifiez votre adresse email ou réessayez.');
        }

        logger("Registration OTP for {$email}: {$otp}");

        return redirect()
            ->route('subscribe.verify', ['email' => $email])
            ->with('success', 'Un code OTP a été envoyé à ' . $email . '. Saisissez-le pour confirmer votre inscription.');
    }

    /**
     * Step 2 — show OTP verification form.
     */
    public function showVerify(Request $request)
    {
        $email = $request->query('email');

        if (!$email || !RegistrationVerification::where('email', $email)->exists()) {
            return redirect('/#souscription')
                ->with('error', 'Aucune inscription en cours. Veuillez remplir le formulaire.');
        }

        $verification = RegistrationVerification::where('email', $email)->first();

        return view('subscribe_verify', [
            'email' => $email,
            'school_name' => $verification->school_name,
            'expires_at' => $verification->expires_at,
        ]);
    }

    /**
     * Step 3 — verify OTP and create the school account.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $email = strtolower(trim($request->email));
        $verification = RegistrationVerification::where('email', $email)->first();

        if (!$verification || $verification->isExpired()) {
            return redirect()->route('subscribe.verify', ['email' => $email])
                ->with('error', 'Le code OTP est invalide ou a expiré. Demandez un nouveau code.');
        }

        if ($verification->otp !== $request->otp) {
            return redirect()->route('subscribe.verify', ['email' => $email])
                ->with('error', 'Le code OTP saisi est incorrect.');
        }

        if (User::where('email', $email)->exists() || Ecole::where('email', $email)->exists()) {
            $verification->delete();
            return redirect('/#souscription')
                ->with('error', 'Cet email est déjà utilisé.');
        }

        $usernameGenerator = new UsernameGenerator();
        $username = $usernameGenerator->generateFromSchoolName($verification->school_name);

        $ecole = Ecole::create([
            'name' => $verification->school_name,
            'email' => $email,
            'phone' => $verification->admin_phone,
            'is_active' => true,
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(config('opticlass.trial_days')),
            'referral_code' => session('opti_referral_code') ?? request()->cookie('opti_referral_code'),
        ]);

        $admin = User::create([
            'ecole_id' => $ecole->id,
            'name' => $verification->admin_name,
            'email' => $email,
            'username' => $username,
            'password' => Hash::make(decrypt($verification->password_hash)),
            'role' => 'admin',
        ]);

        $verification->delete();
        $this->provisionSchool($ecole, $admin, 'trial', $username);

        return view('subscribe_success', [
            'school_name' => $ecole->name,
            'username' => $admin->username,
            'email' => $admin->email,
            'is_trial' => true,
            'trial_days' => config('opticlass.trial_days'),
            'trial_max_apprenants' => config('opticlass.trial_max_apprenants'),
            'trial_ends_at' => $ecole->trial_ends_at,
        ]);
    }

    /**
     * Resend registration OTP.
     */
    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = strtolower(trim($request->email));
        $verification = RegistrationVerification::where('email', $email)->first();

        if (!$verification) {
            return redirect('/#souscription')
                ->with('error', 'Aucune inscription en cours pour cet email.');
        }

        $otp = sprintf('%06d', random_int(0, 999999));
        $verification->update([
            'otp' => $otp,
            'expires_at' => now()->addMinutes(config('opticlass.registration_otp_minutes', 15)),
        ]);

        if (!$this->sendRegistrationOtp($email, $otp, $verification->admin_name)) {
            return redirect()->route('subscribe.verify', ['email' => $email])
                ->with('error', 'Impossible de renvoyer le code OTP. Réessayez plus tard.');
        }

        logger("Registration OTP resent for {$email}: {$otp}");

        return redirect()->route('subscribe.verify', ['email' => $email])
            ->with('success', 'Un nouveau code OTP a été envoyé à votre adresse email.');
    }

    protected function sendRegistrationOtp(string $email, string $otp, string $adminName): bool
    {
        $validMinutes = config('opticlass.registration_otp_minutes', 15);

        try {
            Mail::html("
                <h2>Confirmation de votre inscription OptiSchool</h2>
                <p>Bonjour <strong>" . e($adminName) . "</strong>,</p>
                <p>Utilisez le code ci-dessous pour confirmer votre adresse email et activer votre espace école :</p>
                <p style='font-size: 28px; letter-spacing: 4px; color: #1e3a8a; font-weight: bold;'>{$otp}</p>
                <p>Ce code est valide pendant {$validMinutes} minutes.</p>
                <p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
                <p>Cordialement,<br>L'équipe OptiSchool</p>
            ", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Code OTP — Confirmation inscription OptiSchool');
            });

            return true;
        } catch (\Exception $e) {
            logger('Mail error during registration OTP: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Legacy route — redirects to upgrade flow for authenticated users.
     */
    public function pay()
    {
        if (Auth::check()) {
            return redirect()->route('subscription.pay');
        }

        return redirect()->route('landing')->with('error', 'Créez d\'abord votre espace gratuitement, puis passez en Premium depuis votre tableau de bord si nécessaire.');
    }

    /**
     * Verify FedaPay payment and upgrade to Premium.
     */
    public function callback(Request $request)
    {
        $schoolId = $request->query('ref') ?? session('pending_ecole_id');

        if (!$schoolId) {
            return redirect()->route('landing')->with('error', 'Session expirée ou référence de paiement invalide. Veuillez réessayer.');
        }

        $ecole = Ecole::find($schoolId);
        if (!$ecole) {
            return redirect()->route('landing')->with('error', 'Établissement introuvable.');
        }

        $admin = User::where('ecole_id', $ecole->id)->where('role', 'admin')->first();
        if (!$admin) {
            return redirect()->route('landing')->with('error', 'Compte administrateur introuvable.');
        }

        if ($ecole->isPremium()) {
            return $this->premiumSuccessResponse($ecole, $admin);
        }

        if (!$this->verifyFedaPayTransaction($request)) {
            return redirect()->route('subscription.upgrade')->with('error', 'Le paiement n\'a pas pu être validé.');
        }

        $planKey = $request->query('plan', '1_year');
        $transactionId = $request->query('id') ?? uniqid();
        $this->activatePremiumWithPlan($ecole, $admin, $planKey, $transactionId);
        session()->forget(['subscription_data', 'pending_ecole_id']);

        return $this->premiumSuccessResponse($ecole, $admin);
    }

    public function webhook(Request $request)
    {
        $event = $request->input('event');
        $transaction = $request->input('entity') ?? $request->input('transaction');

        if ($event === 'transaction.approved' && $transaction) {
            $schoolId = null;
            $callbackUrl = $transaction['callback_url'] ?? '';

            if (preg_match('/ref=(\d+)/', $callbackUrl, $matches)) {
                $schoolId = $matches[1];
            }

            if (!$schoolId && isset($transaction['customer']['email'])) {
                $admin = User::where('email', $transaction['customer']['email'])->where('role', 'admin')->first();
                if ($admin) {
                    $schoolId = $admin->ecole_id;
                }
            }

            if ($schoolId) {
                $ecole = Ecole::find($schoolId);
                $admin = User::where('ecole_id', $schoolId)->where('role', 'admin')->first();

                if ($ecole && $admin && !$ecole->isPremium()) {
                    $planKey = '1_year';
                    if (preg_match('/plan=([^&]+)/', $callbackUrl, $planMatches)) {
                        $planKey = $planMatches[1];
                    }
                    $transactionId = $transaction['id'] ?? uniqid();
                    $amount = $transaction['amount'] ?? null;

                    $this->activatePremiumWithPlan($ecole, $admin, $planKey, $transactionId, $amount);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    protected function verifyFedaPayTransaction(Request $request): bool
    {
        $transactionId = $request->query('id') ?? $request->query('transaction_id');
        $secretKey = config('services.fedapay.secret_key');
        $environment = config('services.fedapay.environment', 'sandbox');

        if (strpos($secretKey, 'dummy') !== false || !$transactionId) {
            return true;
        }

        try {
            $url = $environment === 'live'
                ? "https://api.fedapay.com/v1/transactions/{$transactionId}"
                : "https://sandbox-api.fedapay.com/v1/transactions/{$transactionId}";

            $response = Http::withToken($secretKey)->get($url);

            if ($response->successful()) {
                $status = $response->json('transaction.status') ?? $response->json('status');
                if ($status === 'approved' || $status === 'successful' || $environment === 'sandbox') {
                    return true;
                }
            } elseif ($environment === 'sandbox') {
                return true;
            }
        } catch (\Exception $e) {
            logger('FedaPay verification exception', ['message' => $e->getMessage()]);
            if ($environment === 'sandbox') {
                return true;
            }
        }

        return false;
    }

    protected function activatePremiumWithPlan(Ecole $ecole, User $admin, string $planKey, $transactionId, ?int $amount = null): void
    {
        if ($ecole->isPremium()) {
            return;
        }

        $plans = [
            '1_year' => ['label' => '1 An', 'price' => 20000, 'duration' => 1],
            '2_years' => ['label' => '2 Ans', 'price' => 35000, 'duration' => 2],
            '3_years' => ['label' => '3 Ans', 'price' => 50000, 'duration' => 3],
            '5_years' => ['label' => '5 Ans', 'price' => 80000, 'duration' => 5],
        ];

        $planDetails = $plans[$planKey] ?? $plans['1_year'];
        $price = $amount ?? $planDetails['price'];
        $duration = $planDetails['duration'];

        $now = now();
        $startedAt = ($ecole->premium_ends_at && $ecole->premium_ends_at->isFuture()) ? $ecole->premium_ends_at : $now;
        $endsAt = $startedAt->copy()->addYears($duration);

        $ecole->update([
            'plan' => 'premium',
            'premium_at' => $ecole->premium_at ?? $now,
            'premium_ends_at' => $endsAt,
            'is_active' => true,
        ]);

        SchoolSubscription::create([
            'ecole_id' => $ecole->id,
            'plan' => $planKey,
            'amount' => $price,
            'duration_years' => $duration,
            'transaction_id' => $transactionId,
            'started_at' => $startedAt,
            'ends_at' => $endsAt,
        ]);

        // Notify OptiCom about the subscription sale
        try {
            $referralCode = $ecole->referral_code ?? session('opti_referral_code') ?? request()->cookie('opti_referral_code');

            OptiComService::registerSale([
                'school_id' => $ecole->id,
                'reference' => 'SUB-' . $transactionId,
                'referral_code' => $referralCode,
                'montant' => (int) $price,
                'date' => now()->toDateTimeString(),
                'client_nom' => $ecole->name,
                'client_email' => $admin->email,
                'payment_method' => 'fedapay',
                'sale_type' => 'subscription',
                'application' => config('services.opticom.application', env('OPTI_API_KEY', 'OPTISCHOOL')),
            ]);

            logger('OptiCom subscription sale reported successfully via Webhook/Callback for school ' . $ecole->id . ' with reference SUB-' . $transactionId);
        } catch (\Exception $apiEx) {
            logger('OptiCom subscription reporting error via Webhook/Callback: ' . $apiEx->getMessage());
        }

        $this->provisionSchool($ecole, $admin, 'premium');

        SystemLog::create([
            'ecole_id' => $ecole->id,
            'user_id' => $admin->id,
            'action' => "Passage en Premium de l'école '{$ecole->name}' après validation FedaPay (Webhook/Callback).",
            'ip_address' => request()->ip(),
        ]);
    }

    protected function provisionSchool(Ecole $ecole, User $admin, string $context = 'trial', ?string $generatedUsername = null): void
    {
        if (!$ecole->hasCompletedOnboarding()) {
            $ecole->update([
                'onboarding_step' => 'year',
                'onboarding_completed_at' => null,
            ]);
        }

        if ($context === 'trial') {
            $trialDays = config('opticlass.trial_days');
            $maxApprenants = config('opticlass.trial_max_apprenants');

            try {
                Mail::html("
                    <h2>Bienvenue sur OptiSchool, {$ecole->name} !</h2>
                    <p>Votre espace a été créé avec succès en mode <strong>Essai Gratuit</strong>.</p>
                    <ul>
                        <li><strong>Durée :</strong> {$trialDays} jours (jusqu'au {$ecole->trial_ends_at->format('d/m/Y')})</li>
                        <li><strong>Limite :</strong> jusqu'à {$maxApprenants} apprenants</li>
                    </ul>
                    <p><strong>Identifiant de connexion :</strong> " . e($generatedUsername ?? $admin->username) . "</p>
                    <p>Utilisez le mot de passe que vous avez défini lors de l'inscription.</p>
                    <p>Après connexion, un assistant vous guidera pour configurer votre établissement (année scolaire, cycles, niveaux, classes et frais).</p>
                    <p>Pour un accès illimité, passez en Premium depuis votre tableau de bord.</p>
                    <p>Cordialement,<br>L'équipe OptiSchool</p>
                ", function ($message) use ($admin) {
                    $message->to($admin->email)
                        ->subject('Bienvenue sur OptiSchool - Essai gratuit activé');
                });
            } catch (\Exception $e) {
                logger('Mail error during trial activation: ' . $e->getMessage());
            }

            SystemLog::create([
                'ecole_id' => $ecole->id,
                'user_id' => $admin->id,
                'action' => "Création de l'école '{$ecole->name}' — essai gratuit de {$trialDays} jours activé.",
                'ip_address' => request()->ip(),
            ]);
        }
    }

    protected function premiumSuccessResponse(Ecole $ecole, User $admin)
    {
        if (Auth::check()) {
            $ecole = Auth::user()->ecole;
            if ($ecole && !$ecole->hasCompletedOnboarding()) {
                return redirect()->route('onboarding.index')
                    ->with('success', 'Paiement validé. Terminez la configuration de votre établissement pour accéder au tableau de bord.');
            }

            return redirect()->route('dashboard')->with('success', 'Félicitations ! Votre établissement est maintenant en Premium. Apprenants et durée illimités.');
        }

        return view('subscribe_success', [
            'school_name' => $ecole->name,
            'username' => $admin->username,
            'password' => $admin->temp_password ?? 'Déjà configuré',
            'email' => $admin->email,
            'is_trial' => false,
            'is_premium' => true,
        ]);
    }
}

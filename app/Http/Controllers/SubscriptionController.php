<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\User;
use App\Models\SystemLog;
use App\Models\SchoolSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Services\OptiComService;

class SubscriptionController extends Controller
{
    protected $plans = [
        '1_year' => ['label' => '1 An', 'price' => 20000, 'duration' => 1],
        '2_years' => ['label' => '2 Ans', 'price' => 35000, 'duration' => 2],
        '3_years' => ['label' => '3 Ans', 'price' => 50000, 'duration' => 3],
        '5_years' => ['label' => '5 Ans', 'price' => 80000, 'duration' => 5],
    ];

    public function upgrade()
    {
        $ecole = Auth::user()->ecole;

        if (!$ecole) {
            return redirect()->route('dashboard');
        }

        $subscription = $ecole->subscriptionSummary();
        // Overwrite trial values if already premium with ends_at
        if ($ecole->isPremium()) {
            $subscription['is_premium'] = true;
            $subscription['premium_ends_at'] = $ecole->premium_ends_at;
        }

        return view('subscription.upgrade', compact('ecole', 'subscription'));
    }

    public function pay(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Seul l\'administrateur peut effectuer le paiement Premium.');
        }

        $ecole = Auth::user()->ecole;

        if (!$ecole) {
            return redirect()->route('dashboard');
        }

        $planKey = $request->query('plan', '1_year');
        if (!array_key_exists($planKey, $this->plans)) {
            $planKey = '1_year';
        }

        $planDetails = $this->plans[$planKey];
        $admin = Auth::user();

        $subData = [
            'school_id' => $ecole->id,
            'school_name' => $ecole->name,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
            'admin_phone' => $ecole->phone,
            'is_upgrade' => true,
            'plan' => $planKey,
            'plan_label' => $planDetails['label'],
        ];

        $publicKey = config('services.fedapay.public_key');
        $environment = config('services.fedapay.environment', 'sandbox');
        $premiumPrice = $planDetails['price'];

        return view('subscribe_pay', compact('subData', 'publicKey', 'environment', 'premiumPrice'));
    }

    public function callback(Request $request)
    {
        $schoolId = $request->query('ref');
        $planKey = $request->query('plan', '1_year');

        if (!$schoolId) {
            return redirect()->route('dashboard')->with('error', 'Référence de paiement invalide.');
        }

        $ecole = Ecole::find($schoolId);
        if (!$ecole) {
            return redirect()->route('dashboard')->with('error', 'Établissement introuvable.');
        }

        $admin = User::where('ecole_id', $ecole->id)->where('role', 'admin')->first();
        if (!$admin) {
            return redirect()->route('dashboard')->with('error', 'Compte administrateur introuvable.');
        }

        if (!array_key_exists($planKey, $this->plans)) {
            $planKey = '1_year';
        }
        $planDetails = $this->plans[$planKey];

        if (!$this->verifyFedaPayTransaction($request)) {
            return redirect()->route('subscription.upgrade')->with('error', 'Le paiement n\'a pas pu être validé auprès de FedaPay.');
        }

        $now = now();
        $startedAt = ($ecole->premium_ends_at && $ecole->premium_ends_at->isFuture()) ? $ecole->premium_ends_at : $now;
        $endsAt = $startedAt->copy()->addYears($planDetails['duration']);

        $ecole->update([
            'plan' => 'premium',
            'premium_at' => $ecole->premium_at ?? $now,
            'premium_ends_at' => $endsAt,
            'is_active' => true,
        ]);

        SchoolSubscription::create([
            'ecole_id' => $ecole->id,
            'plan' => $planKey,
            'amount' => $planDetails['price'],
            'duration_years' => $planDetails['duration'],
            'transaction_id' => $request->query('id'),
            'started_at' => $startedAt,
            'ends_at' => $endsAt,
        ]);
        // Notify OptiCom about the subscription sale
        try {
            $referralCode = $ecole->referral_code ?? session('opti_referral_code') ?? session('sponsor_code') ?? request()->cookie('opti_referral_code');
            $transactionId = $request->query('id') ?? uniqid();

            OptiComService::registerSale([
                'school_id' => $ecole->id,
                'reference' => 'SUB-' . $transactionId,
                'referral_code' => $referralCode,
                'montant' => (int) $planDetails['price'],
                'date' => now()->toDateTimeString(),
                'client_nom' => $ecole->name,
                'client_email' => $admin->email,
                'payment_method' => 'fedapay',
                'sale_type' => 'subscription',
                'application' => config('services.opticom.application', env('OPTI_API_KEY', 'OPTISCHOOL')),
            ]);

            logger('OptiCom subscription sale reported successfully for school ' . $ecole->id . ' with reference SUB-' . $transactionId);
        } catch (\Exception $apiEx) {
            logger('OptiCom subscription reporting error: ' . $apiEx->getMessage());
        }

        SystemLog::create([
            'ecole_id' => $ecole->id,
            'user_id' => $admin->id,
            'action' => 'Abonnement Premium activé/étendu',
            'details' => "Abonnement Premium validé pour le plan {$planDetails['label']} ({$planDetails['price']} FCFA), actif jusqu'au " . $endsAt->format('d/m/Y'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('dashboard')->with('success', "Félicitations ! Votre abonnement Premium ({$planDetails['label']}) a été activé avec succès jusqu'au " . $endsAt->format('d/m/Y') . ".");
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
            logger('FedaPay subscription verification exception', ['message' => $e->getMessage()]);
            if ($environment === 'sandbox') {
                return true;
            }
        }

        return false;
    }
}

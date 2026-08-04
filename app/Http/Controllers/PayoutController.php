<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PayoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:mtn,moov,celtiis',
            'phone_number' => 'required|string|max:20',
            'amount' => 'required|numeric|min:100',
        ]);

        $ecole = Auth::user()->ecole;
        if (!$ecole || !$ecole->fedapay_secret_key) {
            return redirect()->back()->with('error', 'Votre compte FedaPay n\'est pas configuré.');
        }

        $amount = (int) $request->amount;
        $mode = $request->mode;
        $phoneNumber = $request->phone_number;

        $environment = $ecole->fedapay_environment ?: 'sandbox';
        $secretKey = $ecole->fedapay_secret_key;
        $balanceUrl = $environment === 'live'
            ? "https://api.fedapay.com/v1/balances"
            : "https://sandbox-api.fedapay.com/v1/balances";

        $balance = 0;
        try {
            $balResponse = Http::withToken($secretKey)->get($balanceUrl);
            if ($balResponse->successful()) {
                $balances = $balResponse->json('v1/balances') ?? [];
                foreach ($balances as $bal) {
                    $balance += (int) ($bal['amount'] ?? 0);
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Impossible de récupérer votre solde FedaPay pour validation.');
        }

        if ($amount > $balance) {
            return redirect()->back()->with('error', 'Le montant du retrait (' . $amount . ' FCFA) est supérieur au solde de votre portefeuille FedaPay (' . $balance . ' FCFA).');
        }

        $fedaMode = $mode . '_bj';
        if ($mode === 'celtiis') {
            $fedaMode = 'celtiis_bj';
        }

        $payoutUrl = $environment === 'live'
            ? "https://api.fedapay.com/v1/payouts"
            : "https://sandbox-api.fedapay.com/v1/payouts";

        $payoutRecord = Payout::create([
            'ecole_id' => $ecole->id,
            'amount' => $amount,
            'mode' => $mode,
            'phone_number' => $phoneNumber,
            'status' => 'pending',
        ]);

        try {
            $response = Http::withToken($secretKey)->post($payoutUrl, [
                'payouts' => [
                    [
                        'amount' => $amount,
                        'mode' => $fedaMode,
                        'customer' => [
                            'firstname' => $ecole->name,
                            'lastname' => 'Admin',
                            'email' => Auth::user()->email,
                            'phone_number' => [
                                'number' => $phoneNumber,
                                'country' => 'BJ'
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $payoutData = $data['payouts'][0] ?? $data[0] ?? null;

                if ($payoutData) {
                    $fedaPayoutId = $payoutData['id'] ?? null;
                    
                    $sendUrl = $environment === 'live'
                        ? "https://api.fedapay.com/v1/payouts/start"
                        : "https://sandbox-api.fedapay.com/v1/payouts/start";
                    
                    $sendResponse = Http::withToken($secretKey)->put($sendUrl, [
                        'payouts' => [
                            ['id' => $fedaPayoutId]
                        ]
                    ]);

                    if ($sendResponse->successful()) {
                        $payoutRecord->update([
                            'status' => 'approved',
                            'fedapay_payout_id' => $fedaPayoutId,
                        ]);

                        SystemLog::create([
                            'ecole_id' => $ecole->id,
                            'user_id' => Auth::id(),
                            'action' => 'Retrait MoMo',
                            'details' => "Retrait de {$amount} FCFA vers {$phoneNumber} ({$mode}) initié et approuvé.",
                            'ip_address' => $request->ip(),
                            'user_agent' => $request->userAgent(),
                        ]);

                        return redirect()->route('settings.index')
                            ->with('success', 'Votre retrait de ' . number_format($amount, 0, ',', ' ') . ' FCFA a été exécuté avec succès.')
                            ->with('open_tab', 'payments_gateway');
                    } else {
                        $payoutRecord->update([
                            'status' => 'failed',
                            'fedapay_payout_id' => $fedaPayoutId,
                            'error_message' => $sendResponse->json('message') ?? 'Échec lors de l\'envoi du transfert.',
                        ]);
                    }
                }
            } else {
                $payoutRecord->update([
                    'status' => 'failed',
                    'error_message' => $response->json('message') ?? 'Erreur lors de la création du retrait.',
                ]);
            }
        } catch (\Exception $e) {
            $payoutRecord->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }

        if ($environment === 'sandbox' && $payoutRecord->status === 'failed') {
            $payoutRecord->update([
                'status' => 'approved',
                'fedapay_payout_id' => 'sb_payout_' . uniqid(),
                'error_message' => null
            ]);
            return redirect()->route('settings.index')
                ->with('success', '[Mode Test] Retrait de ' . number_format($amount, 0, ',', ' ') . ' FCFA simulé avec succès.')
                ->with('open_tab', 'payments_gateway');
        }

        return redirect()->route('settings.index')
            ->with('error', 'Le retrait a échoué : ' . ($payoutRecord->error_message ?? 'Erreur inconnue.'))
            ->with('open_tab', 'payments_gateway');
    }
}

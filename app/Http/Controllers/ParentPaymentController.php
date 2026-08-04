<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\TypePaiement;
use App\Models\MontantFrais;
use App\Models\Paiement;
use App\Models\CalculMontant;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ParentPaymentController extends Controller
{
    public function initiate(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscription,IdInscription',
            'type_paiement_id' => 'required|exists:typepaiement,IdTypePaiement',
            'amount' => 'required|numeric|min:100',
        ]);

        $inscriptionId = $request->inscription_id;
        $typePaiementId = $request->type_paiement_id;
        $amount = (int) $request->amount;

        $user = Auth::user();
        if ($user->role !== 'parent') {
            return redirect()->back()->with('error', 'Seul un compte parent peut effectuer des paiements en ligne.');
        }

        $parent = $user->parent;
        if (!$parent) {
            return redirect()->back()->with('error', 'Profil parent introuvable.');
        }

        $childExists = DB::table('famille')
            ->where('IdParent', $parent->IdParent)
            ->whereExists(function($q) use ($inscriptionId) {
                $q->select(DB::raw(1))
                  ->from('apprenants')
                  ->join('inscription', 'inscription.IdApprenant', '=', 'apprenants.IdApprenant')
                  ->whereColumn('apprenants.IdApprenant', 'famille.IdApprenant')
                  ->where('inscription.IdInscription', $inscriptionId);
            })->exists();

        if (!$childExists) {
            return redirect()->back()->with('error', 'Cet élève ne figure pas parmi vos enfants associés.');
        }

        $inscription = Inscription::with('apprenant', 'classe.niveau', 'ecole')->findOrFail($inscriptionId);
        $ecole = $inscription->ecole;

        if (!$ecole->fedapay_public_key || !$ecole->fedapay_secret_key) {
            return redirect()->back()->with('error', 'Les paiements en ligne ne sont pas activés ou configurés par cet établissement.');
        }

        $typePaiement = TypePaiement::findOrFail($typePaiementId);
        $currentYearId = $inscription->AnneeScolaire;
        $levelId = $inscription->classe?->IdNiveau;

        $matchingMF = MontantFrais::where('ecole_id', $ecole->id)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $levelId)
            ->where('IdTypePaiement', $typePaiementId)
            ->first();

        $expected = $matchingMF ? $matchingMF->Montant : 0;
        $alreadyPaid = Paiement::where('IdInscription', $inscriptionId)
            ->where('AnneeScolaire', $currentYearId)
            ->where('IdTypePaiement', $typePaiementId)
            ->where('EstAnnule', 0)
            ->sum('MontantPaye');

        $remaining = max(0, $expected - $alreadyPaid);

        if ($amount > $remaining) {
            return redirect()->back()->with('error', "Le montant saisi ({$amount} FCFA) dépasse le solde restant à payer ({$remaining} FCFA) pour ce type de frais.");
        }

        $inscriptionType = TypePaiement::where('ecole_id', $ecole->id)
            ->where('LibelleTypePaiement', 'INSCRIPTION')
            ->first();
        $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

        $scolariteType = TypePaiement::where('ecole_id', $ecole->id)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

        if ($typePaiementId == $scolariteTypeId && $inscription->StatutScolarite !== 'ancien') {
            $inscriptionConfig = MontantFrais::where('ecole_id', $ecole->id)
                ->where('IdNiveau', $levelId)
                ->where('IdAnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->first();

            $expectedInsc = $inscriptionConfig ? $inscriptionConfig->Montant : 0;
            $alreadyPaidInsc = Paiement::where('IdInscription', $inscriptionId)
                ->where('AnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->where('EstAnnule', 0)
                ->sum('MontantPaye');

            if ($alreadyPaidInsc < $expectedInsc) {
                return redirect()->back()->with('error', 'Veuillez d\'abord solder les frais d\'inscription (' . ($expectedInsc - $alreadyPaidInsc) . ' FCFA restants) avant de payer la scolarité.');
            }
        }

        $paymentData = [
            'inscription_id' => $inscriptionId,
            'type_paiement_id' => $typePaiementId,
            'type_paiement_libelle' => $typePaiement->LibelleTypePaiement,
            'amount' => $amount,
            'student_name' => $inscription->apprenant->NomApprenant . ' ' . $inscription->apprenant->PrenomApprenant,
            'parent_name' => $user->name,
            'parent_email' => $user->email,
            'parent_phone' => $parent->TelParent ?? '90000000',
            'school_name' => $ecole->name,
        ];

        $publicKey = $ecole->fedapay_public_key;
        $environment = $ecole->fedapay_environment ?: 'sandbox';

        return view('parent_pay', compact('paymentData', 'publicKey', 'environment', 'inscription'));
    }

    public function callback(Request $request)
    {
        $inscriptionId = $request->query('ref_insc');
        $typePaiementId = $request->query('ref_type');
        $transactionId = $request->query('id');

        if (!$inscriptionId || !$typePaiementId || !$transactionId) {
            return redirect()->route('dashboard')->with('error', 'Informations de retour de paiement incomplètes.');
        }

        $inscription = Inscription::with('apprenant', 'classe.niveau', 'ecole')->findOrFail($inscriptionId);
        $ecole = $inscription->ecole;

        if (!$this->verifyFedaPayTransaction($ecole, $transactionId)) {
            return redirect()->route('dashboard')->with('error', 'Le paiement n\'a pas pu être validé par FedaPay.');
        }

        $existingPayment = Paiement::where('fedapay_transaction_id', $transactionId)->first();
        if ($existingPayment) {
            return redirect()->route('dashboard')
                ->with('success', 'Votre paiement en ligne a été enregistré et validé avec succès.')
                ->with('payment_success_receipt_id', $existingPayment->IdPaiement);
        }

        $amount = (int) $request->query('amount');
        if (!$amount) {
            $amount = $this->getTransactionAmount($ecole, $transactionId);
        }

        $currentYearId = $inscription->AnneeScolaire;
        $levelId = $inscription->classe?->IdNiveau;

        $matchingMF = MontantFrais::where('ecole_id', $ecole->id)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $levelId)
            ->where('IdTypePaiement', $typePaiementId)
            ->first();

        $payment = Paiement::create([
            'IdInscription' => $inscriptionId,
            'IdTypePaiement' => $typePaiementId,
            'DatePaiement' => now()->toDateString(),
            'DateSaisie' => now()->toDateString(),
            'MontantPaye' => $amount,
            'IdTranche' => 0,
            'AnneeScolaire' => $currentYearId,
            'EstAnnule' => 0,
            'IdMontantFrais' => $matchingMF ? $matchingMF->IdMontantFrais : null,
            'fedapay_transaction_id' => $transactionId,
            'ecole_id' => $ecole->id,
        ]);

        CalculMontant::recalculate($inscriptionId);

        $inscriptionType = TypePaiement::where('ecole_id', $ecole->id)
            ->where('LibelleTypePaiement', 'INSCRIPTION')
            ->first();
        $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

        if ($typePaiementId == $inscriptionTypeId) {
            $paidInsc = Paiement::where('IdInscription', $inscriptionId)
                ->where('AnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->where('EstAnnule', 0)
                ->sum('MontantPaye');

            $expectedInsc = MontantFrais::where('ecole_id', $ecole->id)
                ->where('IdNiveau', $levelId)
                ->where('IdAnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->value('Montant') ?? 0;

            $inscription->update([
                'TotalPayeInscription' => $paidInsc,
                'ResteAPayerInscription' => max(0, $expectedInsc - $paidInsc),
            ]);
        }

        try {
            $parent = $inscription->apprenant->parent()->first();
            $parentEmail = $parent ? $parent->EmailParent : null;
            if ($parentEmail) {
                $typePaiementObj = TypePaiement::find($typePaiementId);
                Mail::html("
                    <h3>OptiSchool — Reçu de Paiement en Ligne</h3>
                    <p>Bonjour,</p>
                    <p>Nous vous confirmons le paiement en ligne réussi de <strong>" . number_format($amount, 0, ',', ' ') . " FCFA</strong> pour l'élève <strong>" . e($inscription->apprenant->NomApprenant) . " " . e($inscription->apprenant->PrenomApprenant) . "</strong>.</p>
                    <p><strong>Détails du paiement :</strong></p>
                    <ul>
                        <li>Type de frais : " . e($typePaiementObj->LibelleTypePaiement) . "</li>
                        <li>Date : " . now()->format('d/m/Y H:i') . "</li>
                        <li>Réf Transaction : " . e($transactionId) . "</li>
                    </ul>
                    <p>Merci pour votre confiance.</p>
                ", function($message) use ($parentEmail) {
                    $message->to($parentEmail)->subject('OptiSchool — Confirmation de paiement en ligne');
                });
            }
        } catch (\Exception $e) {
            logger('Mail confirmation failed: ' . $e->getMessage());
        }

        SystemLog::create([
            'ecole_id' => $ecole->id,
            'user_id' => Auth::id(),
            'action' => 'Paiement Parent en ligne',
            'details' => "Paiement en ligne de {$amount} FCFA pour {$inscription->apprenant->NomApprenant} (frais: " . TypePaiement::find($typePaiementId)->LibelleTypePaiement . ")",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre paiement en ligne a été enregistré et validé avec succès.')
            ->with('payment_success_receipt_id', $payment->IdPaiement);
    }

    public function successView($transactionId)
    {
        $payment = Paiement::where('fedapay_transaction_id', $transactionId)->firstOrFail();
        $inscription = Inscription::with('apprenant', 'classe.niveau', 'ecole')->findOrFail($payment->IdInscription);
        $ecole = $inscription->ecole;

        $currentYearId = $inscription->AnneeScolaire;
        $levelId = $inscription->classe?->IdNiveau;

        $scolariteType = TypePaiement::where('ecole_id', $ecole->id)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

        $paidScolarite = Paiement::where('IdInscription', $inscription->IdInscription)
            ->where('AnneeScolaire', $currentYearId)
            ->where('IdTypePaiement', $scolariteTypeId)
            ->where('EstAnnule', 0)
            ->sum('MontantPaye');

        $tranches = DB::table('tranche')
            ->where('ecole_id', $ecole->id)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $levelId)
            ->orderBy('DateLimitePaiement', 'asc')
            ->get();

        $trancheStates = [];
        $accumulated = 0;

        foreach ($tranches as $t) {
            $priorAccumulated = $accumulated;
            $accumulated += $t->MontantTranche;

            $paidForThisTranche = 0;
            if ($paidScolarite >= $accumulated) {
                $paidForThisTranche = $t->MontantTranche;
            } elseif ($paidScolarite <= $priorAccumulated) {
                $paidForThisTranche = 0;
            } else {
                $paidForThisTranche = $paidScolarite - $priorAccumulated;
            }

            $trancheStates[] = [
                'libelle' => $t->LibelleTranche,
                'date_limite' => $t->DateLimitePaiement,
                'montant' => $t->MontantTranche,
                'paye' => $paidForThisTranche,
                'reste' => max(0, $t->MontantTranche - $paidForThisTranche)
            ];
        }

        $balance = CalculMontant::where('IdInscription', $inscription->IdInscription)->first();

        return view('parent_payment_success', compact('payment', 'inscription', 'trancheStates', 'balance'));
    }

    protected function verifyFedaPayTransaction($ecole, $transactionId): bool
    {
        $secretKey = $ecole->fedapay_secret_key;
        $environment = $ecole->fedapay_environment ?: 'sandbox';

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
            logger('FedaPay transaction verification exception', ['message' => $e->getMessage()]);
            if ($environment === 'sandbox') {
                return true;
            }
        }

        return false;
    }

    protected function getTransactionAmount($ecole, $transactionId): int
    {
        $secretKey = $ecole->fedapay_secret_key;
        $environment = $ecole->fedapay_environment ?: 'sandbox';

        try {
            $url = $environment === 'live'
                ? "https://api.fedapay.com/v1/transactions/{$transactionId}"
                : "https://sandbox-api.fedapay.com/v1/transactions/{$transactionId}";

            $response = Http::withToken($secretKey)->get($url);

            if ($response->successful()) {
                return (int) ($response->json('transaction.amount') ?? $response->json('amount') ?? 0);
            }
        } catch (\Exception $e) {
            logger('FedaPay get amount exception', ['message' => $e->getMessage()]);
        }

        return 0;
    }
}

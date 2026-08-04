<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\Paiement;
use App\Models\MontantFrais;
use App\Models\Setting;
use App\Models\TypePaiement;
use App\Services\ImpayeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaiementRecuMail;
use App\Services\OptiComService;


class PaiementController extends Controller
{
    /**
     * Normalize an amount coming from the form.
     * Removes thousand separators (dots, spaces) and converts comma decimals to dot.
     */
    private function sanitizeAmount($value)
    {
        if (is_null($value) || $value === '') return 0;
        // Remove non numeric characters except comma and dot
        $v = preg_replace('/[^0-9.,-]/', '', (string)$value);
        // If contains both dot and comma, assume dot is thousand sep and comma decimal -> remove dots, replace comma
        if (strpos($v, '.') !== false && strpos($v, ',') !== false) {
            $v = str_replace('.', '', $v);
            $v = str_replace(',', '.', $v);
        } else {
            // Remove spaces and dots used as thousand separators
            $v = str_replace([' ', '\u00A0', '.'], '', $v);
        }
        // Finally cast to float and round to nearest integer (FCFA)
        return (int) round((float) $v);
    }
    /**
     * Send sale notification to OptiCom hub (API direct).
     */
    private function reportSaleToOptiCom(Inscription $inscription, int $totalMontant, ?int $paymentId = null): void
    {
        try {
            if ($totalMontant <= 0) {
                return;
            }

            $ecole = Auth::user()->ecole;
            $referralCode = $ecole->referral_code ?? session('sponsor_code') ?? session('opti_referral_code') ?? request()->cookie('opti_referral_code');

            $apprenant = $inscription->apprenant;
            $clientNom = $apprenant ? ($apprenant->NomApprenant . ' ' . $apprenant->PrenomApprenant) : 'Client';

            $parent = $apprenant ? $apprenant->parent()->first() : null;
            $clientEmail = $parent ? $parent->EmailParent : null;
            if (empty($clientEmail)) {
                $clientEmail = 'student_' . $inscription->IdInscription . '@opticlass.com';
            }

            $payload = [
                'school_id' => $ecole?->id,
                'reference' => 'PAY-' . ($paymentId ?? uniqid()),
                'referral_code' => $referralCode,
                'montant' => $totalMontant,
                'date' => now()->toDateTimeString(),
                'client_nom' => $clientNom,
                'client_email' => $clientEmail,
                'payment_method' => 'cash',
                'sale_type' => 'school_fees',
                'application' => config('services.opticom.application', env('OPTI_API_KEY', 'OPTISCHOOL')),
            ];

            $response = OptiComService::registerSale($payload);
            if (!empty($response['success']) || !empty($response['sale'])) {
                \Illuminate\Support\Facades\Log::info('OptiCom sale reporting successful for payment ' . $payload['reference']);
            }
        } catch (\Exception $apiEx) {
            \Illuminate\Support\Facades\Log::error('OptiCom sale reporting error: ' . $apiEx->getMessage());
        }
    }
    /**
     * Generate the QR code data URI for a payment verification link.
     */
    private function getReceiptQrCodeDataUri($payment): string
    {
        $qrService = app(\App\Services\BulletinQrService::class);
        $verifyUrl = \Illuminate\Support\Facades\URL::signedRoute(
            'paiements.recu.verify',
            ['payment' => $payment->IdPaiement],
            now()->addYears(10)
        );
        return $qrService->qrCodeDataUri($verifyUrl, 100);
    }
    public function index(Request $request)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $ecoleId = Auth::user()->ecole_id;
        $niveaux = $ecoleId ? Niveau::where('ecole_id', $ecoleId)->get() : Niveau::all();
        $typesPaiement = $ecoleId ? TypePaiement::where('ecole_id', $ecoleId)->get() : TypePaiement::all();
        $classes = $ecoleId ? Classe::where('ecole_id', $ecoleId)->get() : Classe::all();

        // Enrolled students list
        $apprenantsDefault = Inscription::with('apprenant', 'classe')
            ->where('AnneeScolaire', $currentYearId)
            ->when($ecoleId, fn($query) => $query->where('ecole_id', $ecoleId))
            ->get();

        // Today's collections by type
        $payJour = DB::table('paiement as p')
            ->join('typepaiement as t', 'p.IdTypePaiement', '=', 't.IdTypePaiement')
            ->where('p.ecole_id', Auth::user()->ecole_id)
            ->where('p.AnneeScolaire', $currentYearId)
            ->where('p.EstAnnule', 0)
            ->where(function ($q) {
                $q->whereDate('p.DateSaisie', date('Y-m-d'))
                  ->orWhereDate('p.DatePaiement', date('Y-m-d'));
            })
            ->select('t.IdTypePaiement', 't.LibelleTypePaiement', DB::raw('SUM(p.MontantPaye) as MontantTotal'))
            ->groupBy('t.IdTypePaiement', 't.LibelleTypePaiement')
            ->get();

        // Monthly collections
        $payMens = DB::table('paiement as p')
            ->join('typepaiement as t', 'p.IdTypePaiement', '=', 't.IdTypePaiement')
            ->where('p.ecole_id', Auth::user()->ecole_id)
            ->where('p.AnneeScolaire', $currentYearId)
            ->where('p.EstAnnule', 0)
            ->whereMonth('p.DatePaiement', date('m'))
            ->whereYear('p.DatePaiement', date('Y'))
            ->select('t.LibelleTypePaiement', DB::raw('SUM(p.MontantPaye) as MontantTotal'))
            ->groupBy('t.LibelleTypePaiement')
            ->get();

        // Filtered payments list
        $query = Paiement::with(['inscription.apprenant', 'inscription.classe', 'typePaiement'])
            ->where('ecole_id', $ecoleId)
            ->where('AnneeScolaire', $currentYearId)
            ->where('MontantPaye', '>=', 0);

        if ($request->filled('niveau')) {
            $query->whereHas('inscription.classe', function ($q) use ($request) {
                $q->where('IdNiveau', $request->niveau);
            });
        }

        if ($request->filled('apprenantt')) {
            $query->where('IdInscription', $request->apprenantt);
        }

        if ($request->filled('typePaiement')) {
            $query->where('IdTypePaiement', $request->typePaiement);
        }

        if ($request->filled('dateFiltre')) {
            $query->whereDate('DatePaiement', $request->dateFiltre);
        }

        $sortDir = $request->input('date_sort', 'desc');
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }
        $paiements = $query->orderBy('DatePaiement', $sortDir)->orderBy('IdPaiement', 'desc')->get();

        // Active moratoires list
        $moratoires = DB::table('moratoire as m')
            ->join('inscription as i', 'm.IdInscription', '=', 'i.IdInscription')
            ->join('apprenants as a', 'i.IdApprenant', '=', 'a.IdApprenant')
            ->join('classes as c', 'i.IdClasse', '=', 'c.IdClasse')
            ->where('i.ecole_id', Auth::user()->ecole_id)
            ->where('i.AnneeScolaire', $currentYearId)
            ->whereDate('m.DateLimiteMoratoire', '>=', date('Y-m-d'))
            ->select('m.IdMoratoire', 'a.NomApprenant', 'a.PrenomApprenant', 'c.LibelleClasse', 'm.DetailMoratoire', 'm.DateLimiteMoratoire')
            ->get();

        $fraisMatrix = [];
        $fraisList = MontantFrais::where('IdAnneeScolaire', $currentYearId)
            ->when($ecoleId, fn($query) => $query->where('ecole_id', $ecoleId))
            ->get();
        foreach ($fraisList as $f) {
            $fraisMatrix[$f->IdNiveau][$f->IdTypePaiement] = $f->Montant;
        }

        return view('paiements.index', compact(
            'niveaux',
            'typesPaiement',
            'classes',
            'apprenantsDefault',
            'payJour',
            'payMens',
            'paiements',
            'moratoires',
            'fraisMatrix'
        ));
    }

    public function store(Request $request)
    {
        try {
            $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
            $ecoleId = Auth::user()->ecole_id;

            $request->validate([
                'date' => 'required|date',
                'apprenant' => 'required|exists:inscription,IdInscription',
                'modePaiement' => 'nullable|string', // "ancien"
            ]);

            $apprenantId = $request->apprenant;
            $date = $request->date;
            $dateSaisie = date('Y-m-d');
            $modePaiement = $request->modePaiement;

            $inscription = Inscription::findOrFail($apprenantId);
            
            // Update student status to 'ancien' if modePaiement is checked
            if ($modePaiement === 'on') {
                $inscription->update(['Statut' => 'ancien']);
            }

            $statut = $inscription->Statut;
            $firstPaymentSaved = null;

            // Check if multiple payment mode is active
            if ($request->has('multiPaiement') && $request->multiPaiement === 'on') {
                $typesPaiement = [];
                foreach ($request->all() as $key => $value) {
                    if (strpos($key, 'montant_') === 0) {
                        $typeId = str_replace('montant_', '', $key);
                        $montant = $this->sanitizeAmount($value);
                        if ($montant > 0) {
                            $typesPaiement[] = ['typeId' => $typeId, 'montant' => $montant];
                        }
                    }
                }

                if (empty($typesPaiement)) {
                    return redirect()->back()->with('error', 'Veuillez saisir les montants.');
                }

                // Retrieve class/level of the student
                $niveauId = $inscription->classe?->IdNiveau;

                $inscriptionType = TypePaiement::where('ecole_id', $ecoleId)
                    ->where('LibelleTypePaiement', 'INSCRIPTION')
                    ->first();
                $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

                $scolariteType = TypePaiement::where('ecole_id', $ecoleId)
                    ->where('LibelleTypePaiement', 'SCOLARITE')
                    ->first();
                $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

                $includedInscriptionAmount = collect($typesPaiement)
                    ->where('typeId', $inscriptionTypeId)
                    ->sum('montant');

                $expectedInscription = MontantFrais::where('ecole_id', $ecoleId)
                    ->where('IdNiveau', $niveauId)
                    ->where('IdAnneeScolaire', $currentYearId)
                    ->where('IdTypePaiement', $inscriptionTypeId) // INSCRIPTION
                    ->value('Montant') ?? 0;

                $alreadyPaidInscription = Paiement::where('IdInscription', $apprenantId)
                    ->where('AnneeScolaire', $currentYearId)
                    ->where('IdTypePaiement', $inscriptionTypeId)
                    ->where('EstAnnule', 0)
                    ->sum('MontantPaye');

                $createdPayments = DB::transaction(function () use ($typesPaiement, $apprenantId, $date, $dateSaisie, $currentYearId, $statut, $niveauId, $ecoleId, $alreadyPaidInscription, $expectedInscription, $includedInscriptionAmount, $scolariteTypeId) {
                    $saved = [];
                    foreach ($typesPaiement as $paie) {
                        // Logic fix: Scolarite, Inscription.
                        // If paying Scolarite, check if Inscription is paid or included in the same multi-payment.
                        if ($paie['typeId'] == $scolariteTypeId && $statut !== 'ancien') {
                            $paidOrPendingInscription = $alreadyPaidInscription + $includedInscriptionAmount;
                            if ($paidOrPendingInscription < $expectedInscription) {
                                throw new \Exception('Veuillez d\'abord solder les frais d\'inscription (' . ($expectedInscription - $paidOrPendingInscription) . ' FCFA restants).');
                            }
                        }

                        $matchingMF = MontantFrais::where('ecole_id', $ecoleId)
                            ->where('IdAnneeScolaire', $currentYearId)
                            ->where('IdNiveau', $niveauId)
                            ->where('IdTypePaiement', $paie['typeId'])
                            ->first();

                        // Ensure montant is integer/normalized
                        $amt = $this->sanitizeAmount($paie['montant']);

                        $expected = $matchingMF ? $matchingMF->Montant : 0;
                        $alreadyPaid = Paiement::where('IdInscription', $apprenantId)
                            ->where('AnneeScolaire', $currentYearId)
                            ->where('IdTypePaiement', $paie['typeId'])
                            ->where('EstAnnule', 0)
                            ->sum('MontantPaye');

                        if ($alreadyPaid + $amt > $expected) {
                            $remaining = max(0, $expected - $alreadyPaid);
                            $libelle = TypePaiement::where('IdTypePaiement', $paie['typeId'])->value('LibelleTypePaiement') ?? '';
                            throw new \Exception("Le montant saisi pour le paiement de type {$libelle} ({$amt} FCFA) dépasse le montant requis ou restant à payer ({$remaining} FCFA).");
                        }

                        $saved[] = Paiement::create([
                            'IdInscription' => $apprenantId,
                            'IdTypePaiement' => $paie['typeId'],
                            'DatePaiement' => $date,
                            'DateSaisie' => $dateSaisie,
                            'MontantPaye' => $amt,
                            'IdTranche' => 0,
                            'AnneeScolaire' => $currentYearId,
                            'EstAnnule' => 0,
                            'IdMontantFrais' => $matchingMF ? $matchingMF->IdMontantFrais : null,
                        ]);
                    }
                    return $saved;
                });

                \App\Models\CalculMontant::recalculate($apprenantId);

                // Update inscription summary fields for inscription fees
                $insc = Inscription::find($apprenantId);
                if ($insc) {
                    $paidInscription = Paiement::where('IdInscription', $apprenantId)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId)
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');

                    $expectedInscription = MontantFrais::where('ecole_id', $ecoleId)
                        ->where('IdNiveau', $niveauId)
                        ->where('IdAnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId)
                        ->value('Montant') ?? 0;

                    $insc->update([
                        'TotalPayeInscription' => $paidInscription,
                        'ResteAPayerInscription' => max(0, $expectedInscription - $paidInscription),
                    ]);
                }

                $firstPaymentSaved = collect($createdPayments)->first();

            } else {
                // Single Payment Mode
                $request->validate([
                    'typePaiement' => 'required|exists:typepaiement,IdTypePaiement',
                    'montant' => 'required|numeric|min:1',
                ]);

                $typePaiementId = $request->typePaiement;
                $montant = $this->sanitizeAmount($request->montant);
                $niveauId = $inscription->classe?->IdNiveau;

                $inscriptionType = TypePaiement::where('ecole_id', $ecoleId)
                    ->where('LibelleTypePaiement', 'INSCRIPTION')
                    ->first();
                $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

                $scolariteType = TypePaiement::where('ecole_id', $ecoleId)
                    ->where('LibelleTypePaiement', 'SCOLARITE')
                    ->first();
                $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

                // Logic check: If paying Scolarite, check Inscription first
                if ($typePaiementId == $scolariteTypeId && $statut !== 'ancien') {
                    $inscriptionConfig = MontantFrais::where('ecole_id', $ecoleId)
                        ->where('IdNiveau', $niveauId)
                        ->where('IdAnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId) // INSCRIPTION
                        ->first();

                    $expectedInscription = $inscriptionConfig ? $inscriptionConfig->Montant : 0;

                    $alreadyPaidInscription = Paiement::where('IdInscription', $apprenantId)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId)
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');

                    if ($alreadyPaidInscription < $expectedInscription) {
                        return redirect()->back()->with('error', 'Veuillez d\'abord solder les frais d\'inscription (' . ($expectedInscription - $alreadyPaidInscription) . ' FCFA restants).');
                    }
                }

                $firstPaymentSaved = DB::transaction(function () use ($apprenantId, $typePaiementId, $date, $dateSaisie, $montant, $currentYearId, $niveauId, $ecoleId, $inscriptionTypeId) {
                    $matchingMF = MontantFrais::where('ecole_id', $ecoleId)
                        ->where('IdAnneeScolaire', $currentYearId)
                        ->where('IdNiveau', $niveauId)
                        ->where('IdTypePaiement', $typePaiementId)
                        ->first();

                    $expected = $matchingMF ? $matchingMF->Montant : 0;
                    $alreadyPaid = Paiement::where('IdInscription', $apprenantId)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $typePaiementId)
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');

                    if ($alreadyPaid + $montant > $expected) {
                        $remaining = max(0, $expected - $alreadyPaid);
                        $libelle = TypePaiement::where('IdTypePaiement', $typePaiementId)->value('LibelleTypePaiement') ?? '';
                        throw new \Exception("Le montant saisi pour le paiement de type {$libelle} ({$montant} FCFA) dépasse le montant requis ou restant à payer ({$remaining} FCFA).");
                    }

                    $p = Paiement::create([
                        'IdInscription' => $apprenantId,
                        'IdTypePaiement' => $typePaiementId,
                        'DatePaiement' => $date,
                        'DateSaisie' => $dateSaisie,
                        'MontantPaye' => $montant,
                        'IdTranche' => 0,
                        'AnneeScolaire' => $currentYearId,
                        'EstAnnule' => 0,
                        'IdMontantFrais' => $matchingMF ? $matchingMF->IdMontantFrais : null,
                    ]);

                    \App\Models\CalculMontant::recalculate($apprenantId);

                    // Update inscription summary fields for inscription fees
                    $insc = Inscription::find($apprenantId);
                    if ($insc) {
                        $paidInscription = Paiement::where('IdInscription', $apprenantId)
                            ->where('AnneeScolaire', $currentYearId)
                            ->where('IdTypePaiement', $inscriptionTypeId)
                            ->where('EstAnnule', 0)
                            ->sum('MontantPaye');

                        $expectedInscription = MontantFrais::where('ecole_id', $ecoleId)
                            ->where('IdNiveau', $niveauId)
                            ->where('IdAnneeScolaire', $currentYearId)
                            ->where('IdTypePaiement', $inscriptionTypeId)
                            ->value('Montant') ?? 0;

                        $insc->update([
                            'TotalPayeInscription' => $paidInscription,
                            'ResteAPayerInscription' => max(0, $expectedInscription - $paidInscription),
                        ]);
                    }
                    // Notify OptiCom of the manual payment (sale)
            $this->reportSaleToOptiCom(
                $inscription,
                $totalMontant,
                $firstPaymentSaved ? $firstPaymentSaved->IdPaiement : null
            );

                    return $p;
                });
            }

            // Automatic receipt sending has been disabled per user request.
            // Receipts must now be dispatched manually from the History panel.
            return redirect()->route('paiements.index')->with('success', 'Paiement enregistré avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function annuler($id)
    {
        $paiement = Paiement::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);
        $paiement->update(['EstAnnule' => 1]);
        \App\Models\CalculMontant::recalculate($paiement->IdInscription);

        // Update inscription summary fields
        $insc = Inscription::find($paiement->IdInscription);
        if ($insc) {
            $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
            
            $ecoleId = $insc->ecole_id;
            $inscriptionType = TypePaiement::where('ecole_id', $ecoleId)
                ->where('LibelleTypePaiement', 'INSCRIPTION')
                ->first();
            $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

            $paidInscription = Paiement::where('IdInscription', $insc->IdInscription)
                ->where('AnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->where('EstAnnule', 0)
                ->sum('MontantPaye');

            $expectedInscription = MontantFrais::where('ecole_id', $ecoleId)
                ->where('IdNiveau', $insc->classe?->IdNiveau)
                ->where('IdAnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $inscriptionTypeId)
                ->value('Montant') ?? 0;

            $insc->update([
                'TotalPayeInscription' => $paidInscription,
                'ResteAPayerInscription' => max(0, $expectedInscription - $paidInscription),
            ]);
        }

        return redirect()->back()->with('success', 'Paiement annulé.');
    }

    public function storeMoratoire(Request $request)
    {
        $request->validate([
            'apprenant' => 'required|exists:inscription,IdInscription',
            'dateLimite' => 'required|date',
            'detailMoratoire' => 'required|string',
        ]);

        DB::table('moratoire')->insert([
            'IdInscription' => $request->apprenant,
            'DateLimiteMoratoire' => $request->dateLimite,
            'DetailMoratoire' => $request->detailMoratoire,
            'ecole_id' => Auth::user()->ecole_id,
        ]);

        return redirect()->back()->with('success', 'Moratoire enregistré.');
    }

    public function impayes(Request $request, ImpayeService $impayeService)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;

        $classes = $ecoleId ? Classe::where('ecole_id', $ecoleId)->orderBy('LibelleClasse')->get() : Classe::orderBy('LibelleClasse')->get();
        $selectedClass = $request->input('selected_class');
        $selectedStudent = $request->input('selected_student');
        $minMontant = $request->input('min_montant');
        $dateActualisation = date('Y-m-d');

        $apprenantsList = Inscription::with('apprenant', 'classe')
            ->where('AnneeScolaire', $currentYearId)
            ->when($ecoleId, fn ($q) => $q->where('ecole_id', $ecoleId))
            ->when($selectedClass, fn ($q) => $q->where('IdClasse', $selectedClass))
            ->get();

        $report = $impayeService->buildReport([
            'selected_class' => $selectedClass,
            'selected_student' => $selectedStudent,
            'min_montant' => $minMontant,
        ]);

        return view('paiements.impayes', compact(
            'classes',
            'apprenantsList',
            'selectedClass',
            'selectedStudent',
            'minMontant',
            'dateActualisation',
            'report'
        ));
    }

    public function impayesStudentPayments(int $id, ImpayeService $impayeService)
    {
        $inscription = Inscription::with(['apprenant', 'classe'])->findOrFail($id);
        $paiements = $impayeService->getStudentPayments($id);

        return response()->json([
            'student' => [
                'nom' => $inscription->apprenant->NomApprenant,
                'prenom' => $inscription->apprenant->PrenomApprenant,
                'classe' => $inscription->classe->LibelleClasse ?? '—',
            ],
            'paiements' => $paiements,
        ]);
    }

    public function impayesPdf(Request $request, ImpayeService $impayeService)
    {
        $type = $request->input('type', 'liste');
        $report = $impayeService->buildReport([
            'selected_class' => $request->input('selected_class'),
            'selected_student' => $request->input('selected_student'),
            'min_montant' => $request->input('min_montant'),
        ]);

        $ecole = Auth::user()->ecole;
        $filename = $type === 'rapport'
            ? 'rapport_impayes_' . date('Y-m-d') . '.pdf'
            : 'liste_impayes_' . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('paiements.impayes_pdf', [
            'report' => $report,
            'ecole' => $ecole,
            'type' => $type,
            'generatedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }

    public function storeTypePaiement(Request $request)
    {
        $request->validate([
            'LibelleTypePaiement' => 'required|string|max:50|unique:typepaiement,LibelleTypePaiement,NULL,id,ecole_id,' . Auth::user()->ecole_id,
            'IsPrincipal' => 'nullable|boolean',
        ]);

        TypePaiement::create([
            'ecole_id' => Auth::user()->ecole_id,
            'LibelleTypePaiement' => strtoupper($request->LibelleTypePaiement),
            'Montant' => 0,
            'IdNiveau' => 0,
            'IsPrincipal' => $request->filled('IsPrincipal') ? 1 : 0,
        ]);

        return redirect()->route('settings.index')->with('success', 'Type de paiement enregistré avec succès.')->with('open_tab', 'fees');
    }

    public function storeMontantFrais(Request $request)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $rows = $request->input('rows', []);
        
        DB::transaction(function () use ($rows, $currentYearId) {
            foreach ($rows as $row) {
                $niveauId = $row['IdNiveau'] ?? null;
                if (!$niveauId) continue;
                
                if (isset($row['fees']) && is_array($row['fees'])) {
                    foreach ($row['fees'] as $typePaiementId => $montant) {
                        $montant = floatval($montant ?? 0);
                        
                        MontantFrais::updateOrCreate(
                            [
                                'ecole_id' => Auth::user()->ecole_id,
                                'IdAnneeScolaire' => $currentYearId,
                                'IdNiveau' => $niveauId,
                                'IdTypePaiement' => $typePaiementId
                            ],
                            [
                                'Montant' => $montant
                            ]
                        );
                    }
                }
            }
        });

        return redirect()->back()->with('success', 'Tarifs mis à jour avec succès.');
    }

    public function deleteMontantFrais($niveauId)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        try {
            MontantFrais::where('IdAnneeScolaire', $currentYearId)
                ->where('IdNiveau', $niveauId)
                ->delete();
            return redirect()->back()->with('success', 'Configuration tarifaire supprimée pour cette classe.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Impossible de supprimer cette configuration car elle est déjà liée à des paiements.');
        }
    }

    public function updateTypePaiement(Request $request, $id)
    {
        $type = TypePaiement::findOrFail($id);
        
        $request->validate([
            'LibelleTypePaiement' => 'required|string|max:50|unique:typepaiement,LibelleTypePaiement,' . $id . ',IdTypePaiement,ecole_id,' . Auth::user()->ecole_id,
            'IsPrincipal' => 'nullable|boolean',
        ]);

        $type->update([
            'LibelleTypePaiement' => strtoupper($request->LibelleTypePaiement),
            'IsPrincipal' => $request->filled('IsPrincipal') ? 1 : 0,
        ]);

        return redirect()->route('settings.index')->with('success', 'Type de paiement modifié avec succès.')->with('open_tab', 'fees');
    }

    public function deleteTypePaiement($id)
    {
        $type = TypePaiement::findOrFail($id);

        $hasFrais = MontantFrais::where('IdTypePaiement', $id)->exists();
        if ($hasFrais) {
            return redirect()->route('settings.index')->with('error', 'Impossible de supprimer ce type car il est déjà configuré dans la grille des classes.')->with('open_tab', 'fees');
        }

        try {
            $type->delete();
            return redirect()->route('settings.index')->with('success', 'Type de paiement supprimé avec succès.')->with('open_tab', 'fees');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')->with('error', 'Impossible de supprimer ce type car il est lié à d\'autres enregistrements.')->with('open_tab', 'fees');
        }
    }

    public function getStudentBalances(int $id)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;
        $inscription = Inscription::with(['classe', 'apprenant'])->where('ecole_id', $ecoleId)->findOrFail($id);
        $niveauId = $inscription->classe?->IdNiveau;

        $typesPaiement = TypePaiement::where('ecole_id', $ecoleId)->get();
        $frais = MontantFrais::where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $niveauId)
            ->where('ecole_id', $ecoleId)
            ->get()
            ->keyBy('IdTypePaiement');

        $balances = [];
        foreach ($typesPaiement as $type) {
            $expected = isset($frais[$type->IdTypePaiement]) ? (int)$frais[$type->IdTypePaiement]->Montant : 0;
            
            $paid = (int) Paiement::where('IdInscription', $id)
                ->where('AnneeScolaire', $currentYearId)
                ->where('IdTypePaiement', $type->IdTypePaiement)
                ->where('EstAnnule', 0)
                ->sum('MontantPaye');

            $remaining = max(0, $expected - $paid);

            $balances[] = [
                'type_id' => $type->IdTypePaiement,
                'libelle' => $type->LibelleTypePaiement,
                'expected' => $expected,
                'paid' => $paid,
                'remaining' => $remaining,
            ];
        }

        return response()->json([
            'student' => [
                'nom' => $inscription->apprenant->NomApprenant,
                'prenom' => $inscription->apprenant->PrenomApprenant,
                'classe' => $inscription->classe->LibelleClasse ?? '—',
                'statut' => $inscription->Statut,
            ],
            'balances' => $balances,
        ]);
    }

    public function downloadReceipt(int $id)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $ecole = Auth::user()->ecole;
        
        $payment = Paiement::where('ecole_id', $ecole->id)->findOrFail($id);
        $inscription = Inscription::with(['classe', 'apprenant'])->findOrFail($payment->IdInscription);
        $anneeScolaire = \App\Models\AnneeScolaire::find($payment->AnneeScolaire);
        
        if ($payment->created_at) {
            $payments = Paiement::with('typePaiement')
                ->where('IdInscription', $payment->IdInscription)
                ->where('created_at', $payment->created_at)
                ->where('EstAnnule', 0)
                ->get();
        } else {
            $payments = collect([$payment->load('typePaiement')]);
        }

        $niveauId = $inscription->classe?->IdNiveau;
        $frais = MontantFrais::where('IdAnneeScolaire', $payment->AnneeScolaire)
            ->where('IdNiveau', $niveauId)
            ->where('ecole_id', $ecole->id)
            ->get()
            ->keyBy('IdTypePaiement');

        $remainingBalances = [];
        foreach ($payments as $p) {
            $expected = isset($frais[$p->IdTypePaiement]) ? (int)$frais[$p->IdTypePaiement]->Montant : 0;
            $paid = (int) Paiement::where('IdInscription', $payment->IdInscription)
                ->where('AnneeScolaire', $payment->AnneeScolaire)
                ->where('IdTypePaiement', $p->IdTypePaiement)
                ->where('EstAnnule', 0)
                ->sum('MontantPaye');
            
            $remainingBalances[$p->IdTypePaiement] = max(0, $expected - $paid);
        }

        $dateSaisie = $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($payment->DateSaisie));
        $datePaiement = date('d/m/Y', strtotime($payment->DatePaiement));
        $qrCodeDataUri = $this->getReceiptQrCodeDataUri($payment);

        $pdf = Pdf::loadView('paiements.recu_pdf', [
            'ecole' => $ecole,
            'student' => $inscription->apprenant,
            'classe' => $inscription->classe,
            'anneeScolaire' => $anneeScolaire,
            'payments' => $payments,
            'remainingBalances' => $remainingBalances,
            'paymentReferenceId' => $payment->IdPaiement,
            'dateSaisie' => $dateSaisie,
            'datePaiement' => $datePaiement,
            'qrCodeDataUri' => $qrCodeDataUri,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('recu_paiement_' . $payment->IdPaiement . '.pdf');
    }

    public function sendReceiptEmail(int $id)
    {
        try {
            $payment = Paiement::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);
            $inscription = $payment->inscription;
            $parent = $inscription->apprenant->parent()->first();
            $parentEmail = $parent ? $parent->EmailParent : null;

            if (!$parentEmail) {
                return redirect()->back()->with('error', "Ce parent n'a pas d'adresse e-mail configurée.");
            }

            $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
            $ecoleId = Auth::user()->ecole_id;
            $ecole = Auth::user()->ecole;
            $anneeScolaire = \App\Models\AnneeScolaire::find($payment->AnneeScolaire);

            $latestCreatedAt = $payment->created_at;
            if ($latestCreatedAt) {
                $payments = Paiement::with('typePaiement')
                    ->where('IdInscription', $payment->IdInscription)
                    ->where('created_at', $latestCreatedAt)
                    ->where('EstAnnule', 0)
                    ->get();
            } else {
                $payments = collect([$payment->load('typePaiement')]);
            }

            $niveauId = $inscription->classe?->IdNiveau;
            $frais = MontantFrais::where('IdAnneeScolaire', $payment->AnneeScolaire)
                ->where('IdNiveau', $niveauId)
                ->where('ecole_id', $ecole->id)
                ->get()
                ->keyBy('IdTypePaiement');

            $remainingBalances = [];
            foreach ($payments as $p) {
                $expected = isset($frais[$p->IdTypePaiement]) ? (int)$frais[$p->IdTypePaiement]->Montant : 0;
                $paid = (int) Paiement::where('IdInscription', $payment->IdInscription)
                    ->where('AnneeScolaire', $payment->AnneeScolaire)
                    ->where('IdTypePaiement', $p->IdTypePaiement)
                    ->where('EstAnnule', 0)
                    ->sum('MontantPaye');
                $remainingBalances[$p->IdTypePaiement] = max(0, $expected - $paid);
            }

            $dateSaisie = $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($payment->DateSaisie));
            $datePaiementVal = date('d/m/Y', strtotime($payment->DatePaiement));
            $qrCodeDataUri = $this->getReceiptQrCodeDataUri($payment);

            $pdf = Pdf::loadView('paiements.recu_pdf', [
                'ecole' => $ecole,
                'student' => $inscription->apprenant,
                'classe' => $inscription->classe,
                'anneeScolaire' => $anneeScolaire,
                'payments' => $payments,
                'remainingBalances' => $remainingBalances,
                'paymentReferenceId' => $payment->IdPaiement,
                'dateSaisie' => $dateSaisie,
                'datePaiement' => $datePaiementVal,
                'qrCodeDataUri' => $qrCodeDataUri,
            ])->setPaper('a4', 'portrait');

            $pdfContent = $pdf->output();
            $pdfName = 'recu_paiement_' . $payment->IdPaiement . '.pdf';

            Mail::to($parentEmail)->send(new \App\Mail\PaiementRecuMail($inscription->apprenant, $ecole->name ?? $ecole->NomEcole, $pdfContent, $pdfName));

            return redirect()->back()->with('success', "Le reçu de paiement a été envoyé au parent par e-mail.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Erreur lors de l'envoi du reçu : " . $e->getMessage());
        }
    }

    public function bulkSendReceiptEmails(Request $request)
    {
        $paymentIds = $request->input('payment_ids', []);
        if (empty($paymentIds)) {
            return redirect()->back()->with('error', "Aucun paiement sélectionné.");
        }

        $sentCount = 0;
        $failedCount = 0;
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;
        $ecole = Auth::user()->ecole;
        $anneeScolaire = \App\Models\AnneeScolaire::find($currentYearId);

        foreach ($paymentIds as $id) {
            try {
                $payment = Paiement::where('ecole_id', $ecoleId)->find($id);
                if (!$payment) continue;

                $inscription = $payment->inscription;
                $parent = $inscription->apprenant->parent()->first();
                $parentEmail = $parent ? $parent->EmailParent : null;

                if (!$parentEmail) {
                    $failedCount++;
                    continue;
                }

                $latestCreatedAt = $payment->created_at;
                if ($latestCreatedAt) {
                    $payments = Paiement::with('typePaiement')
                        ->where('IdInscription', $payment->IdInscription)
                        ->where('created_at', $latestCreatedAt)
                        ->where('EstAnnule', 0)
                        ->get();
                } else {
                    $payments = collect([$payment->load('typePaiement')]);
                }

                $niveauId = $inscription->classe?->IdNiveau;
                $frais = MontantFrais::where('IdAnneeScolaire', $payment->AnneeScolaire)
                    ->where('IdNiveau', $niveauId)
                    ->where('ecole_id', $ecole->id)
                    ->get()
                    ->keyBy('IdTypePaiement');

                $remainingBalances = [];
                foreach ($payments as $p) {
                    $expected = isset($frais[$p->IdTypePaiement]) ? (int)$frais[$p->IdTypePaiement]->Montant : 0;
                    $paid = (int) Paiement::where('IdInscription', $payment->IdInscription)
                        ->where('AnneeScolaire', $payment->AnneeScolaire)
                        ->where('IdTypePaiement', $p->IdTypePaiement)
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');
                    $remainingBalances[$p->IdTypePaiement] = max(0, $expected - $paid);
                }

                $dateSaisie = $payment->created_at ? $payment->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($payment->DateSaisie));
                $datePaiementVal = date('d/m/Y', strtotime($payment->DatePaiement));
                $qrCodeDataUri = $this->getReceiptQrCodeDataUri($payment);

                $pdf = Pdf::loadView('paiements.recu_pdf', [
                    'ecole' => $ecole,
                    'student' => $inscription->apprenant,
                    'classe' => $inscription->classe,
                    'anneeScolaire' => $anneeScolaire,
                    'payments' => $payments,
                    'remainingBalances' => $remainingBalances,
                    'paymentReferenceId' => $payment->IdPaiement,
                    'dateSaisie' => $dateSaisie,
                    'datePaiement' => $datePaiementVal,
                    'qrCodeDataUri' => $qrCodeDataUri,
                ])->setPaper('a4', 'portrait');

                $pdfContent = $pdf->output();
                $pdfName = 'recu_paiement_' . $payment->IdPaiement . '.pdf';

                Mail::to($parentEmail)->send(new \App\Mail\PaiementRecuMail($inscription->apprenant, $ecole->name ?? $ecole->NomEcole, $pdfContent, $pdfName));
                $sentCount++;
            } catch (\Exception $e) {
                $failedCount++;
            }
        }

        if ($failedCount > 0) {
            return redirect()->back()->with('success', "Envoi en bloc terminé. $sentCount reçus envoyés, $failedCount échecs (ex: e-mail parent non configuré).");
        }
        return redirect()->back()->with('success', "$sentCount reçus de paiement ont été envoyés par e-mail.");
    }

    public function downloadMoratoirePdf()
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();
        $ecole = Auth::user()->ecole;
        
        $moratoires = DB::table('moratoire as m')
            ->join('inscription as i', 'm.IdInscription', '=', 'i.IdInscription')
            ->join('apprenants as a', 'i.IdApprenant', '=', 'a.IdApprenant')
            ->join('classes as c', 'i.IdClasse', '=', 'c.IdClasse')
            ->where('i.ecole_id', Auth::user()->ecole_id)
            ->where('i.AnneeScolaire', $currentYearId)
            ->whereDate('m.DateLimiteMoratoire', '>=', date('Y-m-d'))
            ->select('m.IdMoratoire', 'a.NomApprenant', 'a.PrenomApprenant', 'c.LibelleClasse', 'm.DetailMoratoire', 'm.DateLimiteMoratoire')
            ->get();

        $pdf = Pdf::loadView('paiements.moratoires_pdf', [
            'ecole' => $ecole,
            'moratoires' => $moratoires,
            'dateEdition' => date('d/m/Y H:i'),
        ]);

        return $pdf->download('liste_moratoires_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Public page to verify authenticity of a payment receipt.
     */
    public function verifyReceipt(Request $request, int $payment)
    {
        if (!$request->hasValidSignature()) {
            return view('paiements.recu_verify', [
                'valid' => false,
                'message' => 'Ce lien de vérification est invalide ou a expiré.',
            ]);
        }

        try {
            $paymentModel = Paiement::with(['inscription.apprenant', 'inscription.classe'])->findOrFail($payment);
            $ecole = $paymentModel->inscription->ecole;
            $anneeScolaire = \App\Models\AnneeScolaire::find($paymentModel->AnneeScolaire);

            // Fetch other payments made at the same time if created_at exists
            if ($paymentModel->created_at) {
                $payments = Paiement::with('typePaiement')
                    ->where('IdInscription', $paymentModel->IdInscription)
                    ->where('created_at', $paymentModel->created_at)
                    ->where('EstAnnule', 0)
                    ->get();
            } else {
                $payments = collect([$paymentModel->load('typePaiement')]);
            }

            // Calculate remaining balances for the receipt
            $niveauId = $paymentModel->inscription->classe?->IdNiveau;
            $frais = MontantFrais::where('IdAnneeScolaire', $paymentModel->AnneeScolaire)
                ->where('IdNiveau', $niveauId)
                ->where('ecole_id', $ecole->id)
                ->get()
                ->keyBy('IdTypePaiement');

            $remainingBalances = [];
            foreach ($payments as $p) {
                $expected = isset($frais[$p->IdTypePaiement]) ? (int)$frais[$p->IdTypePaiement]->Montant : 0;
                $paid = (int) Paiement::where('IdInscription', $paymentModel->IdInscription)
                    ->where('AnneeScolaire', $paymentModel->AnneeScolaire)
                    ->where('IdTypePaiement', $p->IdTypePaiement)
                    ->where('EstAnnule', 0)
                    ->sum('MontantPaye');
                $remainingBalances[$p->IdTypePaiement] = max(0, $expected - $paid);
            }

            $dateSaisie = $paymentModel->created_at ? $paymentModel->created_at->format('d/m/Y H:i') : date('d/m/Y', strtotime($paymentModel->DateSaisie));
            $datePaiement = date('d/m/Y', strtotime($paymentModel->DatePaiement));

            return view('paiements.recu_verify', [
                'valid' => true,
                'message' => 'Ce reçu a été émis officiellement par OptiSchool.',
                'payment' => $paymentModel,
                'payments' => $payments,
                'remainingBalances' => $remainingBalances,
                'student' => $paymentModel->inscription->apprenant,
                'classe' => $paymentModel->inscription->classe,
                'ecole' => $ecole,
                'anneeScolaire' => $anneeScolaire,
                'dateSaisie' => $dateSaisie,
                'datePaiement' => $datePaiement,
            ]);
        } catch (\Exception $e) {
            return view('paiements.recu_verify', [
                'valid' => false,
                'message' => 'Impossible de retrouver les informations de ce reçu.',
            ]);
        }
    }
}

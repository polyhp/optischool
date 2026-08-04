<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Services\SchoolYearService;
use App\Services\BulletinPdfService;
use App\Models\ParentModel;
use App\Models\MontantFrais;
use App\Models\Presence;
use App\Models\Note;
use App\Models\Lecon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected BulletinPdfService $bulletinPdfService
    ) {}

    public function index(Request $request)
    {
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();
        $currentYearLibelle = SchoolYearService::activeYearLibelleFromDb() ?? 'Non définie';

        // 1. If user role is parent, gather child portal data
        if (Auth::user() && Auth::user()->role === 'parent') {
            $parentId = Auth::user()->parent_id;
            $parent = ParentModel::find($parentId);
            $children = $parent ? $parent->apprenants : collect();

            $activeChildId = $request->input('active_child_id');
            if (!$activeChildId && $children->isNotEmpty()) {
                $activeChildId = $children->first()->IdApprenant;
            }

            $childrenData = [];
            foreach ($children as $child) {
                // Find active registration for current year
                $inscription = Inscription::with(['classe.niveau'])
                    ->where('IdApprenant', $child->IdApprenant)
                    ->where('AnneeScolaire', $currentYearId)
                    ->first();

                if ($inscription) {
                    $levelId = $inscription->classe?->IdNiveau;
                    $idInsc = $inscription->IdInscription;
                    $classId = $inscription->IdClasse;

                    // Retrieve cached/stored balances from calculmontant table
                    $calc = \App\Models\CalculMontant::where('IdInscription', $idInsc)->first();
                    if (!$calc) {
                        $calc = \App\Models\CalculMontant::recalculate($idInsc);
                    }
                    $reste_total = $calc ? $calc->reste_total : 0.00;

                    // Fetch student absences
                    $absences = Presence::where('id_inscription', $idInsc)
                        ->where(function($q) {
                            $q->where('matin', 0)->orWhere('soir', 0);
                        })
                        ->orderBy('date', 'desc')
                        ->get();

                    // Fetch student grades/notes
                    $allNotes = Note::with(['lecon.cours', 'typeEvaluation'])
                        ->where('id_inscription', $idInsc)
                        ->orderBy('date_note', 'desc')
                        ->get();

                    $uniqueTypes = $allNotes->pluck('typeEvaluation')->filter()->unique('id_type_evaluation')->values();
                    if ($uniqueTypes->isEmpty()) {
                        $uniqueTypes = \App\Models\TypeEvaluation::all();
                    }

                    // Get selected type evaluation id
                    $selectedTypeEvalId = $request->input('type_evaluation_id');
                    if (!$selectedTypeEvalId && $uniqueTypes->isNotEmpty()) {
                        $selectedTypeEvalId = $uniqueTypes->first()->id_type_evaluation;
                    } else {
                        $selectedTypeEvalId = (int) $selectedTypeEvalId;
                    }

                    $notes = $allNotes->where('id_type_evaluation', $selectedTypeEvalId);

                    $ecoleId = Auth::user()->ecole_id;
                    $scolariteType = \App\Models\TypePaiement::where('ecole_id', $ecoleId)
                        ->where('LibelleTypePaiement', 'SCOLARITE')
                        ->first();
                    $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

                    // Calculate tuition tranches and reste_tranche
                    $paidScol = DB::table('paiement')
                        ->where('ecole_id', $ecoleId)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('IdInscription', $idInsc)
                        ->where('IdTypePaiement', $scolariteTypeId) // SCOLARITE
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');

                    $tranchesList = DB::table('tranche')
                        ->where('ecole_id', Auth::user()->ecole_id)
                        ->where('IdAnneeScolaire', $currentYearId)
                        ->where('IdNiveau', $levelId)
                        ->orderBy('DateLimitePaiement')
                        ->get();

                    $today = date('Y-m-d');
                    $reste_tranche = $calc ? $calc->reste_tranche : 0.00;
                    $tempPaid = $paidScol;
                    $tranchesStatus = [];

                    foreach ($tranchesList as $tranche) {
                        $amount = $tranche->MontantTranche;
                        $covered = min($amount, max(0, $tempPaid));
                        $tempPaid -= $covered;
                        $unpaid = $amount - $covered;

                        $isOverdue = ($tranche->DateLimitePaiement <= $today);

                        if ($unpaid <= 0) {
                            $statusLabel = 'Payée';
                            $statusClass = 'bg-success-subtle text-success';
                        } elseif ($covered > 0) {
                            $statusLabel = 'Partielle';
                            $statusClass = 'bg-warning-subtle text-warning';
                        } else {
                            $statusLabel = $isOverdue ? 'En retard' : 'Impayée';
                            $statusClass = $isOverdue ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary';
                        }

                        $tranchesStatus[] = [
                            'tranche' => $tranche,
                            'covered' => $covered,
                            'unpaid' => $unpaid,
                            'status_label' => $statusLabel,
                            'status_class' => $statusClass,
                            'is_overdue' => $isOverdue,
                        ];
                    }

                    // Fetch class lessons
                    $lecons = Lecon::with('cours')
                        ->where('id_niveau', $levelId)
                        ->get();

                    // Calculate general average for ALL students in class to compute rank
                    $classInscriptions = Inscription::where('IdClasse', $classId)
                        ->where('AnneeScolaire', $currentYearId)
                        ->get();

                    $allAverages = [];
                    foreach ($classInscriptions as $classInsc) {
                        $studentNotes = Note::where('id_inscription', $classInsc->IdInscription)
                            ->where('id_classe', $classId)
                            ->where('id_type_evaluation', $selectedTypeEvalId)
                            ->get();

                        $sumAverages = 0;
                        $subjectsWithNotes = 0;
                        foreach ($lecons as $lec) {
                            $lecNotes = $studentNotes->where('id_lecon', $lec->id_lecon);
                            if ($lecNotes->count() > 0) {
                                $sumAverages += $lecNotes->avg('note');
                                $subjectsWithNotes++;
                            }
                        }
                        $avgGen = $subjectsWithNotes > 0 ? ($sumAverages / $subjectsWithNotes) : null;
                        $allAverages[$classInsc->IdInscription] = $avgGen;
                    }

                    // Sort averages descending
                    arsort($allAverages);
                    $rank = '▬';
                    $rankIndex = 1;
                    foreach ($allAverages as $inscId => $avgGen) {
                        if ($inscId == $idInsc) {
                            $rank = $avgGen !== null ? $rankIndex : '▬';
                            break;
                        }
                        if ($avgGen !== null) {
                            $rankIndex++;
                        }
                    }

                    // Compute specific child's subjects details
                    $childNotes = Note::where('id_inscription', $idInsc)
                        ->where('id_classe', $classId)
                        ->where('id_type_evaluation', $selectedTypeEvalId)
                        ->get();

                    $subjectsDetails = [];
                    $childSumAverages = 0;
                    $childSubjectsWithNotes = 0;

                    foreach ($lecons as $lec) {
                        $lecNotes = $childNotes->where('id_lecon', $lec->id_lecon);
                        if ($lecNotes->count() > 0) {
                            $avg = $lecNotes->avg('note');
                            $subjectsDetails[] = [
                                'name' => $lec->cours->libellecours,
                                'coef' => $lec->coef,
                                'average' => $avg,
                                'weighted' => $avg,
                            ];
                            $childSumAverages += $avg;
                            $childSubjectsWithNotes++;
                        } else {
                            $subjectsDetails[] = [
                                'name' => $lec->cours->libellecours,
                                'coef' => $lec->coef,
                                'average' => null,
                                'weighted' => 0,
                            ];
                        }
                    }

                    $childGeneralAverage = $childSubjectsWithNotes > 0 ? ($childSumAverages / $childSubjectsWithNotes) : null;
                    $childTotalWeighted = $childSumAverages;
                    $childTotalCoefs = $childSubjectsWithNotes;

                    $bulletin = null;
                    if ($reste_total <= 0) {
                        try {
                            $bulletin = $this->bulletinPdfService->prepareViewData($idInsc, $selectedTypeEvalId);
                        } catch (\Throwable) {
                            $bulletin = null;
                        }
                    }

                    $childPayments = Paiement::with('typePaiement')
                        ->where('IdInscription', $idInsc)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('EstAnnule', 0)
                        ->orderBy('DatePaiement', 'desc')
                        ->orderBy('IdPaiement', 'desc')
                        ->get();

                    // Compute inscription remaining
                    $inscriptionType = \App\Models\TypePaiement::where('ecole_id', $ecoleId)
                        ->where('LibelleTypePaiement', 'INSCRIPTION')
                        ->first();
                    $inscriptionTypeId = $inscriptionType ? $inscriptionType->IdTypePaiement : 2;

                    $inscriptionConfig = MontantFrais::where('ecole_id', $ecoleId)
                        ->where('IdNiveau', $levelId)
                        ->where('IdAnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId)
                        ->first();

                    $expectedInsc = $inscriptionConfig ? $inscriptionConfig->Montant : 0;
                    $alreadyPaidInsc = Paiement::where('IdInscription', $idInsc)
                        ->where('AnneeScolaire', $currentYearId)
                        ->where('IdTypePaiement', $inscriptionTypeId)
                        ->where('EstAnnule', 0)
                        ->sum('MontantPaye');

                    $reste_inscription = max(0, $expectedInsc - $alreadyPaidInsc);

                    // Get all payment types configured for this ecole
                    $typesPaiement = \App\Models\TypePaiement::where('ecole_id', $ecoleId)->get();
                    $fraisConfig = MontantFrais::where('IdAnneeScolaire', $currentYearId)
                        ->where('IdNiveau', $levelId)
                        ->where('ecole_id', $ecoleId)
                        ->get()
                        ->keyBy('IdTypePaiement');

                    $paymentBalances = [];
                    foreach ($typesPaiement as $tp) {
                        $expected = isset($fraisConfig[$tp->IdTypePaiement]) ? (int)$fraisConfig[$tp->IdTypePaiement]->Montant : 0;
                        $paid = (int) Paiement::where('IdInscription', $idInsc)
                            ->where('AnneeScolaire', $currentYearId)
                            ->where('IdTypePaiement', $tp->IdTypePaiement)
                            ->where('EstAnnule', 0)
                            ->sum('MontantPaye');
                        $remaining = max(0, $expected - $paid);

                        if ($expected > 0) {
                            $paymentBalances[] = [
                                'type_id' => $tp->IdTypePaiement,
                                'libelle' => $tp->LibelleTypePaiement,
                                'expected' => $expected,
                                'paid' => $paid,
                                'remaining' => $remaining
                            ];
                        }
                    }

                    $childrenData[] = [
                        'child' => $child,
                        'inscription' => $inscription,
                        'reste_total' => $reste_total,
                        'reste_tranche' => $reste_tranche,
                        'reste_inscription' => $reste_inscription,
                        'payment_balances' => $paymentBalances,
                        'tranchesStatus' => $tranchesStatus,
                        'absences' => $absences,
                        'notes' => $notes,
                        'subjects' => $subjectsDetails,
                        'general_average' => $childGeneralAverage,
                        'total_weighted' => $childTotalWeighted,
                        'total_coef' => $childTotalCoefs,
                        'rank' => $rank,
                        'class_size' => count($classInscriptions),
                        'bulletin' => $bulletin,
                        'bulletin_record' => \App\Models\Bulletin::where('id_inscription', $idInsc)
                            ->where('id_evaluation', $selectedTypeEvalId)
                            ->first(),
                        'payments_history' => $childPayments,
                        'uniqueTypes' => $uniqueTypes,
                        'selectedTypeEvalId' => $selectedTypeEvalId,
                    ];
                }
            }

            return view('welcome', compact('currentYearLibelle', 'childrenData', 'parent', 'activeChildId'));
        }

        // 2. Standard Administration/Employee Dashboard
        $totalApprenants = Apprenant::count();
        $totalClasses = Classe::count();
        
        $totalInscriptions = Inscription::where('AnneeScolaire', $currentYearId)->count();
        
        $totalPaiements = Paiement::where('AnneeScolaire', $currentYearId)
            ->where('EstAnnule', 0)
            ->sum('MontantPaye');

        $recentPaiements = Paiement::with(['inscription.apprenant', 'inscription.classe'])
            ->where('AnneeScolaire', $currentYearId)
            ->where('EstAnnule', 0)
            ->orderBy('IdPaiement', 'desc')
            ->limit(5)
            ->get();

        return view('welcome', compact(
            'totalApprenants',
            'totalClasses',
            'totalInscriptions',
            'totalPaiements',
            'recentPaiements',
            'currentYearLibelle'
        ));
    }
}

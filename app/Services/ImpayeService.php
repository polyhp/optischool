<?php

namespace App\Services;

use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\Tranche;
use App\Models\TypePaiement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ImpayeService
{
    public function buildReport(array $filters = []): array
    {
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;
        $dateReference = date('Y-m-d');
        $selectedClass = $filters['selected_class'] ?? null;
        $selectedStudent = $filters['selected_student'] ?? null;
        $minMontant = isset($filters['min_montant']) && $filters['min_montant'] !== ''
            ? (int) $filters['min_montant']
            : null;

        $scolariteType = TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $scolariteTypeId = $scolariteType ? $scolariteType->IdTypePaiement : 1;

        $tranchesByNiveau = Tranche::where('ecole_id', $ecoleId)
            ->where('IdAnneeScolaire', $currentYearId)
            ->orderBy('DateLimitePaiement')
            ->get()
            ->groupBy('IdNiveau');

        $maxTranches = $tranchesByNiveau->map->count()->max() ?? 0;
        $trancheHeaders = [];
        for ($i = 0; $i < $maxTranches; $i++) {
            $trancheHeaders[] = [
                'index' => $i,
                'label' => 'Tranche ' . ($i + 1),
            ];
        }

        $paiements = DB::table('paiement')
            ->where('ecole_id', $ecoleId)
            ->where('AnneeScolaire', $currentYearId)
            ->where('IdTypePaiement', $scolariteTypeId)
            ->where('EstAnnule', 0)
            ->whereDate('DatePaiement', '<=', $dateReference)
            ->select('IdInscription', DB::raw('SUM(MontantPaye) as totalPaye'))
            ->groupBy('IdInscription')
            ->pluck('totalPaye', 'IdInscription')
            ->toArray();

        $moratoires = DB::table('moratoire as m')
            ->join('inscription as i', 'm.IdInscription', '=', 'i.IdInscription')
            ->where('i.ecole_id', $ecoleId)
            ->where('i.AnneeScolaire', $currentYearId)
            ->whereDate('m.DateLimiteMoratoire', '>', $dateReference)
            ->pluck('m.DateLimiteMoratoire', 'i.IdInscription')
            ->toArray();

        $query = Inscription::with(['apprenant', 'classe'])
            ->where('AnneeScolaire', $currentYearId)
            ->when($ecoleId, fn ($q) => $q->where('ecole_id', $ecoleId));

        if ($selectedClass) {
            $query->where('IdClasse', $selectedClass);
        }

        if ($selectedStudent) {
            $query->where('IdInscription', $selectedStudent);
        }

        $apprenants = $query->get();
        $lignes = [];
        $rapportsParClasse = [];

        foreach ($apprenants as $insc) {
            $idInsc = $insc->IdInscription;
            $niveauId = $insc->classe?->IdNiveau;
            $totalPaye = (int) ($paiements[$idInsc] ?? 0);
            $niveauTranches = $tranchesByNiveau->get($niveauId, collect());

            $remainingCredit = $totalPaye;
            $restesParTranche = [];
            $montantDu = 0;
            $montantTheorique = 0;

            foreach ($niveauTranches as $idx => $tranche) {
                $isOverdue = $tranche->DateLimitePaiement < $dateReference;
                if ($isOverdue) {
                    $montantTheorique += $tranche->MontantTranche;
                    $allocated = min($remainingCredit, (int) $tranche->MontantTranche);
                    $reste = (int) $tranche->MontantTranche - $allocated;
                    $restesParTranche[$idx] = $reste;
                    $montantDu += $reste;
                    $remainingCredit -= $allocated;
                } else {
                    $restesParTranche[$idx] = null;
                }
            }

            $hasMoratoire = isset($moratoires[$idInsc]);
            if ($hasMoratoire) {
                continue;
            }

            if ($montantDu <= 0) {
                continue;
            }

            if ($minMontant !== null && $montantDu < $minMontant) {
                continue;
            }

            $classeName = $insc->classe->LibelleClasse ?? '—';

            $ligne = [
                'id_inscription' => $idInsc,
                'nom' => $insc->apprenant->NomApprenant,
                'prenom' => $insc->apprenant->PrenomApprenant,
                'classe' => $classeName,
                'total_paye' => $totalPaye,
                'montant_du' => $montantDu,
                'montant_theorique' => $montantTheorique,
                'reste_total' => $montantDu,
                'restes_par_tranche' => $restesParTranche,
                'moratoire' => $hasMoratoire,
                'moratoire_date' => $hasMoratoire ? $moratoires[$idInsc] : null,
            ];

            $lignes[] = $ligne;

            if (!isset($rapportsParClasse[$classeName])) {
                $rapportsParClasse[$classeName] = [
                    'classe' => $classeName,
                    'nb_apprenants' => 0,
                    'total_du' => 0,
                    'total_paye' => 0,
                ];
            }

            $rapportsParClasse[$classeName]['nb_apprenants']++;
            $rapportsParClasse[$classeName]['total_du'] += $montantDu;
            $rapportsParClasse[$classeName]['total_paye'] += $totalPaye;
        }

        usort($lignes, fn ($a, $b) => $b['montant_du'] <=> $a['montant_du']);

        $totalGlobal = array_sum(array_column($lignes, 'montant_du'));

        return [
            'date_reference' => $dateReference,
            'tranche_headers' => $trancheHeaders,
            'lignes' => $lignes,
            'rapports_par_classe' => array_values($rapportsParClasse),
            'total_global' => $totalGlobal,
            'nb_impayes' => count($lignes),
        ];
    }

    public function getStudentPayments(int $inscriptionId): Collection
    {
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;

        return Paiement::with('typePaiement')
            ->where('IdInscription', $inscriptionId)
            ->where('AnneeScolaire', $currentYearId)
            ->when($ecoleId, fn ($q) => $q->where('ecole_id', $ecoleId))
            ->orderBy('DatePaiement', 'desc')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->IdPaiement,
                'date' => $p->DatePaiement,
                'date_formatted' => date('d/m/Y', strtotime($p->DatePaiement)),
                'type' => $p->typePaiement->LibelleTypePaiement ?? '—',
                'montant' => (int) $p->MontantPaye,
                'montant_formatted' => number_format($p->MontantPaye, 0, '.', ' ') . ' F',
                'annule' => (bool) $p->EstAnnule,
            ]);
    }
}

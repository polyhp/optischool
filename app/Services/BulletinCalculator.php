<?php

namespace App\Services;

use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Lecon;
use App\Models\Note;
class BulletinCalculator
{
    public function currentYearId(): int
    {
        return SchoolYearService::sessionYearIdOrDefault();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function compileClassBulletins(int $classeId, ?int $evaluationTypeId = null): array
    {
        $currentYearId = $this->currentYearId();
        $classe = Classe::with('niveau')->findOrFail($classeId);

        $inscriptions = Inscription::with('apprenant')
            ->where('IdClasse', $classeId)
            ->where('AnneeScolaire', $currentYearId)
            ->get();

        $lecons = Lecon::with('cours')
            ->where('id_niveau', $classe->IdNiveau)
            ->get();

        $bulletinData = [];

        foreach ($inscriptions as $ins) {
            $bulletinData[] = $this->compileStudentData($ins, $classe, $lecons, $inscriptions->count(), $evaluationTypeId);
        }

        usort($bulletinData, function ($a, $b) {
            if ($a['general_average'] === null) {
                return 1;
            }
            if ($b['general_average'] === null) {
                return -1;
            }

            return $b['general_average'] <=> $a['general_average'];
        });

        $rank = 1;
        foreach ($bulletinData as &$data) {
            $data['rank'] = $data['general_average'] !== null ? $rank++ : '▬';
        }
        unset($data);

        return $bulletinData;
    }

    public function compileSingleBulletin(int $idInscription, ?int $evaluationTypeId = null): array
    {
        $currentYearId = $this->currentYearId();

        $ins = Inscription::with('apprenant')->findOrFail($idInscription);
        $classe = Classe::with(['niveau', 'ecole'])->findOrFail($ins->IdClasse);

        if (!$evaluationTypeId) {
            $firstNote = Note::where('id_inscription', $idInscription)
                ->where('id_classe', $ins->IdClasse)
                ->first();
            if ($firstNote) {
                $evaluationTypeId = $firstNote->id_type_evaluation;
            } else {
                $firstType = \App\Models\TypeEvaluation::first();
                $evaluationTypeId = $firstType ? $firstType->id_type_evaluation : null;
            }
        }

        $lecons = Lecon::with('cours')
            ->where('id_niveau', $classe->IdNiveau)
            ->get();

        $classInscriptions = Inscription::where('IdClasse', $ins->IdClasse)
            ->where('AnneeScolaire', $currentYearId)
            ->get();

        $data = $this->compileStudentData($ins, $classe, $lecons, $classInscriptions->count(), $evaluationTypeId);

        $allAverages = [];
        foreach ($classInscriptions as $classInsc) {
            $compiled = $this->compileStudentData($classInsc, $classe, $lecons, $classInscriptions->count(), $evaluationTypeId);
            $allAverages[$classInsc->IdInscription] = $compiled['general_average'];
        }

        uasort($allAverages, function ($a, $b) {
            if ($a === null) {
                return 1;
            }
            if ($b === null) {
                return -1;
            }

            return $b <=> $a;
        });

        $rank = '▬';
        $rankIndex = 1;
        foreach ($allAverages as $inscId => $avgGen) {
            if ($inscId == $idInscription) {
                $rank = $avgGen !== null ? $rankIndex : '▬';
                break;
            }
            if ($avgGen !== null) {
                $rankIndex++;
            }
        }

        $ecole = $classe->ecole ?? \App\Models\Ecole::find($classe->ecole_id);
        $typeEvaluation = $evaluationTypeId ? \App\Models\TypeEvaluation::find($evaluationTypeId) : null;

        $bulletinRecord = \App\Models\Bulletin::where('id_inscription', $idInscription)
            ->where('id_evaluation', $evaluationTypeId)
            ->first();

        return [
            'inscription' => $ins,
            'student' => $ins->apprenant,
            'classe' => $classe,
            'subjects' => $data['subjects'],
            'generalAverage' => $data['general_average'],
            'totalWeighted' => $data['total_weighted'],
            'totalCoef' => $data['total_coef'],
            'rank' => $rank,
            'classSize' => $classInscriptions->count(),
            'ecole' => $ecole,
            'annee' => \App\Models\AnneeScolaire::find($currentYearId),
            'typeEvaluation' => $typeEvaluation,
            'generatedAt' => now(),
            'bulletin_record' => $bulletinRecord,
        ];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Lecon>  $lecons
     * @return array<string, mixed>
     */
    protected function compileStudentData(
        Inscription $ins,
        Classe $classe,
        $lecons,
        int $classSize,
        ?int $evaluationTypeId = null
    ): array {
        $query = Note::where('id_inscription', $ins->IdInscription)
            ->where('id_classe', $classe->IdClasse);

        if ($evaluationTypeId) {
            $query->where('id_type_evaluation', $evaluationTypeId);
        }

        $studentNotes = $query->get();

        $subjectAverages = [];
        $sumSubjectAverages = 0;
        $subjectsWithNotes = 0;

        foreach ($lecons as $lec) {
            $lecNotes = $studentNotes->where('id_lecon', $lec->id_lecon);

            if ($lecNotes->count() > 0) {
                $avg = $lecNotes->avg('note');
                $subjectAverages[$lec->id_lecon] = [
                    'name' => $lec->cours->libellecours,
                    'coef' => $lec->coef,
                    'average' => $avg,
                    'weighted' => $avg,
                ];
                $sumSubjectAverages += $avg;
                $subjectsWithNotes++;
            } else {
                $subjectAverages[$lec->id_lecon] = [
                    'name' => $lec->cours->libellecours,
                    'coef' => $lec->coef,
                    'average' => null,
                    'weighted' => 0,
                ];
            }
        }

        $generalAverage = $subjectsWithNotes > 0 ? ($sumSubjectAverages / $subjectsWithNotes) : null;
        $totalWeightedScore = $sumSubjectAverages;
        $totalCoefficients = $subjectsWithNotes;

        return [
            'inscription' => $ins,
            'student' => $ins->apprenant,
            'subjects' => $subjectAverages,
            'general_average' => $generalAverage,
            'total_weighted' => $totalWeightedScore,
            'total_coef' => $totalCoefficients,
            'class_size' => $classSize,
            'rank' => null,
        ];
    }
}

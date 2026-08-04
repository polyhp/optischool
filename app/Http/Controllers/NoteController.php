<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Lecon;
use App\Models\Note;
use App\Models\Setting;
use App\Models\TypeEvaluation;
use App\Services\BulletinCalculator;
use App\Services\BulletinPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public function __construct(
        protected BulletinCalculator $bulletinCalculator,
        protected BulletinPdfService $bulletinPdfService
    ) {}
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $classId = $user->employe->IdClasse;
            if ($classId) {
                $classes = Classe::where('IdClasse', $classId)->get();
            } else {
                $classes = collect();
            }
        } else {
            $classes = Classe::orderBy('LibelleClasse', 'asc')->get();
        }
        $typesEvaluation = TypeEvaluation::all();

        $selectedClassId = $request->input('classe_id');
        $selectedTypeEvaluationId = $request->input('type_evaluation_id');
        $bulletinData = [];
        $annualData = [];
        $selectedClasse = null;
        $selectedTypeEvaluation = null;

        if ($selectedClassId && $selectedTypeEvaluationId) {
            // Verify if teacher can access the selected class
            if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
                $classId = $user->employe->IdClasse;
                if ($classId != $selectedClassId) {
                    abort(403, 'Action non autorisée.');
                }
            }

            $selectedClasse = Classe::findOrFail($selectedClassId);
            $selectedTypeEvaluation = TypeEvaluation::findOrFail($selectedTypeEvaluationId);
            $bulletinData = $this->bulletinCalculator->compileClassBulletins((int) $selectedClassId, (int) $selectedTypeEvaluationId);

            $inscriptionIds = collect($bulletinData)->pluck('inscription.IdInscription')->toArray();
            $bulletins = \App\Models\Bulletin::whereIn('id_inscription', $inscriptionIds)
                ->where('id_evaluation', $selectedTypeEvaluationId)
                ->get()
                ->keyBy('id_inscription');

            foreach ($bulletinData as &$row) {
                $row['bulletin_model'] = $bulletins->get($row['inscription']->IdInscription);
            }
            unset($row);
        }

        if ($selectedClassId && $request->input('tab') === 'annual_results') {
            if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
                $classId = $user->employe->IdClasse;
                if ($classId != $selectedClassId) {
                    abort(403, 'Action non autorisée.');
                }
            }

            $selectedClasse = Classe::findOrFail($selectedClassId);
            $inscriptions = Inscription::with('apprenant')
                ->where('IdClasse', $selectedClassId)
                ->where('AnneeScolaire', \App\Services\SchoolYearService::sessionYearIdOrDefault())
                ->get();

            $inscriptionIds = $inscriptions->pluck('IdInscription')->toArray();
            $allBulletins = \App\Models\Bulletin::whereIn('id_inscription', $inscriptionIds)
                ->get()
                ->groupBy('id_inscription');

            foreach ($inscriptions as $ins) {
                $studentBulletins = $allBulletins->get($ins->IdInscription) ?? collect();
                $totalEvaluations = $studentBulletins->count();
                $passedEvaluations = $studentBulletins->filter(fn($b) => $b->moyenne_generale >= 10)->count();

                $annualData[] = [
                    'inscription' => $ins,
                    'total_compositions' => $totalEvaluations,
                    'passed_compositions' => $passedEvaluations,
                    'decision_annuelle' => $ins->decision_annuelle,
                    'commentaire_annuel' => $ins->commentaire_annuel,
                ];
            }
        }

        return view('notes.index', compact(
            'classes', 
            'typesEvaluation', 
            'selectedClassId', 
            'selectedTypeEvaluationId', 
            'bulletinData', 
            'annualData',
            'selectedClasse', 
            'selectedTypeEvaluation'
        ));
    }

    public function loadDetails(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,IdClasse',
        ]);

        $user = auth()->user();
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $classId = $user->employe->IdClasse;
            if ($classId != $request->classe_id) {
                return response()->json(['error' => 'Action non autorisée.'], 403);
            }
        }

        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $classe = Classe::findOrFail($request->classe_id);
        $niveauId = $classe->IdNiveau;

        // Fetch student enrollments for this class
        $inscriptions = Inscription::with('apprenant')
            ->where('IdClasse', $classe->IdClasse)
            ->where('AnneeScolaire', $currentYearId)
            ->get()
            ->map(function ($ins) {
                return [
                    'IdInscription' => $ins->IdInscription,
                    'Nom' => $ins->apprenant->NomApprenant,
                    'Prenom' => $ins->apprenant->PrenomApprenant,
                ];
            });

        // Fetch lessons for the class level
        $lecons = Lecon::with('cours')
            ->where('id_niveau', $niveauId)
            ->get()
            ->map(function ($lec) {
                return [
                    'id_lecon' => $lec->id_lecon,
                    'Libelle' => $lec->cours->libellecours . ' (Coef: ' . $lec->coef . ')',
                ];
            });

        return response()->json([
            'inscriptions' => $inscriptions,
            'lecons' => $lecons,
            'cycle_id' => $classe->niveau?->idcycle
        ]);
    }

    public function checkExisting(Request $request)
    {
        $request->validate([
            'classe_id' => 'required',
            'type_evaluation_id' => 'required',
            'lecon_id' => 'required',
        ]);

        $user = auth()->user();
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $classId = $user->employe->IdClasse;
            if ($classId != $request->classe_id) {
                return response()->json(['error' => 'Action non autorisée.'], 403);
            }
        }

        $notes = Note::where('id_classe', $request->classe_id)
            ->where('id_type_evaluation', $request->type_evaluation_id)
            ->where('id_lecon', $request->lecon_id)
            ->where('idtempdetail', 0) // default 0
            ->get()
            ->pluck('note', 'id_inscription');

        return response()->json([
            'notes' => $notes
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'classe' => 'required|exists:classes,IdClasse',
            'type_evaluation' => 'required|exists:type_evaluation,id_type_evaluation',
            'lecon' => 'required|exists:lecon,id_lecon',
            'note' => 'required|array',
        ]);

        $user = auth()->user();
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $classId = $user->employe->IdClasse;
            if ($classId != $request->classe) {
                abort(403, 'Action non autorisée.');
            }
        }

        $classeId = $request->classe;
        $typeEvaluation = $request->type_evaluation;
        $leconId = $request->lecon;
        $notes = $request->note;

        DB::transaction(function () use ($notes, $typeEvaluation, $leconId, $classeId) {
            foreach ($notes as $inscriptionId => $val) {
                if ($val !== null && $val !== '') {
                    Note::updateOrCreate(
                        [
                            'id_inscription' => $inscriptionId,
                            'id_lecon' => $leconId,
                            'id_type_evaluation' => $typeEvaluation,
                            'idtempdetail' => 0
                        ],
                        [
                            'id_classe' => $classeId,
                            'note' => floatval($val),
                            'date_note' => now()
                        ]
                    );
                }
            }
        });

        try {
            $this->consignBulletins($classeId, $typeEvaluation);
        } catch (\Exception $e) {
            // Log or ignore to avoid blocking note submission if bulletin consignation fails
            report($e);
        }

        return redirect()->route('notes.index')->with('success', 'Les notes ont été enregistrées. Les moyennes et bulletins ont été recalculés automatiquement.');
    }

    public function bulletins(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $classId = $user->employe->IdClasse;
            if ($classId) {
                $classes = Classe::where('IdClasse', $classId)->get();
            } else {
                $classes = collect();
            }
        } else {
            $classes = Classe::orderBy('LibelleClasse', 'asc')->get();
        }

        $typesEvaluation = TypeEvaluation::all();
        $selectedClassId = $request->input('classe_id');
        $selectedTypeEvaluationId = $request->input('type_evaluation_id');
        $bulletinData = [];
        $selectedClasse = null;
        $selectedTypeEvaluation = null;
        $ecole = auth()->user()?->ecole;

        if ($selectedClassId && $selectedTypeEvaluationId) {
            $selectedClasse = Classe::findOrFail($selectedClassId);
            $selectedTypeEvaluation = TypeEvaluation::findOrFail($selectedTypeEvaluationId);
            $bulletinData = $this->bulletinCalculator->compileClassBulletins((int) $selectedClassId, (int) $selectedTypeEvaluationId);

            $inscriptionIds = collect($bulletinData)->pluck('inscription.IdInscription')->toArray();
            $bulletins = \App\Models\Bulletin::whereIn('id_inscription', $inscriptionIds)
                ->where('id_evaluation', $selectedTypeEvaluationId)
                ->get()
                ->keyBy('id_inscription');

            foreach ($bulletinData as &$row) {
                $row['bulletin_model'] = $bulletins->get($row['inscription']->IdInscription);
            }
            unset($row);
        }

        return view('notes.bulletins', compact('classes', 'typesEvaluation', 'selectedClassId', 'selectedTypeEvaluationId', 'bulletinData', 'selectedClasse', 'selectedTypeEvaluation', 'ecole'));
    }

    public function saveDecisions(Request $request)
    {
        $request->validate([
            'type_evaluation_id' => 'required|exists:type_evaluation,id_type_evaluation',
            'decisions' => 'required|array',
            'decisions.*.id_inscription' => 'required|exists:inscription,IdInscription',
            'decisions.*.appreciation_enseignant' => 'nullable|string',
            'decisions.*.avis_enseignant' => 'nullable|string',
            'decisions.*.decision_enseignant' => 'nullable|string',
        ]);

        $evaluationTypeId = $request->input('type_evaluation_id');
        $decisions = $request->input('decisions');
        $ecoleId = auth()->user()->ecole_id;

        // Check if teacher and restrict class
        $user = auth()->user();
        $allowedClassId = null;
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $allowedClassId = $user->employe->IdClasse;
        }

        foreach ($decisions as $dec) {
            // Verify ecole_id
            $inscription = \App\Models\Inscription::where('ecole_id', $ecoleId)->findOrFail($dec['id_inscription']);
            if ($allowedClassId && $inscription->IdClasse != $allowedClassId) {
                abort(403, "Vous n'avez pas l'autorisation d'enregistrer des avis pour cette classe.");
            }

            \App\Models\Bulletin::updateOrCreate(
                [
                    'id_inscription' => $dec['id_inscription'],
                    'id_evaluation' => $evaluationTypeId,
                ],
                [
                    'appreciation_enseignant' => $dec['appreciation_enseignant'] ?? null,
                    'avis_enseignant' => $dec['avis_enseignant'] ?? null,
                    'decision_enseignant' => $dec['decision_enseignant'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Les avis, appréciations et décisions ont été enregistrés avec succès.');
    }

    public function saveAnnualDecisions(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,IdClasse',
            'decisions' => 'required|array',
            'decisions.*.id_inscription' => 'required|exists:inscription,IdInscription',
            'decisions.*.decision_annuelle' => 'nullable|string|in:Admis,Redouble,Exclu',
            'decisions.*.commentaire_annuel' => 'nullable|string',
        ]);

        $ecoleId = auth()->user()->ecole_id;
        $user = auth()->user();
        $allowedClassId = null;
        if ($user->role === 'employe' && $user->employe && strtolower($user->employe->typeEmploye->libelletypesemploye ?? '') === 'enseignant') {
            $allowedClassId = $user->employe->IdClasse;
        }

        foreach ($request->input('decisions') as $dec) {
            $inscription = \App\Models\Inscription::where('ecole_id', $ecoleId)->findOrFail($dec['id_inscription']);
            if ($allowedClassId && $inscription->IdClasse != $allowedClassId) {
                abort(403, "Vous n'avez pas l'autorisation d'enregistrer des résultats pour cette classe.");
            }

            $inscription->update([
                'decision_annuelle' => $dec['decision_annuelle'] ?: null,
                'commentaire_annuel' => $dec['commentaire_annuel'] ?? null,
            ]);
        }

        return redirect()->back()->with('success', 'Les résultats de fin d\'année ont été enregistrés avec succès.');
    }

    public function signBulletin(Request $request, $id)
    {
        $bulletin = \App\Models\Bulletin::findOrFail($id);
        
        $user = auth()->user();
        if ($user->role !== 'parent') {
            abort(403, 'Action réservée aux parents.');
        }

        $parentId = $user->parent_id;
        $parent = \App\Models\ParentModel::find($parentId);
        if (!$parent) {
            abort(403, 'Profil parent introuvable.');
        }

        $inscription = \App\Models\Inscription::find($bulletin->id_inscription);
        if (!$inscription) {
            abort(404, 'Inscription introuvable.');
        }

        // Check if child belongs to parent
        $isChild = $parent->apprenants()->where('apprenants.IdApprenant', $inscription->IdApprenant)->exists();
        if (!$isChild) {
            abort(403, "Cet apprenant n'est pas lié à votre compte parent.");
        }
        
        $bulletin->update([
            'parent_signed' => 1,
            'parent_signed_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Bulletin marqué comme lu et approuvé avec succès.');
    }

    public function consignBulletins($classeId, $typeEvaluationId)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $classe = Classe::findOrFail($classeId);
        
        $inscriptions = Inscription::where('IdClasse', $classeId)
            ->where('AnneeScolaire', $currentYearId)
            ->get();

        $lecons = Lecon::where('id_niveau', $classe->IdNiveau)->get();

        $studentData = [];
        foreach ($inscriptions as $ins) {
            $studentNotes = Note::where('id_inscription', $ins->IdInscription)
                ->where('id_classe', $classeId)
                ->where('id_type_evaluation', $typeEvaluationId)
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

            $generalAverage = $subjectsWithNotes > 0 ? ($sumAverages / $subjectsWithNotes) : null;
            $totalCoef = $subjectsWithNotes;
            $totalWeighted = $sumAverages;
            $studentData[$ins->IdInscription] = [
                'total_coef' => $totalCoef,
                'total_weighted' => $totalWeighted,
                'general_average' => $generalAverage,
            ];
        }

        $averages = [];
        foreach ($studentData as $insId => $d) {
            $averages[$insId] = $d['general_average'];
        }

        uasort($averages, function ($a, $b) {
            if ($a === null) return 1;
            if ($b === null) return -1;
            return $b <=> $a;
        });

        $rank = 1;
        foreach ($averages as $insId => $avg) {
            $rankVal = ($avg !== null) ? $rank++ : null;
            
            \App\Models\Bulletin::updateOrCreate(
                [
                    'id_inscription' => $insId,
                    'id_evaluation' => $typeEvaluationId,
                ],
                [
                    'moyenne_generale' => $avg,
                    'total_coef' => $studentData[$insId]['total_coef'],
                    'total_weighted' => $studentData[$insId]['total_weighted'],
                    'rang' => $rankVal,
                    'ecole_id' => $classe->ecole_id ?? 1,
                ]
            );
        }
    }

    public function downloadPDF(Request $request, $idInscription)
    {
        $typeEvaluationId = $request->input('type_evaluation_id');
        if (!$typeEvaluationId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un type d\'évaluation avant de télécharger ou imprimer le bulletin.');
        }

        if (!$this->bulletinPdfService->canUserDownload(auth()->user(), (int) $idInscription)) {
            return redirect()->back()->with('error', 'Le bulletin est disponible uniquement lorsque la scolarité est entièrement soldée.');
        }

        $data = $this->bulletinPdfService->prepareViewData((int) $idInscription, (int) $typeEvaluationId);
        $pdf = $this->bulletinPdfService->makePdf((int) $idInscription, (int) $typeEvaluationId);
        $filename = $this->bulletinPdfService->downloadFilename($data);

        if ($request->boolean('inline')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    public function previewBulletin(Request $request, $idInscription)
    {
        $typeEvaluationId = $request->input('type_evaluation_id');
        if (!$typeEvaluationId) {
            abort(400, 'Veuillez sélectionner un type d\'évaluation.');
        }

        if (!$this->bulletinPdfService->canUserDownload(auth()->user(), (int) $idInscription)) {
            abort(403, 'Le bulletin est disponible uniquement lorsque la scolarité est entièrement soldée.');
        }

        return view('notes.bulletin_print', $this->bulletinPdfService->prepareViewData((int) $idInscription, (int) $typeEvaluationId));
    }

    public function downloadAllPDFs(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,IdClasse',
            'type_evaluation_id' => 'required|exists:type_evaluation,id_type_evaluation',
        ]);

        try {
            $result = $this->bulletinPdfService->createClassZip((int) $request->classe_id, (int) $request->type_evaluation_id);
        } catch (\RuntimeException $e) {
            return redirect()->route('notes.bulletins', ['classe_id' => $request->classe_id, 'type_evaluation_id' => $request->type_evaluation_id])
                ->with('error', $e->getMessage());
        }

        $response = response()->download($result['path'], $result['filename'])->deleteFileAfterSend(true);

        if (count($result['skipped']) > 0) {
            session()->flash('info', count($result['skipped']) . ' bulletin(s) non inclus(s) (notes manquantes).');
        }

        return $response;
    }

    public function getBulletinHtml(Request $request, $idInscription)
    {
        if (!$this->bulletinPdfService->canUserDownload(auth()->user(), (int) $idInscription)) {
            return response()->json(['error' => 'Non autorisé.'], 403);
        }

        $typeEvaluationId = $request->input('type_evaluation_id');
        $data = $this->bulletinPdfService->prepareViewData((int) $idInscription, $typeEvaluationId ? (int)$typeEvaluationId : null);

        $html = view('notes.partials.bulletin_body', $data)->render();

        return response()->json([
            'html' => $html,
            'download_url' => route('notes.bulletin.download', $idInscription) . '?type_evaluation_id=' . $typeEvaluationId,
            'print_url' => route('notes.bulletin.preview', $idInscription) . '?print=1&type_evaluation_id=' . $typeEvaluationId,
            'email_url' => route('notes.bulletin.email', $idInscription) . '?type_evaluation_id=' . $typeEvaluationId,
        ]);
    }

    public function verifyBulletin(Request $request, int $inscription)
    {
        if (!$request->hasValidSignature()) {
            return view('notes.bulletin_verify', [
                'valid' => false,
                'message' => 'Ce lien de vérification est invalide ou a expiré.',
            ]);
        }

        try {
            $data = $this->bulletinCalculator->compileSingleBulletin($inscription);

            return view('notes.bulletin_verify', [
                'valid' => true,
                'message' => 'Ce bulletin a été généré officiellement par OptiSchool.',
                'student' => $data['student'],
                'classe' => $data['classe'],
                'ecole' => $data['ecole'],
                'generalAverage' => $data['generalAverage'],
            ]);
        } catch (\Exception $e) {
            return view('notes.bulletin_verify', [
                'valid' => false,
                'message' => 'Impossible de retrouver les informations de ce bulletin.',
            ]);
        }
    }

    public function sendEmail(Request $request, $idInscription)
    {
        $typeEvaluationId = $request->input('type_evaluation_id');
        if (!$typeEvaluationId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un type d\'évaluation.');
        }

        if (!$this->bulletinPdfService->canSendToParent((int) $idInscription)) {
            return redirect()->back()->with('error', 'Envoi impossible : la scolarité de l\'élève n\'est pas soldée (bulletin réservé aux parents à jour).');
        }

        $data = $this->bulletinPdfService->prepareViewData((int) $idInscription, (int) $typeEvaluationId);
        $student = $data['student'];
        
        $parent = $student->parent()->first();
        $parentEmail = $parent ? $parent->EmailParent : null;

        if (!$parentEmail && $parent) {
            $user = \App\Models\User::where('parent_id', $parent->IdParent)->first();
            $parentEmail = $user ? $user->email : null;
        }

        if (!$parentEmail) {
            return redirect()->back()->with('error', 'Impossible d\'envoyer le bulletin : aucune adresse e-mail trouvée pour le parent.');
        }

        $pdfContent = $this->bulletinPdfService->makePdf((int) $idInscription, (int) $typeEvaluationId)->output();
        
        $pdfName = 'bulletin_' . strtolower(str_replace(' ', '_', $student->NomApprenant . '_' . $student->PrenomApprenant)) . '_' . Str::slug($data['typeEvaluation']->libelle_type_evaluation) . '.pdf';
        
        $ecoleName = $data['ecole']->name ?? 'CSP ANAGO TALONON';

        try {
            \Illuminate\Support\Facades\Mail::to($parentEmail)->send(
                new \App\Mail\BulletinMail($student, $ecoleName, $pdfContent, $pdfName)
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'envoi de l\'e-mail : ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Le bulletin a été envoyé par e-mail au parent avec succès (' . $parentEmail . ').');
    }
}

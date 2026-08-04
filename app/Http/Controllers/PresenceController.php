<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Presence;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $user = Auth::user();
        
        // Check if user is Enseignant with an assigned class
        $isTeacher = $user->employe && $user->employe->typeEmploye && strtolower($user->employe->typeEmploye->libelletypesemploye) === 'enseignant';
        $assignedClasseId = $isTeacher ? $user->employe->IdClasse : null;

        if ($assignedClasseId) {
            $classes = Classe::where('IdClasse', $assignedClasseId)->get();
            $selectedClasseId = $assignedClasseId;
        } else {
            $classes = Classe::orderBy('LibelleClasse')->get();
            
            // Select first class by default if none specified
            $selectedClasseId = $request->input('classe_id');
            
            // If a student is being searched, we determine their class!
            if ($request->filled('std')) {
                $searchedInscription = Inscription::find($request->std);
                if ($searchedInscription) {
                    $selectedClasseId = $searchedInscription->IdClasse;
                }
            }

            if (!$selectedClasseId && $classes->count() > 0) {
                $selectedClasseId = $classes->first()->IdClasse;
            }
        }

        // Load default students list for search dropdown (scoped to selected class)
        $allInscriptions = Inscription::with('apprenant')
            ->where('AnneeScolaire', $currentYearId)
            ->where('IdClasse', $selectedClasseId)
            ->get();

        // Calculate stats for this specific class
        $todayStr = date('Y-m-d');
        $todayCounts = $this->getTodayCounts($selectedClasseId, $todayStr, $currentYearId);
        $yearCounts = $this->getYearCounts($selectedClasseId, $currentYearId);

        // Student individual search stats query
        $studentStats = null;
        $searchParams = [];

        if ($request->filled('std')) {
            $studentId = $request->std;
            $dateDebut = $request->input('date_debut') ?: '1900-01-01';
            $dateFin = $request->input('date_fin') ?: date('Y-m-d');

            $studentStats = DB::table('presences as p')
                ->join('inscription as i', 'p.id_inscription', '=', 'i.IdInscription')
                ->join('apprenants as a', 'i.IdApprenant', '=', 'a.IdApprenant')
                ->where('p.ecole_id', Auth::user()->ecole_id)
                ->where('p.id_inscription', $studentId)
                ->whereBetween('p.date', [$dateDebut, $dateFin])
                ->select(
                    'a.NomApprenant',
                    'a.PrenomApprenant',
                    DB::raw('SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) as Presents_Matin'),
                    DB::raw('SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) as Absents_Matin'),
                    DB::raw('SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) as Presents_Soir'),
                    DB::raw('SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) as Absents_Soir')
                )
                ->groupBy('a.NomApprenant', 'a.PrenomApprenant')
                ->first();

            $searchParams = [
                'std' => $studentId,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin
            ];
        }

        return view('presences.index', compact(
            'classes', 'allInscriptions', 'todayCounts', 'yearCounts', 'studentStats', 'searchParams', 'selectedClasseId'
        ));
    }

    public function loadStudents(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'classe_id' => 'required|exists:classes,IdClasse'
        ]);

        $user = Auth::user();
        $isTeacher = $user->employe && $user->employe->typeEmploye && strtolower($user->employe->typeEmploye->libelletypesemploye) === 'enseignant';
        if ($isTeacher && $user->employe->IdClasse && $request->classe_id != $user->employe->IdClasse) {
            return response()->json(['error' => 'Accès refusé. Vous ne pouvez faire la présence que pour la classe qui vous est attribuée.'], 403);
        }

        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $inscriptions = Inscription::with('apprenant')
            ->where('IdClasse', $request->classe_id)
            ->where('AnneeScolaire', $currentYearId)
            ->get();

        $presences = Presence::whereDate('date', $request->date)
            ->get()
            ->keyBy('id_inscription');

        $students = $inscriptions->map(function ($ins) use ($presences) {
            $p = $presences->get($ins->IdInscription);
            return [
                'IdInscription' => $ins->IdInscription,
                'Nom' => $ins->apprenant->NomApprenant,
                'Prenom' => $ins->apprenant->PrenomApprenant,
                'Sexe' => $ins->apprenant->SexeApprenant,
                'matin' => $p ? $p->matin : 1, // default present
                'soir' => $p ? $p->soir : 1, // default present
                'motif_matin' => $p ? $p->motif_matin : '',
                'motif_soir' => $p ? $p->motif_soir : ''
            ];
        });

        // Fetch stats scoped to this specific class
        $todayCounts = $this->getTodayCounts($request->classe_id, $request->date, $currentYearId);
        $yearCounts = $this->getYearCounts($request->classe_id, $currentYearId);

        return response()->json([
            'students' => $students,
            'todayCounts' => $todayCounts,
            'yearCounts' => $yearCounts
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'classe_id' => 'required|exists:classes,IdClasse',
            'apprenants' => 'required|array'
        ]);

        $user = Auth::user();
        $isTeacher = $user->employe && $user->employe->typeEmploye && strtolower($user->employe->typeEmploye->libelletypesemploye) === 'enseignant';
        if ($isTeacher && $user->employe->IdClasse && $request->classe_id != $user->employe->IdClasse) {
            return response()->json(['error' => 'Accès refusé. Vous ne pouvez enregistrer la présence que pour la classe qui vous est attribuée.'], 403);
        }

        DB::transaction(function () use ($request) {
            foreach ($request->apprenants as $insId => $data) {
                Presence::updateOrCreate(
                    [
                        'id_inscription' => $insId,
                        'date' => $request->date
                    ],
                    [
                        'matin' => filter_var($data['presence_matin'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0,
                        'soir' => filter_var($data['presence_soir'], FILTER_VALIDATE_BOOLEAN) ? 1 : 0,
                        'motif_matin' => $data['motif_matin'] ?? '',
                        'motif_soir' => $data['motif_soir'] ?? ''
                    ]
                );
            }
        });

        return response()->json(['success' => true]);
    }

    private function getTodayCounts($classeId, $date, $currentYearId)
    {
        return $this->getPeriodCounts($classeId, $currentYearId, $date);
    }

    private function getYearCounts($classeId, $currentYearId)
    {
        return $this->getPeriodCounts($classeId, $currentYearId);
    }

    private function emptySessionCounts(): array
    {
        return [
            'M' => ['presents' => 0, 'absents' => 0, 'abandons' => 0],
            'F' => ['presents' => 0, 'absents' => 0, 'abandons' => 0],
        ];
    }

    private function getPeriodCounts($classeId, $currentYearId, ?string $date = null): array
    {
        $query = DB::table('presences as p')
            ->join('inscription as i', 'p.id_inscription', '=', 'i.IdInscription')
            ->join('apprenants as a', 'i.IdApprenant', '=', 'a.IdApprenant')
            ->where('p.ecole_id', Auth::user()->ecole_id)
            ->where('i.AnneeScolaire', $currentYearId)
            ->where('i.IdClasse', $classeId);

        if ($date) {
            $query->whereDate('p.date', $date);
        }

        $stats = $query->select(
            'a.SexeApprenant',
            DB::raw('COUNT(DISTINCT CASE WHEN i.Etat = "abandon" THEN i.IdInscription END) as abd'),
            DB::raw('SUM(CASE WHEN p.matin = 1 THEN 1 ELSE 0 END) as matin_presents'),
            DB::raw('SUM(CASE WHEN p.matin = 0 THEN 1 ELSE 0 END) as matin_absents'),
            DB::raw('SUM(CASE WHEN p.soir = 1 THEN 1 ELSE 0 END) as soir_presents'),
            DB::raw('SUM(CASE WHEN p.soir = 0 THEN 1 ELSE 0 END) as soir_absents')
        )->groupBy('a.SexeApprenant')->get();

        $result = [
            'matin' => $this->emptySessionCounts(),
            'soir' => $this->emptySessionCounts(),
        ];

        foreach ($stats as $stat) {
            $sexe = $stat->SexeApprenant === 'F' ? 'F' : 'M';
            $result['matin'][$sexe]['presents'] += (int) $stat->matin_presents;
            $result['matin'][$sexe]['absents'] += (int) $stat->matin_absents;
            $result['soir'][$sexe]['presents'] += (int) $stat->soir_presents;
            $result['soir'][$sexe]['absents'] += (int) $stat->soir_absents;
            $result['matin'][$sexe]['abandons'] += (int) $stat->abd;
            $result['soir'][$sexe]['abandons'] += (int) $stat->abd;
        }

        return $result;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Cycle;
use App\Models\Ecole;
use App\Models\MontantFrais;
use App\Models\Niveau;
use App\Models\Setting;
use App\Models\SystemLog;
use App\Models\Tranche;
use App\Models\TypePaiement;
use App\Services\SchoolYearService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OnboardingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $ecole = $user->ecole()->firstOrFail();

        if ($ecole->hasCompletedOnboarding()) {
            return redirect()->route('dashboard');
        }

        $step = $ecole->currentOnboardingStep();
        $ecoleId = $ecole->id;

        $data = [
            'ecole' => $ecole,
            'step' => $step,
            'steps' => $this->stepMeta(),
            'annee' => AnneeScolaire::where('ecole_id', $ecoleId)->first(),
            'cycles' => Cycle::where('ecole_id', $ecoleId)->get(),
            'niveaux' => Niveau::with('cycle')->where('ecole_id', $ecoleId)->get(),
            'classes' => Classe::with('niveau')->where('ecole_id', $ecoleId)->orderBy('LibelleClasse')->get(),
        ];

        if ($step === 'payments') {
            $this->ensureDefaultPaymentTypes($ecoleId);
            $currentYearId = SchoolYearService::activeYearIdFromDb();
            $data['typesPaiement'] = TypePaiement::where('ecole_id', $ecoleId)->get();
            $data['currentYearId'] = $currentYearId;
            $data['fraisGrouped'] = $this->loadFraisGrouped($ecoleId, $currentYearId);
            $data['tranches'] = Tranche::where('ecole_id', $ecoleId)
                ->where('IdAnneeScolaire', $currentYearId)
                ->orderBy('DateLimitePaiement')
                ->get()
                ->groupBy('IdNiveau');
        }

        return view('onboarding.index', $data);
    }

    public function advanceFromYear()
    {
        $ecole = $this->ecoleInOnboarding('year');

        if (!AnneeScolaire::where('ecole_id', $ecole->id)->exists()) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Créez d\'abord une année scolaire.');
        }

        $ecole->advanceOnboardingStep('cycles');

        return redirect()->route('onboarding.index')->with('success', 'Étape année scolaire terminée.');
    }

    public function storeYear(Request $request)
    {
        $ecole = $this->ecoleInOnboarding();

        $request->validate([
            'libelle' => 'required|string|max:50',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        DB::transaction(function () use ($request, $ecole) {
            $annee = AnneeScolaire::updateOrCreate(
                ['ecole_id' => $ecole->id],
                [
                    'libelle' => $request->libelle,
                    'DateDebut' => $request->date_debut,
                    'DateFin' => $request->date_fin,
                ]
            );

            Setting::updateOrCreate(
                ['ecole_id' => $ecole->id],
                [
                    'currentY' => $annee->libelle,
                ]
            );

            session(['active_annee_id' => $annee->IdAnneeScolaire]);

            $ecole->advanceOnboardingStep('cycles');
        });

        $this->logAction('Configuration initiale : année scolaire enregistrée/modifiée.');

        return redirect()->route('onboarding.index')->with('success', 'Année scolaire enregistrée. Passez à la création des cycles.');
    }

    public function storeCycle(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('cycles');

        $request->validate([
            'cycle' => 'required|string|max:50',
        ]);

        Cycle::create([
            'ecole_id' => $ecole->id,
            'cycle' => strtoupper($request->cycle),
        ]);

        return redirect()->route('onboarding.index')->with('success', 'Cycle ajouté avec succès.');
    }

    public function advanceFromCycles()
    {
        $ecole = $this->ecoleInOnboarding('cycles');

        if (Cycle::where('ecole_id', $ecole->id)->count() < 1) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Ajoutez au moins un cycle scolaire avant de continuer.');
        }

        $ecole->advanceOnboardingStep('niveaux');

        return redirect()->route('onboarding.index')->with('success', 'Étape cycles terminée.');
    }

    public function storeNiveau(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('niveaux');

        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:50',
            'idcycle' => 'required|exists:cycle,idcycle',
        ]);

        Niveau::create([
            'ecole_id' => $ecole->id,
            'Code' => strtoupper($request->code),
            'Libelle' => $request->libelle,
            'idcycle' => $request->idcycle,
            'actif' => 1,
        ]);

        return redirect()->route('onboarding.index')->with('success', 'Niveau ajouté avec succès.');
    }

    public function advanceFromNiveaux()
    {
        $ecole = $this->ecoleInOnboarding('niveaux');

        if (Niveau::where('ecole_id', $ecole->id)->count() < 1) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Ajoutez au moins un niveau avant de continuer.');
        }

        $ecole->advanceOnboardingStep('classes');

        return redirect()->route('onboarding.index')->with('success', 'Étape niveaux terminée.');
    }

    public function storeClasse(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('classes');

        $request->validate([
            'libelle' => 'required|string|max:50',
            'niveau_id' => 'required|exists:niveaux,IdNiveau',
        ]);

        Classe::create([
            'ecole_id' => $ecole->id,
            'LibelleClasse' => strtoupper($request->libelle),
            'IdNiveau' => $request->niveau_id,
        ]);

        return redirect()->route('onboarding.index')->with('success', 'Classe ajoutée avec succès.');
    }

    public function advanceFromClasses()
    {
        $ecole = $this->ecoleInOnboarding('classes');

        if (Classe::where('ecole_id', $ecole->id)->count() < 1) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Ajoutez au moins une classe avant de continuer.');
        }

        $ecole->advanceOnboardingStep('payments');

        return redirect()->route('onboarding.index')->with('success', 'Étape classes terminée.');
    }

    public function storeTypePaiement(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('payments');

        $request->validate([
            'libelle' => 'required|string|max:50|unique:typepaiement,LibelleTypePaiement,NULL,id,ecole_id,' . $ecole->id,
        ]);

        TypePaiement::create([
            'ecole_id' => $ecole->id,
            'LibelleTypePaiement' => strtoupper($request->libelle),
            'Montant' => 0,
            'IdNiveau' => 0,
            'IsPrincipal' => 0,
        ]);

        return redirect()->route('onboarding.index')->with('success', 'Type de paiement ajouté.');
    }

    public function storeMontants(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('payments');

        $request->validate([
            'frais' => 'required|array',
        ]);

        $currentYearId = SchoolYearService::activeYearIdFromDb();

        if (!$currentYearId) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Aucune année scolaire active trouvée.');
        }

        DB::transaction(function () use ($request, $currentYearId, $ecole) {
            foreach ($request->frais as $niveauId => $types) {
                foreach ($types as $typePaiementId => $amount) {
                    MontantFrais::updateOrCreate(
                        [
                            'ecole_id' => $ecole->id,
                            'IdAnneeScolaire' => $currentYearId,
                            'IdNiveau' => $niveauId,
                            'IdTypePaiement' => $typePaiementId,
                        ],
                        [
                            'Montant' => floatval($amount ?? 0),
                        ]
                    );
                }
            }
        });

        return redirect()->route('onboarding.index')->with('success', 'Montants enregistrés.');
    }

    public function storeTranche(Request $request)
    {
        $ecole = $this->ecoleInOnboarding('payments');

        $request->validate([
            'niveau_id' => 'required|exists:niveaux,IdNiveau',
            'montant' => 'required|numeric|min:1',
            'date_limite' => 'required|date',
        ]);

        $currentYearId = SchoolYearService::activeYearIdFromDb();

        $scolariteType = TypePaiement::where('ecole_id', $ecole->id)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();

        if (!$scolariteType) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Le type SCOLARITE est introuvable.');
        }

        $scolariteConfig = MontantFrais::where('ecole_id', $ecole->id)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $request->niveau_id)
            ->where('IdTypePaiement', $scolariteType->IdTypePaiement)
            ->first();

        if (!$scolariteConfig || $scolariteConfig->Montant <= 0) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Configurez d\'abord le montant de scolarité pour ce niveau.');
        }

        $existingTranches = Tranche::where('ecole_id', $ecole->id)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $request->niveau_id)
            ->get();

        $existingCount = $existingTranches->count();
        $existingSum = $existingTranches->sum('MontantTranche');
        $newMontant = floatval($request->montant);
        $scolariteTotal = $scolariteConfig->Montant;

        if ($existingCount >= 3) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Maximum 3 tranches par niveau.');
        }

        if ($existingCount < 2) {
            if ($existingSum + $newMontant > $scolariteTotal) {
                $remaining = $scolariteTotal - $existingSum;
                return redirect()->route('onboarding.index')
                    ->with('error', 'Le montant ne peut pas dépasser le reliquat (' . number_format($remaining, 0, ',', '.') . ' FCFA).');
            }
        } else {
            $remaining = $scolariteTotal - $existingSum;
            if (abs($newMontant - $remaining) > 0.01) {
                return redirect()->route('onboarding.index')
                    ->with('error', 'La 3ème tranche doit être exactement ' . number_format($remaining, 0, ',', '.') . ' FCFA.');
            }
        }

        Tranche::create([
            'ecole_id' => $ecole->id,
            'IdNiveau' => $request->niveau_id,
            'IdAnneeScolaire' => $currentYearId,
            'DateLimitePaiement' => $request->date_limite,
            'MontantTranche' => $request->montant,
            'Etat' => '',
        ]);

        return redirect()->route('onboarding.index')->with('success', 'Tranche ajoutée.');
    }

    public function complete()
    {
        $ecole = $this->ecoleInOnboarding('payments');
        $ecoleId = $ecole->id;
        $currentYearId = SchoolYearService::activeYearIdFromDb();

        $scolariteType = TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        $inscriptionType = TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'INSCRIPTION')
            ->first();

        if (!$scolariteType || !$inscriptionType) {
            return redirect()->route('onboarding.index')
                ->with('error', 'Les types SCOLARITE et INSCRIPTION sont requis.');
        }

        $niveaux = Niveau::where('ecole_id', $ecoleId)->get();

        foreach ($niveaux as $niveau) {
            foreach ([$scolariteType, $inscriptionType] as $type) {
                $montant = MontantFrais::where('ecole_id', $ecoleId)
                    ->where('IdAnneeScolaire', $currentYearId)
                    ->where('IdNiveau', $niveau->IdNiveau)
                    ->where('IdTypePaiement', $type->IdTypePaiement)
                    ->value('Montant');

                if ($montant === null || floatval($montant) <= 0) {
                    return redirect()->route('onboarding.index')
                        ->with('error', "Définissez les montants de {$type->LibelleTypePaiement} pour le niveau {$niveau->Libelle}.");
                }
            }
        }

        $ecole->advanceOnboardingStep('completed');
        SchoolYearService::syncSessionToActiveYear();

        $this->logAction('Configuration initiale de l\'établissement terminée.');

        return redirect()->route('dashboard')
            ->with('success', 'Félicitations ! Votre établissement est configuré. Bienvenue sur OptiSchool.');
    }

    public function previousStep()
    {
        $ecole = $this->ecoleInOnboarding();
        $currentStep = $ecole->currentOnboardingStep();

        $stepOrder = ['year', 'cycles', 'niveaux', 'classes', 'payments'];
        $currentIndex = array_search($currentStep, $stepOrder);

        if ($currentIndex > 0) {
            $prevStep = $stepOrder[$currentIndex - 1];
            $ecole->update(['onboarding_step' => $prevStep]);
            return redirect()->route('onboarding.index')->with('success', 'Retour à l\'étape précédente.');
        }

        return redirect()->route('onboarding.index');
    }

    public function destroyCycle($id)
    {
        $ecole = $this->ecoleInOnboarding('cycles');
        $cycle = Cycle::where('ecole_id', $ecole->id)->findOrFail($id);

        if (Niveau::where('idcycle', $cycle->idcycle)->exists()) {
            return redirect()->route('onboarding.index')->with('error', 'Impossible de supprimer ce cycle car des niveaux y sont associés.');
        }

        $cycle->delete();
        return redirect()->route('onboarding.index')->with('success', 'Cycle supprimé.');
    }

    public function destroyNiveau($id)
    {
        $ecole = $this->ecoleInOnboarding('niveaux');
        $niveau = Niveau::where('ecole_id', $ecole->id)->findOrFail($id);

        if (Classe::where('IdNiveau', $niveau->IdNiveau)->exists()) {
            return redirect()->route('onboarding.index')->with('error', 'Impossible de supprimer ce niveau car des classes y sont associées.');
        }

        $niveau->delete();
        return redirect()->route('onboarding.index')->with('success', 'Niveau supprimé.');
    }

    public function destroyClasse($id)
    {
        $ecole = $this->ecoleInOnboarding('classes');
        $classe = Classe::where('ecole_id', $ecole->id)->findOrFail($id);

        $classe->delete();
        return redirect()->route('onboarding.index')->with('success', 'Classe supprimée.');
    }

    protected function ecoleInOnboarding(?string $expectedStep = null): Ecole
    {
        $ecole = Auth::user()->ecole()->firstOrFail();

        if ($ecole->hasCompletedOnboarding()) {
            throw new HttpResponseException(redirect()->route('dashboard'));
        }

        if ($expectedStep !== null && $ecole->currentOnboardingStep() !== $expectedStep) {
            throw new HttpResponseException(
                redirect()->route('onboarding.index')
                    ->with('error', 'Veuillez compléter les étapes dans l\'ordre.')
            );
        }

        return $ecole;
    }

    protected function ensureDefaultPaymentTypes(int $ecoleId): void
    {
        foreach (['SCOLARITE', 'INSCRIPTION'] as $type) {
            TypePaiement::updateOrCreate(
                [
                    'ecole_id' => $ecoleId,
                    'LibelleTypePaiement' => $type,
                ],
                [
                    'Montant' => 0,
                    'IdNiveau' => 0,
                    'IsPrincipal' => 1,
                ]
            );
        }
    }

    protected function loadFraisGrouped(int $ecoleId, ?int $currentYearId): array
    {
        if (!$currentYearId) {
            return [];
        }

        $fraisGrouped = [];
        $fraisData = MontantFrais::where('IdAnneeScolaire', $currentYearId)
            ->where('ecole_id', $ecoleId)
            ->get();

        foreach ($fraisData as $fd) {
            $fraisGrouped[$fd->IdNiveau][$fd->IdTypePaiement] = $fd->Montant;
        }

        return $fraisGrouped;
    }

    protected function stepMeta(): array
    {
        return [
            'year' => ['label' => 'Année scolaire', 'icon' => 'fa-calendar-days', 'number' => 1],
            'cycles' => ['label' => 'Cycles', 'icon' => 'fa-arrows-spin', 'number' => 2],
            'niveaux' => ['label' => 'Niveaux', 'icon' => 'fa-layer-group', 'number' => 3],
            'classes' => ['label' => 'Classes', 'icon' => 'fa-school', 'number' => 4],
            'payments' => ['label' => 'Frais & Paiements', 'icon' => 'fa-hand-holding-dollar', 'number' => 5],
        ];
    }

    protected function logAction(string $action): void
    {
        SystemLog::create([
            'ecole_id' => Auth::user()->ecole_id,
            'user_id' => Auth::id(),
            'action' => $action,
            'ip_address' => request()->ip(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Cycle;
use App\Models\Niveau;
use App\Models\MontantFrais;
use App\Models\Setting;
use App\Models\Tranche;
use App\Models\TypeEvaluation;
use App\Models\TypePaiement;
use Illuminate\Http\Request;
use App\Services\SchoolYearService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Http;
use App\Services\OptiComService;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $activeYearLibelle = SchoolYearService::activeYearLibelleFromDb();
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();

        $currentEcoleId = Auth::user()->ecole_id ?? null;
        $annees = $currentEcoleId ? AnneeScolaire::where('ecole_id', $currentEcoleId)->orderBy('DateDebut', 'desc')->get() : collect();
        $cycles = $currentEcoleId ? Cycle::all() : collect();
        // By default don't load niveaux globally — load per-school below
        $niveaux = collect();
        $classes = collect();
        $typesEvaluation = $currentEcoleId ? TypeEvaluation::all() : collect();

        // Ensure the current school has default fee types created
        $ecoleId = $currentEcoleId;
        if ($ecoleId) {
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

            // Load only niveaux actually added to this school
            $niveaux = Niveau::with('cycle')
                ->where('ecole_id', $ecoleId)
                ->get();

            $classes = Classe::with('niveau')
                ->where('ecole_id', $ecoleId)
                ->orderBy('LibelleClasse')
                ->get();
        }

        // All active types of payment scoped to this school
        $typesPaiement = $ecoleId ? TypePaiement::where('ecole_id', $ecoleId)->get() : collect();

        // Load all configured fees for current year and current school
        $fraisData = $ecoleId
            ? MontantFrais::where('IdAnneeScolaire', $currentYearId)->where('ecole_id', $ecoleId)->get()
            : collect();

        $fraisGrouped = [];
        foreach ($fraisData as $fd) {
            $fraisGrouped[$fd->IdNiveau][$fd->IdTypePaiement] = $fd->Montant;
        }

        $tranches = $ecoleId
            ? Tranche::where('IdAnneeScolaire', $currentYearId)->where('ecole_id', $ecoleId)->orderBy('DateLimitePaiement')->get()->groupBy('IdNiveau')
            : collect();

        $ecole = Auth::user()->ecole;
        $fedapayBalance = null;
        $payouts = collect();
        if ($ecole && $ecole->fedapay_secret_key) {
            $payouts = \App\Models\Payout::where('ecole_id', $ecole->id)->orderBy('created_at', 'desc')->get();
            try {
                $secretKey = $ecole->fedapay_secret_key;
                $environment = $ecole->fedapay_environment ?: 'sandbox';
                $url = $environment === 'live'
                    ? "https://api.fedapay.com/v1/balances"
                    : "https://sandbox-api.fedapay.com/v1/balances";

                $response = Http::withToken($secretKey)->get($url);
                if ($response->successful()) {
                    $balances = $response->json('v1/balances') ?? [];
                    $fedapayBalance = 0;
                    foreach ($balances as $bal) {
                        $fedapayBalance += (int) ($bal['amount'] ?? 0);
                    }
                }
            } catch (\Exception $e) {
                logger('Failed to fetch FedaPay balance: ' . $e->getMessage());
            }
        }

        return view('settings.index', compact(
            'settings', 'currentYearId', 'activeYearLibelle', 'annees', 'cycles', 'niveaux', 'classes', 'typesEvaluation', 'fraisGrouped', 'typesPaiement', 'tranches', 'fedapayBalance', 'payouts', 'ecole'
        ));
    }

    public function updateActiveYear(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Seul l\'administrateur peut définir l\'année scolaire active.');
        }

        $ecoleId = Auth::user()->ecole_id;

        $request->validate([
            'currentYear' => [
                'required',
                Rule::exists('anneescolaire', 'IdAnneeScolaire')->where('ecole_id', $ecoleId),
            ],
        ]);

        $annee = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('IdAnneeScolaire', $request->currentYear)
            ->firstOrFail();

        SchoolYearService::setActiveYear($annee);

        return redirect()->route('settings.index')
            ->with('success', 'Année scolaire « ' . $annee->libelle . ' » définie comme active.')
            ->with('open_tab', 'year');
    }

    public function storeYear(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:50',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut'
        ]);

        AnneeScolaire::create([
            'ecole_id' => Auth::user()->ecole_id,
            'libelle' => $request->libelle,
            'DateDebut' => $request->date_debut,
            'DateFin' => $request->date_fin
        ]);

        return redirect()->route('settings.index')->with('success', 'Année scolaire créée avec succès.');
    }

    public function storeScolarite(Request $request)
    {
        $request->validate([
            'frais' => 'required|array'
        ]);

        $settings = Setting::first();
        $activeYearLibelle = SchoolYearService::activeYearLibelleFromDb();
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;

        DB::transaction(function () use ($request, $currentYearId, $ecoleId) {
            foreach ($request->frais as $niveauId => $types) {
                foreach ($types as $typePaiementId => $amount) {
                    MontantFrais::updateOrCreate(
                        [
                            'ecole_id' => $ecoleId,
                            'IdAnneeScolaire' => $currentYearId,
                            'IdNiveau' => $niveauId,
                            'IdTypePaiement' => $typePaiementId
                        ],
                        [
                            'Montant' => floatval($amount ?? 0)
                        ]
                    );
                }
            }
        });

        // Proactively recalculate balances for all active inscriptions to stay in sync
        $inscriptions = \App\Models\Inscription::where('AnneeScolaire', $currentYearId)
            ->where('ecole_id', $ecoleId)
            ->get();
        foreach ($inscriptions as $insc) {
            \App\Models\CalculMontant::recalculate($insc->IdInscription);
        }

        return redirect()->route('settings.index')->with('success', 'Frais configurés et soldes mis à jour.')->with('open_tab', 'fees');
    }

    public function storeTranche(Request $request)
    {
        $request->validate([
            'niveau_id' => 'required|exists:niveaux,IdNiveau',
            'montant' => 'required|numeric|min:1',
            'date_limite' => 'required|date'
        ]);

        $settings = Setting::first();
        $activeYearLibelle = SchoolYearService::activeYearLibelleFromDb();
        $currentYearId = SchoolYearService::sessionYearIdOrDefault();
        $ecoleId = Auth::user()->ecole_id;

        // 1. Get the configured tuition fee type (SCOLARITE) for this school
        $scolariteType = TypePaiement::where('ecole_id', $ecoleId)
            ->where('LibelleTypePaiement', 'SCOLARITE')
            ->first();
        if (!$scolariteType) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['montant' => 'Le type de paiement SCOLARITE n\'a pas été trouvé pour cette école. Veuillez d\'abord réinitialiser la grille des frais.']);
        }

        $scolariteConfig = MontantFrais::where('ecole_id', $ecoleId)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $request->niveau_id)
            ->where('IdTypePaiement', $scolariteType->IdTypePaiement)
            ->first();

        if (!$scolariteConfig || $scolariteConfig->Montant <= 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['montant' => 'Veuillez d\'abord configurer un montant de scolarité valide pour ce niveau dans la grille des scolarités.']);
        }

        $scolariteTotal = $scolariteConfig->Montant;

        // 2. Get existing tranches for this level
        $existingTranches = Tranche::where('ecole_id', $ecoleId)
            ->where('IdAnneeScolaire', $currentYearId)
            ->where('IdNiveau', $request->niveau_id)
            ->get();

        $existingCount = $existingTranches->count();
        $existingSum = $existingTranches->sum('MontantTranche');
        $newMontant = floatval($request->montant);

        // 3. Perform rules check
        if ($existingCount >= 3) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['montant' => 'Le nombre maximum de tranches (3) est déjà atteint pour ce niveau.']);
        }

        if ($existingCount < 2) {
            // Adding 1st or 2nd tranche
            if ($existingSum + $newMontant > $scolariteTotal) {
                $remaining = $scolariteTotal - $existingSum;
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['montant' => 'Le montant de cette tranche ne peut pas dépasser le reliquat de la scolarité (' . number_format($remaining, 0, ',', '.') . ' FCFA).']);
            }
        } else {
            // Adding 3rd (last) tranche
            $remaining = $scolariteTotal - $existingSum;
            if (abs($newMontant - $remaining) > 0.01) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['montant' => 'Pour la 3ème tranche, le montant doit être exactement égal au reliquat de la scolarité, soit ' . number_format($remaining, 0, ',', '.') . ' FCFA.']);
            }
        }

        Tranche::create([
            'ecole_id' => Auth::user()->ecole_id,
            'IdNiveau' => $request->niveau_id,
            'IdAnneeScolaire' => $currentYearId,
            'DateLimitePaiement' => $request->date_limite,
            'MontantTranche' => $request->montant,
            'Etat' => ''
        ]);

        // Recalculate balances for all students in this level
        $inscriptions = \App\Models\Inscription::where('AnneeScolaire', $currentYearId)
            ->where('ecole_id', $ecoleId)
            ->whereHas('classe', function ($q) use ($request) {
                $q->where('IdNiveau', $request->niveau_id);
            })
            ->get();
        foreach ($inscriptions as $insc) {
            \App\Models\CalculMontant::recalculate($insc->IdInscription);
        }

        return redirect()->route('settings.index')->with('success', 'Échéance / Tranche créée et soldes mis à jour.')->with('open_tab', 'echeances');
    }

    public function destroyTranche($id)
    {
        $tranche = Tranche::findOrFail($id);
        $niveauId = $tranche->IdNiveau;
        $currentYearId = $tranche->IdAnneeScolaire;
        $tranche->delete();

        // Recalculate balances for all students in this level
        $inscriptions = \App\Models\Inscription::where('AnneeScolaire', $currentYearId)
            ->where('ecole_id', $tranche->ecole_id)
            ->whereHas('classe', function ($q) use ($niveauId) {
                $q->where('IdNiveau', $niveauId);
            })
            ->get();
        foreach ($inscriptions as $insc) {
            \App\Models\CalculMontant::recalculate($insc->IdInscription);
        }

        return redirect()->route('settings.index')->with('success', 'Tranche supprimée et soldes mis à jour.')->with('open_tab', 'echeances');
    }

    public function storeCycle(Request $request)
    {
        $request->validate([
            'cycle' => 'required|string|max:50'
        ]);

        Cycle::create([
            'ecole_id' => Auth::user()->ecole_id,
            'cycle' => strtoupper($request->cycle)
        ]);

        return redirect()->route('settings.index')->with('success', 'Cycle créé avec succès.');
    }

    public function storeNiveau(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:50',
            'idcycle' => 'required|exists:cycle,idcycle'
        ]);

        Niveau::create([
            'ecole_id' => Auth::user()->ecole_id,
            'Code' => strtoupper($request->code),
            'Libelle' => $request->libelle,
            'idcycle' => $request->idcycle,
            'actif' => 0
        ]);

        return redirect()->route('settings.index')->with('success', 'Niveau créé avec succès.');
    }

    public function storeClasse(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:50',
            'niveau_id' => 'required|exists:niveaux,IdNiveau'
        ]);

        Classe::create([
            'ecole_id' => Auth::user()->ecole_id,
            'LibelleClasse' => strtoupper($request->libelle),
            'IdNiveau' => $request->niveau_id
        ]);

        return redirect()->route('settings.index')->with('success', 'Classe créée avec succès.');
    }

    public function storeTypeEvaluation(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'cycles' => 'required|array'
        ]);

        TypeEvaluation::create([
            'ecole_id' => Auth::user()->ecole_id,
            'libelle_type_evaluation' => strtoupper($request->libelle),
            'cycles' => implode('-', $request->cycles),
            'type' => 0
        ]);

        return redirect()->route('settings.index')->with('success', 'Type d\'évaluation créé.');
    }

    /**
     * Switch the current session active school year.
     */
    public function switchYear(Request $request)
    {
        $ecoleId = Auth::user()->ecole_id;

        $request->validate([
            'annee_id' => [
                'required',
                Rule::exists('anneescolaire', 'IdAnneeScolaire')->where('ecole_id', $ecoleId),
            ],
        ]);

        $annee = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('IdAnneeScolaire', $request->annee_id)
            ->firstOrFail();

        session(['active_annee_id' => (int) $annee->IdAnneeScolaire]);

        $dbActiveId = SchoolYearService::activeYearIdFromDb();

        if ($dbActiveId && (int) $annee->IdAnneeScolaire !== $dbActiveId) {
            return redirect()->back()->with(
                'info',
                'Mode consultation : vous visualisez l\'année « ' . $annee->libelle . ' ». Seule la consultation est autorisée tant que cette année n\'est pas définie comme active dans les paramètres.'
            );
        }

        return redirect()->back()->with(
            'success',
            'Année « ' . $annee->libelle . ' » (active) — vous pouvez ajouter et modifier des données.'
        );
    }

    public function updateNiveau(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'libelle' => 'required|string|max:50',
            'idcycle' => 'required|exists:cycle,idcycle'
        ]);

        $niveau = Niveau::findOrFail($id);
        $niveau->update([
            'Code' => strtoupper($request->code),
            'Libelle' => $request->libelle,
            'idcycle' => $request->idcycle
        ]);

        return redirect()->route('settings.index')->with('success', 'Niveau d\'étude mis à jour avec succès.');
    }

    public function updateClasse(Request $request, $id)
    {
        $request->validate([
            'libelle' => 'required|string|max:50',
            'niveau_id' => 'required|exists:niveaux,IdNiveau'
        ]);

        $classe = Classe::findOrFail($id);
        $classe->update([
            'LibelleClasse' => strtoupper($request->libelle),
            'IdNiveau' => $request->niveau_id
        ]);

        return redirect()->route('settings.index')->with('success', 'Classe physique mise à jour avec succès.');
    }

    public function updateCycle(Request $request, $id)
    {
        $request->validate([
            'cycle' => 'required|string|max:50'
        ]);

        $cycle = Cycle::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);
        $cycle->update([
            'cycle' => strtoupper($request->cycle)
        ]);

        return redirect()->route('settings.index')->with('success', 'Cycle mis à jour avec succès.')->with('open_tab', 'year');
    }

    public function destroyCycle($id)
    {
        $cycle = Cycle::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);

        if (Niveau::where('idcycle', $cycle->idcycle)->exists()) {
            return redirect()->route('settings.index')->with('error', 'Impossible de supprimer ce cycle car des niveaux y sont associés.')->with('open_tab', 'year');
        }

        $cycle->delete();
        return redirect()->route('settings.index')->with('success', 'Cycle supprimé avec succès.')->with('open_tab', 'year');
    }

    public function updateTypeEvaluation(Request $request, $id)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'cycles' => 'required|array'
        ]);

        $te = TypeEvaluation::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);
        $te->update([
            'libelle_type_evaluation' => strtoupper($request->libelle),
            'cycles' => implode('-', $request->cycles)
        ]);

        return redirect()->route('settings.index')->with('success', 'Type d\'évaluation mis à jour.')->with('open_tab', 'evals');
    }

    public function destroyTypeEvaluation($id)
    {
        $te = TypeEvaluation::where('ecole_id', Auth::user()->ecole_id)->findOrFail($id);

        if (\App\Models\Note::where('id_type_evaluation', $te->id_type_evaluation)->exists()) {
            return redirect()->route('settings.index')->with('error', 'Impossible de supprimer ce type d\'évaluation car des notes y sont associées.')->with('open_tab', 'evals');
        }

        $te->delete();
        return redirect()->route('settings.index')->with('success', 'Type d\'évaluation supprimé.')->with('open_tab', 'evals');
    }

    public function updatePaymentSettings(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $ecole = Auth::user()->ecole;
        if (!$ecole) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'fedapay_public_key' => 'nullable|string|max:255',
            'fedapay_secret_key' => 'nullable|string|max:255',
            'fedapay_environment' => 'required|in:sandbox,live',
        ]);

        $ecole->update($request->only(['fedapay_public_key', 'fedapay_secret_key', 'fedapay_environment']));

        return redirect()->route('settings.index')
            ->with('success', 'Paramètres de paiement enregistrés avec succès.')
            ->with('open_tab', 'payments_gateway');
    }

    public function updateSchool(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $ecole = Auth::user()->ecole;
        if (!$ecole) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $ecole->update($request->only(['name', 'email', 'phone']));

        \App\Models\SystemLog::create([
            'ecole_id' => $ecole->id,
            'user_id' => Auth::id(),
            'action' => "Mise à jour des informations de l'école : {$ecole->name}.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Les informations de votre école ont été mises à jour avec succès.')
            ->with('open_tab', 'school');
    }
    public function linkCommercial(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $ecole = Auth::user()->ecole;
        if (!$ecole) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'referral_code' => 'required|string|max:50',
        ]);

        $code = trim($request->input('referral_code'));

        try {
            // Validate the code against OptiCom using OptiClient SDK
            $result = OptiComService::validateReferral($code);

            if ($result && isset($result['valid']) && $result['valid']) {
                $ecole->update(['referral_code' => $code]);
                session(['sponsor_code' => $code]); // keep in session too

                // Log system event
                \App\Models\SystemLog::create([
                    'ecole_id' => $ecole->id,
                    'user_id' => Auth::id(),
                    'action' => "Liaison de l'école au commercial avec le code : {$code}.",
                    'ip_address' => $request->ip(),
                ]);

                return redirect()->route('settings.index')
                    ->with('success', 'Votre compte école a été associé avec succès au commercial.')
                    ->with('open_tab', 'commercial_link');
            }

            return redirect()->back()
                ->withErrors(['referral_code' => 'Le code commercial saisi n\'est pas valide ou est introuvable.'])
                ->with('open_tab', 'commercial_link');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['referral_code' => 'Erreur lors de la communication avec la plateforme de parrainage : ' . $e->getMessage()])
                ->with('open_tab', 'commercial_link');
        }
    }
}

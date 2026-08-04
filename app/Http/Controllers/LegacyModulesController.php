<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Depense;
use App\Models\TypesDepense;
use App\Models\Direction;
use App\Models\Employe;
use App\Models\TypesEmploye;
use App\Models\Salaire;
use App\Models\SalairePaiement;
use App\Models\Materiel;
use App\Models\MaterielMovement;
use App\Models\MaterielCategory;
use App\Models\MaterielItem;
use App\Models\MaterielItemEvent;
use App\Services\MaterielService;
use App\Models\Cours;
use App\Models\Lecon;
use App\Models\Niveau;
use App\Services\SchoolYearService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\SystemLog;

class LegacyModulesController extends Controller
{
    private function getCurrentYearId()
    {
        return SchoolYearService::sessionYearId();
    }

    // --- EXPENSES (DEPENSES) ---
    public function depenses(Request $request)
    {
        $currentYearId = $this->getCurrentYearId();
        
        $query = Depense::with(['direction', 'typeDepense']);

        if ($request->filled('date_debut')) {
            $query->whereDate('date_depense', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_depense', '<=', $request->date_fin);
        }

        $depenses = $query->orderBy('date_depense', 'desc')->orderBy('iddepense', 'desc')->get();
        $directions = Direction::all();
        
        // Ensure default "SALAIRES ET PRIMES" category exists
        TypesDepense::firstOrCreate([
            'libelletypedepense' => 'SALAIRES ET PRIMES'
        ]);
        
        $typesdepense = TypesDepense::all();
        $employes = Employe::orderBy('nom')->orderBy('prenom')->get();

        // Calculate Daily Cash Point (Point de caisse journalier)
        $selectedDate = $request->input('point_date', date('Y-m-d'));

        // Recettes (Paiements)
        $recettesBefore = \App\Models\Paiement::where('AnneeScolaire', $currentYearId)
            ->where('EstAnnule', 0)
            ->whereDate('DatePaiement', '<', $selectedDate)
            ->sum('MontantPaye');

        $recettesToday = \App\Models\Paiement::where('AnneeScolaire', $currentYearId)
            ->where('EstAnnule', 0)
            ->whereDate('DatePaiement', $selectedDate)
            ->sum('MontantPaye');

        // Dépenses
        $depensesBefore = Depense::where('AnneeScolaire', $currentYearId)
            ->whereDate('date_depense', '<', $selectedDate)
            ->sum('montant');

        $depensesToday = Depense::where('AnneeScolaire', $currentYearId)
            ->whereDate('date_depense', $selectedDate)
            ->sum('montant');

        $fondDeCaisse = $recettesBefore - $depensesBefore;
        $pointDeCaisse = $fondDeCaisse + $recettesToday - $depensesToday;

        return view('legacy.depenses', compact(
            'depenses', 
            'directions', 
            'typesdepense', 
            'employes', 
            'selectedDate', 
            'fondDeCaisse', 
            'recettesToday', 
            'depensesToday', 
            'pointDeCaisse'
        ));
    }

    public function storeDepense(Request $request)
    {
        $request->validate([
            'libelledepense' => 'required|string|max:255',
            'iddirection' => 'required|integer',
            'idtypedepense' => 'required|integer',
            'montant' => 'required|integer|min:0',
            'date_depense' => 'required|date',
            'beneficiaire' => 'required|string|max:150',
            'commentaire' => 'nullable|string',
            'piece_jointe' => 'nullable|file|max:10240',
        ]);

        $currentYearId = $this->getCurrentYearId();

        $pieceJointePath = null;
        if ($request->hasFile('piece_jointe')) {
            $file = $request->file('piece_jointe');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('uploads/depenses');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            $pieceJointePath = 'uploads/depenses/' . $filename;
        }

        // Determine concerns: if Category is SALAIRES ET PRIMES, concern is employe.
        $categoryName = TypesDepense::where('idtypedepense', $request->idtypedepense)->value('libelletypedepense');
        $concerne = (strtolower($categoryName) === 'salaires et primes') ? 'employe' : 'autre';

        Depense::create([
            'libelledepense' => $request->libelledepense,
            'iddirection' => $request->iddirection,
            'idtypedepense' => $request->idtypedepense,
            'montant' => $request->montant,
            'AnneeScolaire' => $currentYearId ?? 1,
            'concerne' => $concerne,
            'date_depense' => $request->date_depense,
            'beneficiaire' => $request->beneficiaire,
            'date_saisie' => now()->toDateString(),
            'commentaire' => $request->commentaire,
            'piece_jointe' => $pieceJointePath,
        ]);

        return redirect()->back()->with('success', 'Dépense enregistrée avec succès.');
    }

    public function storeTypeDepense(Request $request)
    {
        $request->validate([
            'libelletypedepense' => 'required|string|max:50',
        ]);

        TypesDepense::create([
            'libelletypedepense' => $request->libelletypedepense,
        ]);

        return redirect()->back()->with('success', 'Type de dépense ajouté avec succès.');
    }

    public function storeDirection(Request $request)
    {
        $request->validate([
            'libelledirection' => 'required|string|max:50',
        ]);

        Direction::create([
            'libelledirection' => $request->libelledirection,
        ]);

        return redirect()->back()->with('success', 'Direction ajoutée avec succès.');
    }

    // --- EMPLOYEES (EMPLOYES) ---
    public function employes()
    {
        $ecoleId = Auth::user()->ecole_id;
        
        // Ensure default roles exist for this school: 'Admin', 'Enseignant', 'Secretaire'
        $defaults = ['Admin', 'Enseignant', 'Secretaire'];
        foreach ($defaults as $roleName) {
            $exists = TypesEmploye::where('ecole_id', $ecoleId)
                ->where(DB::raw('LOWER(libelletypesemploye)'), strtolower($roleName))
                ->exists();
            if (!$exists) {
                TypesEmploye::create([
                    'libelletypesemploye' => $roleName,
                    'ecole_id' => $ecoleId,
                ]);
            }
        }

        $employes = Employe::with(['typeEmploye', 'user', 'classe'])->get();
        $typesemploye = TypesEmploye::all();
        $classes = \App\Models\Classe::orderBy('LibelleClasse')->get();

        return view('legacy.employes', compact('employes', 'typesemploye', 'classes'));
    }

    public function storeEmploye(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:50',
            'prenom' => 'required|string|max:50',
            'idtypesemploye' => 'required|integer',
            'email' => 'required|email|max:100',
            'IdClasse' => 'nullable|exists:classes,IdClasse',
        ]);

        $type = TypesEmploye::find($request->idtypesemploye);
        if ($type && strtolower($type->libelletypesemploye) === 'enseignant' && $request->filled('IdClasse')) {
            $existingTeacher = Employe::where('ecole_id', Auth::user()->ecole_id)
                ->where('IdClasse', $request->IdClasse)
                ->whereHas('typeEmploye', function ($q) {
                    $q->where(DB::raw('LOWER(libelletypesemploye)'), 'enseignant');
                })
                ->first();

            if ($existingTeacher) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['IdClasse' => "Cette classe est déjà assignée à l'enseignant " . $existingTeacher->nom . ' ' . $existingTeacher->prenom . "."]);
            }
        }

        DB::beginTransaction();
        try {
            $employe = Employe::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'idtypesemploye' => $request->idtypesemploye,
                'IdClasse' => $request->IdClasse,
                'tel' => null,
                'sexe' => null,
                'adresse' => null,
            ]);

            // Save salary if specified
            if ($request->filled('salaire')) {
                \App\Models\Salaire::create([
                    'idemploye' => $employe->idemploye,
                    'montant' => $request->salaire,
                ]);
            }

            $activationToken = Str::random(40);
            $fullName = $request->nom . ' ' . $request->prenom;
            $username = app(\App\Services\UsernameGenerator::class)->generateFromPersonName($fullName);

            $user = User::create([
                'ecole_id' => Auth::user()->ecole_id,
                'name' => $fullName,
                'email' => $request->email,
                'username' => $username,
                'role' => 'employe',
                'employe_id' => $employe->idemploye,
                'activation_token' => $activationToken,
                'password' => bcrypt(Str::random(32)),
            ]);

            // Automatically grant access to "Note" and "Presence" menus if Enseignant
            $type = TypesEmploye::find($request->idtypesemploye);
            if ($type && strtolower($type->libelletypesemploye) === 'enseignant') {
                $refers = ['note.php', 'presence.php'];
                foreach ($refers as $refer) {
                    $submenu = DB::table('submenus')->where('refer', $refer)->first();
                    if ($submenu) {
                        DB::table('user_menu_permissions')->insert([
                            'user_id' => $user->id,
                            'idsubmenu' => $submenu->idsubmenu,
                            'ecole_id' => Auth::user()->ecole_id,
                        ]);
                    }
                }
            }


            // Send activation email
            $activationLink = route('invite.accept', $activationToken);
            $schoolName = Auth::user()->ecole ? Auth::user()->ecole->name : "votre établissement";
            
            try {
                Mail::send([], [], function ($message) use ($request, $activationLink, $schoolName, $username) {
                    $message->to($request->email)
                        ->subject("Invitation à rejoindre l'espace OptiSchool de {$schoolName}")
                        ->html("<h2>Bonjour {$request->prenom} {$request->nom},</h2>
                               <p>Vous avez été invité(e) en tant qu'employé(e) sur l'espace OptiSchool de <strong>{$schoolName}</strong>.</p>
                               <p><strong>Votre identifiant de connexion :</strong> {$username}</p>
                               <p>Veuillez cliquer sur le lien ci-dessous pour définir votre mot de passe et activer votre compte :</p>
                               <p><a href='{$activationLink}' style='display:inline-block;background:#3b82f6;color:white;padding:10px 20px;text-decoration:none;border-radius:8px;font-weight:bold;'>Activer mon Compte</a></p>
                               <br>
                               <p>Cordialement,<br>L'administration de l'école</p>");
                });
            } catch (\Exception $mailEx) {
                session()->flash('warning', "L'invitation a été créée mais le mail n'a pas pu être envoyé (SMTP non configuré). Lien de test : {$activationLink}");
            }

            SystemLog::create([
                'ecole_id' => Auth::user()->ecole_id,
                'user_id' => Auth::id(),
                'action' => "Invitation envoyée à l'employé '{$request->nom} {$request->prenom}' à l'adresse '{$request->email}'.",
                'ip_address' => $request->ip(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Employé créé avec succès et invitation envoyée.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création : ' . $e->getMessage());
        }
    }

    public function storeTypeEmploye(Request $request)
    {
        $request->validate([
            'libelletypesemploye' => 'required|string|max:50',
        ]);

        TypesEmploye::create([
            'libelletypesemploye' => $request->libelletypesemploye,
        ]);

        return redirect()->back()->with('success', 'Type d\'employé créé avec succès.');
    }

    // --- SALARIES (SALAIRES) ---
    public function salaires()
    {
        $ecoleId = Auth::user()->ecole_id;
        
        // Ensure default roles exist for this school: 'Admin', 'Enseignant', 'Secretaire'
        $defaults = ['Admin', 'Enseignant', 'Secretaire'];
        foreach ($defaults as $roleName) {
            $exists = TypesEmploye::where('ecole_id', $ecoleId)
                ->where(DB::raw('LOWER(libelletypesemploye)'), strtolower($roleName))
                ->exists();
            if (!$exists) {
                TypesEmploye::create([
                    'libelletypesemploye' => $roleName,
                    'ecole_id' => $ecoleId,
                ]);
            }
        }

        $salaires = Salaire::with(['employe.typeEmploye'])->get();
        $employes = Employe::with(['typeEmploye'])->get();
        $payments = SalairePaiement::with(['employe.typeEmploye'])
            ->orderBy('annee', 'desc')
            ->orderBy('mois', 'desc')
            ->get();

        return view('legacy.salaires', compact('salaires', 'employes', 'payments'));
    }

    public function getSalaryBalance($idemploye, $mois, $annee)
    {
        $salaire = Salaire::where('idemploye', $idemploye)->first();
        $baseSalary = $salaire ? $salaire->montant : 0;

        $payment = SalairePaiement::where('idemploye', $idemploye)
            ->where('mois', $mois)
            ->where('annee', $annee)
            ->first();

        $montantPaye = $payment ? $payment->montant_paye : 0;
        $resteAPayer = $payment ? $payment->reste_a_payer : $baseSalary;

        return response()->json([
            'base_salary' => $baseSalary,
            'montant_paye' => $montantPaye,
            'reste_a_payer' => $resteAPayer,
        ]);
    }

    public function storeSalaire(Request $request)
    {
        $request->validate([
            'idemploye' => 'required|integer',
            'montant' => 'required|integer|min:0',
        ]);

        // Check if employee already has a salary defined
        $salaire = Salaire::where('idemploye', $request->idemploye)->first();
        if ($salaire) {
            $salaire->update(['montant' => $request->montant]);
        } else {
            Salaire::create([
                'idemploye' => $request->idemploye,
                'montant' => $request->montant,
            ]);
        }

        return redirect()->back()->with('success', 'Salaire enregistré avec succès.');
    }

    public function storeSalairePaiement(Request $request)
    {
        $request->validate([
            'idemploye' => 'required|integer|exists:employes,idemploye',
            'mois' => 'required|integer|min:1|max:12',
            'annee' => 'required|integer|min:1900|max:2100',
            'montant_a_payer' => 'required|integer|min:1',
            'responsable' => 'required|string|max:150',
            'commentaire' => 'nullable|string|max:255',
        ]);

        $salaire = Salaire::where('idemploye', $request->idemploye)->first();
        if (!$salaire) {
            return redirect()->back()->with('error', "Cet employé n'a pas de salaire mensuel configuré dans la grille salariale.");
        }

        $baseSalary = $salaire->montant;

        DB::beginTransaction();
        try {
            // Find existing payment record for this month
            $payment = SalairePaiement::where('idemploye', $request->idemploye)
                ->where('mois', $request->mois)
                ->where('annee', $request->annee)
                ->first();

            $montantAPayer = intval($request->montant_a_payer);

            if ($payment) {
                // If it already exists and is fully paid, reject
                if ($payment->reste_a_payer == 0 && $payment->statut === 'paid') {
                    return redirect()->back()->with('warning', "Le salaire de cet employé pour ce mois a déjà été entièrement réglé.");
                }

                if ($montantAPayer > $payment->reste_a_payer) {
                    return redirect()->back()->with('error', "Le montant saisi (" . number_format($montantAPayer, 0, ',', ' ') . " F) dépasse le reste à payer (" . number_format($payment->reste_a_payer, 0, ',', ' ') . " F).");
                }

                $newMontantPaye = $payment->montant_paye + $montantAPayer;
                $newResteAPayer = $baseSalary - $newMontantPaye;
                
                $payment->update([
                    'montant_paye' => $newMontantPaye,
                    'reste_a_payer' => $newResteAPayer,
                    'statut' => $newResteAPayer == 0 ? 'paid' : 'partial',
                    'responsable' => $request->responsable,
                    'commentaire' => $request->commentaire,
                    'date_paiement' => now(),
                ]);
            } else {
                if ($montantAPayer > $baseSalary) {
                    return redirect()->back()->with('error', "Le montant saisi (" . number_format($montantAPayer, 0, ',', ' ') . " F) dépasse le salaire de base (" . number_format($baseSalary, 0, ',', ' ') . " F).");
                }

                $newResteAPayer = $baseSalary - $montantAPayer;

                SalairePaiement::create([
                    'ecole_id' => Auth::user()->ecole_id,
                    'idemploye' => $request->idemploye,
                    'mois' => $request->mois,
                    'annee' => $request->annee,
                    'montant' => $baseSalary,
                    'montant_paye' => $montantAPayer,
                    'reste_a_payer' => $newResteAPayer,
                    'statut' => $newResteAPayer == 0 ? 'paid' : 'partial',
                    'responsable' => $request->responsable,
                    'commentaire' => $request->commentaire,
                    'date_paiement' => now(),
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', "Paiement de salaire enregistré avec succès.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', "Une erreur est survenue lors de l'enregistrement : " . $e->getMessage());
        }
    }

    public function stock()
    {
        $categories = MaterielCategory::with(['subcategories.items'])
            ->whereNull('parent_id')
            ->orderBy('libelle')
            ->get();

        $subcategories = MaterielCategory::with('parent')
            ->whereNotNull('parent_id')
            ->orderBy('libelle')
            ->get();

        $items = MaterielItem::with(['subcategory.parent', 'employe', 'events'])
            ->orderBy('code')
            ->get();

        $employes = Employe::orderBy('nom')->get();

        $recentEvents = MaterielItemEvent::with(['item', 'employe'])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $stats = [
            'total' => $items->count(),
            'disponibles' => $items->where('etat', 'disponible')->count(),
            'affectes' => $items->where('etat', 'affecte')->count(),
            'maintenance' => $items->where('etat', 'en_maintenance')->count(),
            'defectueux' => $items->where('etat', 'defectueux')->count(),
            'reforme' => $items->where('etat', 'reforme')->count(),
            'fin_vie' => $items->filter(fn ($i) => $i->isLifeExpired())->count(),

            // Physical conditions / Catégories d'état
            'neuf' => $items->filter(fn($i) => is_null($i->etat_physique) || $i->etat_physique === 'Neuf')->count(),
            'bon' => $items->where('etat_physique', 'Bon état')->count(),
            'usage' => $items->where('etat_physique', 'Usagé')->count(),
            'abime' => $items->where('etat_physique', 'Abîmé')->count(),
            'mauvais' => $items->where('etat_physique', 'Mauvais état')->count(),
        ];

        return view('legacy.stock', compact(
            'categories', 'subcategories', 'items', 'employes', 'recentEvents', 'stats'
        ));
    }

    public function storeMaterielCategory(Request $request, MaterielService $materielService)
    {
        $request->validate([
            'libelle' => 'required|string|max:100',
            'code' => 'required|string|max:20',
            'parent_id' => 'nullable|exists:materiel_categories,id',
            'description' => 'nullable|string|max:500',
        ]);

        $materielService->createCategory(
            $request->libelle,
            $request->code,
            $request->parent_id,
            $request->description
        );

        $label = $request->parent_id ? 'Sous-catégorie' : 'Catégorie';

        return redirect()->back()->with('success', "{$label} « {$request->libelle} » créée avec succès.");
    }

    public function storeMaterielItems(Request $request, MaterielService $materielService)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:materiel_categories,id',
            'quantite' => 'required|integer|min:1|max:500',
            'designation' => 'nullable|string|max:255',
            'date_acquisition' => 'nullable|date',
            'duree_vie_mois' => 'nullable|integer|min:1|max:600',
            'localisation' => 'nullable|string|max:150',
            'notes' => 'nullable|string|max:1000',
            'etat_physique' => 'nullable|string|max:50',
        ]);

        try {
            $items = $materielService->createItemsBatch(
                (int) $request->subcategory_id,
                (int) $request->quantite,
                $request->designation,
                $request->date_acquisition,
                $request->duree_vie_mois ? (int) $request->duree_vie_mois : null,
                $request->localisation,
                $request->notes,
                $request->etat_physique
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $first = $items[0]->code ?? '';
        $last = $items[count($items) - 1]->code ?? $first;

        return redirect()->back()->with('success', count($items) . " unité(s) créée(s) ({$first}" . (count($items) > 1 ? " → {$last}" : '') . ').');
    }

    public function assignMaterielItem(Request $request, MaterielService $materielService)
    {
        $request->validate([
            'item_id' => 'required|exists:materiel_items,id',
            'employe_id' => 'required|exists:employes,idemploye',
            'commentaire' => 'nullable|string|max:500',
            'etat_physique' => 'nullable|string|max:50',
        ]);

        $item = MaterielItem::findOrFail($request->item_id);
        $materielService->assignToEmploye($item, (int) $request->employe_id, $request->commentaire, $request->etat_physique);

        return redirect()->back()->with('success', "Matériel {$item->code} affecté avec succès.");
    }

    public function returnMaterielItem(Request $request, MaterielService $materielService)
    {
        $request->validate([
            'item_id' => 'required|exists:materiel_items,id',
            'localisation' => 'nullable|string|max:150',
            'commentaire' => 'nullable|string|max:500',
            'etat_physique' => 'nullable|string|max:50',
        ]);

        $item = MaterielItem::findOrFail($request->item_id);
        $materielService->returnFromEmploye($item, $request->localisation, $request->commentaire, $request->etat_physique);

        return redirect()->back()->with('success', "Matériel {$item->code} retourné au stock.");
    }

    public function updateMaterielItemState(Request $request, MaterielService $materielService)
    {
        $request->validate([
            'item_id' => 'required|exists:materiel_items,id',
            'etat' => 'required|in:disponible,affecte,en_maintenance,defectueux,reforme',
            'commentaire' => 'nullable|string|max:500',
            'etat_physique' => 'nullable|string|max:50',
        ]);

        $item = MaterielItem::findOrFail($request->item_id);
        $materielService->updateItemState($item, $request->etat, $request->commentaire, $request->etat_physique);

        return redirect()->back()->with('success', "État de {$item->code} mis à jour.");
    }

    /** @deprecated Ancien système quantitatif — conservé pour compatibilité */
    public function storeMateriel(Request $request)
    {
        $request->validate([
            'designation' => 'required|string|max:255',
            'categorie' => 'nullable|string|max:100',
            'quantite' => 'required|integer|min:0',
            'localisation' => 'nullable|string|max:150',
            'etat' => 'required|in:en_service,defectueux',
        ]);

        Materiel::create([
            'designation' => $request->designation,
            'categorie' => $request->categorie,
            'quantite' => $request->quantite,
            'localisation' => $request->localisation,
            'etat' => $request->etat,
            'responsable' => Auth::user()->name,
        ]);

        return redirect()->back()->with('success', 'Matériel ajouté avec succès.');
    }

    public function storeMaterielMovement(Request $request)
    {
        $request->validate([
            'materiel_id' => 'required|integer|exists:materiels,id',
            'type' => 'required|in:entry,transfer,defective',
            'quantite' => 'required|integer|min:1',
            'responsable' => 'required|string|max:150',
            'destinataire' => 'nullable|string|max:150',
            'commentaire' => 'nullable|string|max:500',
        ]);

        $materiel = Materiel::findOrFail($request->materiel_id);

        if ($request->type === 'transfer' && $materiel->quantite < $request->quantite) {
            return redirect()->back()->with('error', 'Quantité insuffisante pour déplacer ce matériel.');
        }

        if ($request->type === 'transfer') {
            $materiel->decrement('quantite', $request->quantite);
        }
        if ($request->type === 'entry') {
            $materiel->increment('quantite', $request->quantite);
        }
        if ($request->type === 'defective') {
            $materiel->update(['etat' => 'defectueux']);
        }

        MaterielMovement::create([
            'materiel_id' => $materiel->id,
            'type' => $request->type,
            'quantite' => $request->quantite,
            'responsable' => $request->responsable,
            'destinataire' => $request->destinataire,
            'commentaire' => $request->commentaire,
        ]);

        return redirect()->back()->with('success', 'Mouvement de matériel enregistré avec succès.');
    }

    // --- COURSES / LESSONS (COURS) ---
    public function lessons()
    {
        $courses = Cours::all();
        $classes = Niveau::all();
        $lecons = Lecon::with(['niveau', 'cours'])->get();

        return view('legacy.lessons', compact('courses', 'classes', 'lecons'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'libellecours' => 'required|string|max:255',
        ]);

        // Check if exists
        $exists = Cours::where('libellecours', $request->libellecours)->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Ce cours existe déjà !');
        }

        Cours::create([
            'libellecours' => $request->libellecours,
        ]);

        return redirect()->back()->with('success', 'Cours enregistré avec succès.');
    }

    public function updateCourse(Request $request, $id)
    {
        $request->validate([
            'edit_libelle' => 'required|string|max:255',
        ]);

        $course = Cours::findOrFail($id);
        $course->update([
            'libellecours' => $request->edit_libelle,
        ]);

        return redirect()->back()->with('success', 'Cours mis à jour avec succès.');
    }

    public function deleteCourse($id)
    {
        $course = Cours::findOrFail($id);
        $course->delete();

        return redirect()->back()->with('success', 'Cours supprimé avec succès.');
    }

    public function storeLecon(Request $request)
    {
        $request->validate([
            'id_niveau' => 'required|integer',
            'idcours' => 'required|integer',
            'coef' => 'nullable|numeric',
        ]);

        // Avoid duplicates if unique
        $exists = Lecon::where('id_niveau', $request->id_niveau)
                       ->where('idcours', $request->idcours)
                       ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Cette affectation existe déjà.');
        }

        Lecon::create([
            'id_niveau' => $request->id_niveau,
            'idcours' => $request->idcours,
            'coef' => $request->coef ?? 1,
        ]);

        return redirect()->back()->with('success', 'Cours ajouté à la classe.');
    }

    public function downloadStockReport()
    {
        $items = MaterielItem::with(['subcategory.parent', 'employe'])->orderBy('code')->get();
        $categories = MaterielCategory::whereNull('parent_id')->withCount('subcategories')->get();

        $stats = [
            'total' => $items->count(),
            'disponibles' => $items->where('etat', 'disponible')->count(),
            'affectes' => $items->where('etat', 'affecte')->count(),
            'maintenance' => $items->where('etat', 'en_maintenance')->count(),
            'defectueux' => $items->where('etat', 'defectueux')->count(),
            'reforme' => $items->where('etat', 'reforme')->count(),
            'fin_vie' => $items->filter(fn ($i) => $i->isLifeExpired())->count(),

            // Physical conditions
            'neuf' => $items->filter(fn($i) => is_null($i->etat_physique) || $i->etat_physique === 'Neuf')->count(),
            'bon' => $items->where('etat_physique', 'Bon état')->count(),
            'usage' => $items->where('etat_physique', 'Usagé')->count(),
            'abime' => $items->where('etat_physique', 'Abîmé')->count(),
            'mauvais' => $items->where('etat_physique', 'Mauvais état')->count(),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('legacy.stock_report_pdf', compact('items', 'stats', 'categories'));
        
        return $pdf->download('Rapport_Inventaire_Materiel_' . date('d_m_Y') . '.pdf');
    }
}

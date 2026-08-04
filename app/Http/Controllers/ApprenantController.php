<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Niveau;
use App\Models\ParentModel;
use App\Models\Setting;
use App\Rules\BeninPhoneNumber;
use App\Models\MontantFrais;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use DateTime;

class ApprenantController extends Controller
{
    public function index(Request $request)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        // Stats
        $apprenantsCount = Apprenant::count();
        $inscriptionsCount = Inscription::where('AnneeScolaire', $currentYearId)->count();

        // Filters
        $niveaux = Niveau::all();
        $classes = Classe::all();
        $parentsList = ParentModel::orderBy('NomParent', 'asc')->get();

        $query = Inscription::with(['apprenant.parent', 'classe.niveau'])
            ->where('AnneeScolaire', $currentYearId);

        if ($request->filled('niveau')) {
            $query->whereHas('classe', function ($q) use ($request) {
                $q->where('IdNiveau', $request->niveau);
            });
        }

        if ($request->filled('classe')) {
            $query->where('IdClasse', $request->classe);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('apprenant', function ($q) use ($search) {
                $q->where('NomApprenant', 'like', "%{$search}%")
                  ->orWhere('PrenomApprenant', 'like', "%{$search}%");
            });
        }

        if ($request->filled('apprenant_id')) {
            $query->where('IdInscription', $request->apprenant_id);
        }

        $inscriptions = $query->get();

        foreach ($inscriptions as $insc) {
            // Force recalculation on display to ensure values are up-to-date after recent payments
            $calc = \App\Models\CalculMontant::recalculate($insc->IdInscription);
            $insc->reste_total = $calc ? $calc->reste_total : 0.00;
            $insc->reste_tranche = $calc ? $calc->reste_tranche : 0.00;
        }

        // Order display by late payers (ordered by reste_tranche desc, then reste_total desc)
        $inscriptions = $inscriptions->sort(function ($a, $b) {
            if ($b->reste_tranche != $a->reste_tranche) {
                return $b->reste_tranche <=> $a->reste_tranche;
            }
            return $b->reste_total <=> $a->reste_total;
        });

        // All student enrollments for search dropdown
        $allInscriptions = Inscription::with('apprenant')
            ->where('AnneeScolaire', $currentYearId)
            ->get();

        return view('apprenants.index', compact(
            'inscriptions',
            'allInscriptions',
            'niveaux',
            'classes',
            'parentsList',
            'apprenantsCount',
            'inscriptionsCount'
        ));
    }

    public function store(Request $request)
    {
        $ecole = Auth::user()->ecole;

        if ($ecole && !$ecole->canAddApprenant()) {
            if ($ecole->isTrialExpired()) {
                return redirect()->route('subscription.upgrade')
                    ->with('error', 'Votre essai gratuit est terminé. Passez en Premium pour continuer à ajouter des apprenants.');
            }

            return redirect()->back()->withInput()->with('error',
                'Limite de ' . config('opticlass.trial_max_apprenants') . ' apprenants atteinte en essai gratuit. Passez en Premium pour en ajouter davantage.'
            );
        }

        $request->validate([
            'nomApprenant' => 'required|string',
            'prenomApprenant' => 'required|string',
            'sexeApprenant' => 'required|in:M,F',
            'classeApprenant' => 'required|exists:classes,IdClasse',
            'dateNaisApprenant' => 'nullable|date',
            'parent_id' => 'nullable|exists:parents,IdParent',
        ]);

        $nom = strtoupper($request->nomApprenant);
        $prenom = strtoupper($request->prenomApprenant);
        $sexe = $request->sexeApprenant;
        $classeId = $request->classeApprenant;
        $dateNais = $request->dateNaisApprenant;
        $parentId = $request->parent_id;

        // Name format validation: no digits
        if (preg_match('/\d/', $nom) || preg_match('/\d/', $prenom)) {
            return redirect()->back()->withInput()->with('error', 'Le nom et le prénom ne doivent pas contenir de chiffres.');
        }

        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        if ($dateNais) {
            $birthDate = new DateTime($dateNais);
            $currentDate = new DateTime();
            
            if ($birthDate > $currentDate) {
                return redirect()->back()->withInput()->with('error', 'Date de naissance invalide.');
            }
            if ($birthDate->diff($currentDate)->y < 3) {
                return redirect()->back()->withInput()->with('error', 'L\'apprenant doit avoir au moins 3 ans.');
            }

            // Duplicate validation
            $exists = Apprenant::where('NomApprenant', $nom)
                ->where('PrenomApprenant', $prenom)
                ->where('DateNaisApprenant', $dateNais)
                ->exists();

            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Cet apprenant existe déjà.');
            }
        }

        DB::transaction(function () use ($nom, $prenom, $sexe, $dateNais, $classeId, $currentYearId, $parentId) {
            $apprenant = Apprenant::create([
                'NomApprenant' => $nom,
                'PrenomApprenant' => $prenom,
                'SexeApprenant' => $sexe,
                'DateNaisApprenant' => $dateNais,
            ]);

            $inscription = Inscription::create([
                'IdApprenant' => $apprenant->IdApprenant,
                'AnneeScolaire' => $currentYearId,
                'IdClasse' => $classeId,
                'Etat' => 'actif',
            ]);

            if ($parentId) {
                DB::table('famille')->insert([
                    'IdApprenant' => $apprenant->IdApprenant,
                    'IdParent' => $parentId,
                    'ecole_id' => Auth::user()->ecole_id,
                ]);
            }

            \App\Models\CalculMontant::recalculate($inscription->IdInscription);
        });

        return redirect()->route('apprenants.index')->with('success', 'Apprenant enregistré avec succès.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomApprenant' => 'required|string',
            'prenomApprenant' => 'required|string',
            'sexeApprenant' => 'required|in:M,F',
            'dateNaisApprenant' => 'nullable|date',
        ]);

        $apprenant = Apprenant::findOrFail($id);
        
        $nom = strtoupper($request->nomApprenant);
        $prenom = strtoupper($request->prenomApprenant);

        if (preg_match('/\d/', $nom) || preg_match('/\d/', $prenom)) {
            return redirect()->back()->with('error', 'Le nom et le prénom ne doivent pas contenir de chiffres.');
        }

        $dateNais = $request->dateNaisApprenant;
        if ($dateNais) {
            $birthDate = new DateTime($dateNais);
            $currentDate = new DateTime();
            
            if ($birthDate > $currentDate) {
                return redirect()->back()->withInput()->with('error', 'Date de naissance invalide.');
            }
            if ($birthDate->diff($currentDate)->y < 3) {
                return redirect()->back()->withInput()->with('error', 'L\'apprenant doit avoir au moins 3 ans.');
            }
        }

        $apprenant->update([
            'NomApprenant' => $nom,
            'PrenomApprenant' => $prenom,
            'SexeApprenant' => $request->sexeApprenant,
            'DateNaisApprenant' => $request->dateNaisApprenant,
        ]);

        return redirect()->route('apprenants.index')->with('success', 'Informations de l\'apprenant mises à jour.');
    }

    public function storeParent(Request $request)
    {
        $request->validate([
            'nomParent' => 'required|string',
            'prenomParent' => 'required|string',
            'sexeParent' => 'required|in:M,F',
            'telephoneParent' => ['required', 'string', new BeninPhoneNumber()],
            'emailParent' => 'nullable|email',
            'professionParent' => 'nullable|string',
            'adresseParent' => 'nullable|string',
            'maisonParent' => 'nullable|string',
            'quartier' => 'nullable|string',
            'ville' => 'nullable|string',
            'revenuMensuel' => 'nullable|numeric',
        ]);

        $parent = ParentModel::create([
            'ecole_id' => Auth::user()->ecole_id,
            'NomParent' => strtoupper($request->nomParent),
            'PrenomParent' => strtoupper($request->prenomParent),
            'SexeParent' => $request->sexeParent,
            'TelephoneParent' => $request->telephoneParent,
            'EmailParent' => $request->emailParent,
            'ProfessionParent' => $request->professionParent,
            'AdresseParent' => $request->adresseParent,
            'MaisonParent' => $request->maisonParent,
            'Quartier' => $request->quartier,
            'Ville' => $request->ville,
            'RevenuMensuel' => $request->revenuMensuel ?: 0.00,
            'Etat' => 'A',
        ]);

        // Automatically create a user account and send invitation if email is provided
        if ($request->filled('emailParent')) {
            $email = $request->emailParent;
            $parentName = strtoupper($request->nomParent) . ' ' . strtoupper($request->prenomParent);
            $school = auth()->user()->ecole;

            $userExists = \App\Models\User::withoutGlobalScopes()
                ->where('email', $email)
                ->where('role', 'parent')
                ->exists();

            if (!$userExists) {
                $token = \Illuminate\Support\Str::random(40);
                $username = app(\App\Services\UsernameGenerator::class)->generateFromPersonName($parentName);

                \App\Models\User::create([
                    'ecole_id' => $school->id,
                    'name' => $parentName,
                    'email' => $email,
                    'username' => $username,
                    'role' => 'parent',
                    'parent_id' => $parent->IdParent,
                    'activation_token' => $token,
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(16)),
                ]);

                try {
                    $activationUrl = route('invite.accept', $token);
                    \Illuminate\Support\Facades\Mail::html("
                        <div style=\"font-family: 'Outfit', 'Helvetica Neue', Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 16px; background-color: #ffffff;\">
                            <div style=\"background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 24px; border-radius: 12px 12px 0 0; text-align: center; color: white;\">
                                <h2 style=\"margin: 0; font-size: 24px; font-weight: 800; letter-spacing: 1px;\">" . htmlspecialchars($school->name) . "</h2>
                                <p style=\"margin: 4px 0 0 0; opacity: 0.85; font-size: 13px;\">Activation de votre compte Parent</p>
                            </div>
                            <div style=\"padding: 24px; color: #334155; line-height: 1.6;\">
                                <p style=\"font-size: 16px; font-weight: 700; margin-top: 0;\">Bonjour " . htmlspecialchars($parentName) . ",</p>
                                <p>Un compte parent a été préparé pour vous sur la plateforme <strong>OptiSchool</strong> de l'établissement <strong>" . htmlspecialchars($school->name) . "</strong>.</p>
                                <p>Ce portail vous permettra de suivre en temps réel toutes les informations concernant vos enfants :</p>
                                <ul style=\"padding-left: 20px; margin: 16px 0;\">
                                    <li>Accès direct aux notes et évaluations</li>
                                    <li>Suivi des présences et absences</li>
                                    <li>Rappels et états de paiement de scolarité</li>
                                    <li>Notifications instantanées et alertes</li>
                                </ul>
                                <p><strong>Votre identifiant de connexion :</strong> " . htmlspecialchars($username) . "</p>
                                <p>Cliquez sur le bouton ci-dessous pour définir votre mot de passe et activer votre accès :</p>
                                <div style=\"text-align: center; margin: 30px 0;\">
                                    <a href=\"{$activationUrl}\" style=\"display: inline-block; padding: 14px 30px; color: white; background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); text-decoration: none; border-radius: 12px; font-weight: bold; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);\">Activer mon Espace Parent</a>
                                </div>
                                <p>Si le bouton ne fonctionne pas, vous pouvez copier et coller ce lien dans votre navigateur :<br><a href=\"{$activationUrl}\">{$activationUrl}</a></p>
                            </div>
                            <div style=\"border-top: 1px solid #f1f5f9; padding: 16px 24px; text-align: center; font-size: 12px; color: #94a3b8;\">
                                <p style=\"margin: 0;\">Ce mail vous a été envoyé automatiquement, merci de ne pas y répondre.</p>
                            </div>
                        </div>
                    ", function ($message) use ($email, $school) {
                        $message->to($email)
                            ->subject("Activation de votre compte Parent - " . $school->name);
                    });
                } catch (\Exception $e) {
                    logger('Invitation email sending failed: ' . $e->getMessage());
                }
            }
        }

        if ($request->filled('apprenant_id')) {
            DB::table('famille')->insert([
                'IdApprenant' => $request->apprenant_id,
                'IdParent' => $parent->IdParent,
                'ecole_id' => Auth::user()->ecole_id,
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'parent' => $parent
            ]);
        }

        return redirect()->back()->with('success', 'Parent et invitation de compte enregistrés avec succès.');
    }

    public function linkParent(Request $request, $id)
    {
        $request->validate([
            'parent_id' => 'required|exists:parents,IdParent',
        ]);

        $apprenant = Apprenant::findOrFail($id);
        $parentId = $request->parent_id;

        // Check if already linked in family table
        $linked = DB::table('famille')
            ->where('IdApprenant', $id)
            ->where('IdParent', $parentId)
            ->where('ecole_id', Auth::user()->ecole_id)
            ->exists();

        if ($linked) {
            return redirect()->back()->with('error', 'Ce parent est déjà lié à cet apprenant.');
        }

        DB::table('famille')->insert([
            'IdApprenant' => $id,
            'IdParent' => $parentId,
            'ecole_id' => Auth::user()->ecole_id,
        ]);

        return redirect()->back()->with('success', 'Le parent a été lié à l\'apprenant.');
    }

    public function unlinkParent($id)
    {
        // delier by famille row id
        DB::table('famille')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Le lien parent-apprenant a été supprimé.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:actif,abandon,transfert',
            'date_abandon' => 'nullable|date',
        ]);

        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $inscription = Inscription::where('IdApprenant', $id)
            ->where('AnneeScolaire', $currentYearId)
            ->firstOrFail();

        $inscription->update([
            'Etat' => $request->status,
            'DateAbandon' => $request->status === 'abandon' ? ($request->date_abandon ?: date('Y-m-d')) : null,
        ]);

        return redirect()->back()->with('success', 'Le statut de l\'inscription a été mis à jour.');
    }

    public function sendLatePaymentEmail(Request $request, $id)
    {
        $currentYearId = \App\Services\SchoolYearService::sessionYearIdOrDefault();

        $inscription = Inscription::with(['apprenant.parent', 'classe.niveau'])
            ->where('IdApprenant', $id)
            ->where('AnneeScolaire', $currentYearId)
            ->firstOrFail();

        $appr = $inscription->apprenant;
        $levelId = $inscription->classe?->IdNiveau;
        $idInsc = $inscription->IdInscription;

        $calc = \App\Models\CalculMontant::where('IdInscription', $idInsc)->first();
        if (!$calc) {
            $calc = \App\Models\CalculMontant::recalculate($idInsc);
        }
        $reste_total = $calc ? $calc->reste_total : 0.00;
        $reste_tranche = $calc ? $calc->reste_tranche : 0.00;

        // Check if there is a payment delay
        if ($reste_tranche <= 0 && $reste_total <= 0) {
            return response()->json([
                'success' => false,
                'message' => "Cet apprenant n'a aucun retard de paiement (Tranche: 0 F, Total: 0 F)."
            ], 400);
        }

        // Get parents with emails
        $parents = $appr->parent;
        $parentsWithEmail = $parents->filter(function($p) {
            return !empty($p->EmailParent) && filter_var($p->EmailParent, FILTER_VALIDATE_EMAIL);
        });

        if ($parentsWithEmail->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "Aucun parent de cet apprenant n'a une adresse email valide configurée."
            ], 400);
        }

        $sentTo = [];
        try {
            foreach ($parentsWithEmail as $parent) {
                $parentName = $parent->NomParent . ' ' . $parent->PrenomParent;
                $studentName = $appr->NomApprenant . ' ' . $appr->PrenomApprenant;
                $classeLibelle = $inscription->classe?->LibelleClasse ?? 'Non spécifiée';

                $data = [
                    'parentName' => $parentName,
                    'studentName' => $studentName,
                    'classe' => $classeLibelle,
                    'reste_tranche' => $reste_tranche,
                    'reste_total' => $reste_total,
                ];

                Mail::send([], [], function ($message) use ($parent, $data) {
                    $htmlContent = "
                    <div style=\"font-family: 'Outfit', 'Helvetica Neue', Helvetica, Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 16px; background-color: #ffffff;\">
                        <div style=\"background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 24px; border-radius: 12px 12px 0 0; text-align: center; color: white;\">
                            <h2 style=\"margin: 0; font-size: 24px; font-weight: 800; letter-spacing: 1px;\">CSP ANAGO TALONON</h2>
                            <p style=\"margin: 4px 0 0 0; opacity: 0.85; font-size: 13px;\">Rappel de Paiement de Scolarité</p>
                        </div>
                        <div style=\"padding: 24px; color: #334155; line-height: 1.6;\">
                            <p style=\"font-size: 16px; font-weight: 700; margin-top: 0;\">Bonjour " . htmlspecialchars($data['parentName']) . ",</p>
                            <p>Nous vous contactons pour vous signaler un retard de paiement des frais de scolarité concernant votre enfant <strong>" . htmlspecialchars($data['studentName']) . "</strong> inscrit en classe de <strong>" . htmlspecialchars($data['classe']) . "</strong>.</p>
                            
                            <div style=\"margin: 24px 0; padding: 20px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px;\">
                                <h4 style=\"margin-top: 0; margin-bottom: 12px; color: #1e3a8a; font-weight: 700;\">Détail du solde restant :</h4>
                                <table style=\"width: 100%; border-collapse: collapse; font-size: 14px;\">
                                    <tr style=\"border-bottom: 1px solid #e2e8f0;\">
                                        <td style=\"padding: 8px 0; color: #64748b;\">Reste sur tranche échue :</td>
                                        <td style=\"padding: 8px 0; text-align: right; font-weight: 700; color: #d97706;\">" . number_format($data['reste_tranche'], 0, ',', ' ') . " F CFA</td>
                                    </tr>
                                    <tr>
                                        <td style=\"padding: 8px 0; color: #64748b;\">Total restant dû sur l'année :</td>
                                        <td style=\"padding: 8px 0; text-align: right; font-weight: 700; color: #dc2626;\">" . number_format($data['reste_total'], 0, ',', ' ') . " F CFA</td>
                                    </tr>
                                </table>
                            </div>

                            <p>We vous prions de bien vouloir régulariser cette situation au secrétariat de l'établissement dans les plus brefs délais.</p>
                            <p style=\"margin-bottom: 0;\">Nous restons à votre entière disposition pour tout renseignement complémentaire.</p>
                        </div>
                        <div style=\"border-top: 1px solid #f1f5f9; padding: 16px 24px; text-align: center; font-size: 12px; color: #94a3b8;\">
                            <p style=\"margin: 0;\">Ceci est un message automatique, merci de ne pas y répondre directement.</p>
                            <p style=\"margin: 4px 0 0 0;\">&copy; " . date('Y') . " CSP ANAGO TALONON. Tous droits réservés.</p>
                        </div>
                    </div>";

                    $message->to($parent->EmailParent)
                        ->subject("Rappel de retard de paiement - CSP ANAGO TALONON")
                        ->html($htmlContent);
                });
                
                $sentTo[] = $parent->EmailParent;
            }

            return response()->json([
                'success' => true,
                'message' => "Email de rappel envoyé avec succès à : " . implode(', ', $sentTo)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erreur lors de l'envoi de l'email : " . $e->getMessage()
            ], 500);
        }
    }
}

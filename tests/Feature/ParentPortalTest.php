<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ParentModel;
use App\Models\Apprenant;
use App\Models\Inscription;
use App\Models\Classe;
use App\Models\Niveau;
use App\Models\Setting;
use App\Models\Ecole;
use App\Models\Cycle;
use App\Models\AnneeScolaire;
use App\Models\CalculMontant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ParentPortalTest extends TestCase
{
    /**
     * Test parent dashboard loading and correct financial details and bulletin lock status.
     */
    public function test_parent_dashboard_loads_and_verifies_financials_and_bulletin_lock()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // 1. Create School
        $school = Ecole::find(1) ?? Ecole::create([
            'id' => 1,
            'name' => 'Test School',
            'email' => 'school@test.com',
        ]);

        // 2. Ensure all preloaded tables have ecole_id = 1 so they are visible under school scope
        $tables = [
            'anneescolaire', 'apprenants', 'bulletin', 'classes', 'cours', 'cycle', 
            'depenses', 'direction', 'typesemploye', 'employes', 'famille', 'infos', 
            'inscription', 'lecon', 'moratoire', 'niveaux', 'notes', 'parents', 
            'paiement', 'presences', 'salaire', 'scolarite', 'settings', 'tranche', 
            'type_evaluation', 'typepaiement', 'typepaievalue', 'typesdepense'
        ];
        foreach ($tables as $table) {
            if (\Illuminate\Support\Facades\Schema::hasTable($table) && \Illuminate\Support\Facades\Schema::hasColumn($table, 'ecole_id')) {
                if ($table === 'typepaiement') {
                    $rows = DB::table($table)->get();
                    foreach ($rows as $row) {
                        try {
                            DB::table($table)
                                ->where('IdTypePaiement', $row->IdTypePaiement)
                                ->update(['ecole_id' => 1]);
                        } catch (\Illuminate\Database\QueryException $e) {
                            DB::table($table)
                                ->where('IdTypePaiement', $row->IdTypePaiement)
                                ->delete();
                        }
                    }
                } else {
                    DB::table($table)->update(['ecole_id' => 1]);
                }
            }
        }

        // 3. Create Parent Profile
        $parent = ParentModel::find(1);
        if (!$parent) {
            $parent = new ParentModel();
            $parent->IdParent = 1;
            $parent->NomParent = 'POLY HP';
            $parent->PrenomParent = 'TEST';
            $parent->EmailParent = 'parent1_test@excellence.com';
            $parent->TelephoneParent = '12345678';
            $parent->ecole_id = $school->id;
            $parent->save();
        }

        // 4. Create Parent User
        $user = User::where('username', 'parent1')->first();
        if (!$user) {
            $user = new User();
            $user->ecole_id = $school->id;
            $user->name = 'POLY HP TEST';
            $user->email = 'parent1_test@excellence.com';
            $user->username = 'parent1';
            $user->password = Hash::make('password');
            $user->role = 'parent';
            $user->parent_id = $parent->IdParent;
            $user->save();
        }

        // 5. Create Active Year and Settings
        $annee = AnneeScolaire::first() ?? AnneeScolaire::create([
            'libelle' => '2025-2026',
            'DateDebut' => '2025-09-01',
            'DateFin' => '2026-06-30',
        ]);
        $setting = Setting::first() ?? Setting::create([
            'currentY' => $annee->libelle,
        ]);

        // 6. Create Level and Class (if not loaded)
        $cycle = Cycle::first() ?? Cycle::create([
            'cycle' => 'PRIMAIRE',
        ]);
        $niveau = Niveau::first() ?? Niveau::create([
            'Code' => 'CI',
            'Libelle' => 'Cours Initial',
            'idcycle' => $cycle->idcycle,
            'actif' => 1,
        ]);
        $classe = Classe::first() ?? Classe::create([
            'LibelleClasse' => 'CI A',
            'IdNiveau' => $niveau->IdNiveau,
        ]);

        // 7. Create Student (Apprenant) and Inscription
        $apprenant = Apprenant::first() ?? Apprenant::create([
            'NomApprenant' => 'Student',
            'PrenomApprenant' => 'Test',
            'SexeApprenant' => 'M',
            'DateNaisApprenant' => '2015-05-15',
        ]);

        $inscription = Inscription::where('IdApprenant', $apprenant->IdApprenant)->first() ?? Inscription::create([
            'IdApprenant' => $apprenant->IdApprenant,
            'AnneeScolaire' => $annee->IdAnneeScolaire,
            'IdClasse' => $classe->IdClasse,
            'Etat' => 'actif',
        ]);

        // 8. Link Student to Parent in Familie table
        $familleExists = DB::table('famille')
            ->where('IdApprenant', $apprenant->IdApprenant)
            ->where('IdParent', $parent->IdParent)
            ->exists();
        if (!$familleExists) {
            DB::table('famille')->insert([
                'IdApprenant' => $apprenant->IdApprenant,
                'IdParent' => $parent->IdParent,
            ]);
        }

        // 9. Create CalculMontant records
        $calc = CalculMontant::where('IdInscription', $inscription->IdInscription)->first();
        if (!$calc) {
            CalculMontant::create([
                'IdInscription' => $inscription->IdInscription,
                'reste_total' => 0.00,
                'reste_tranche' => 0.00,
                'ecole_id' => $school->id,
            ]);
        }

        // Act: Log in as the parent user and access the dashboard
        $response = $this->actingAs($user)
            ->get('/dashboard');

        // Assert: Access is successful (200 OK)
        $response->assertStatus(200);

        // Assert: Correct view and variables passed
        $response->assertViewIs('welcome');
        $response->assertViewHas('childrenData');

        $childrenData = $response->viewData('childrenData');
        $this->assertNotEmpty($childrenData, "Parent should have children linked.");

        // Check each child's data for calculated financial properties
        foreach ($childrenData as $data) {
            $this->assertArrayHasKey('reste_total', $data);
            $this->assertArrayHasKey('reste_tranche', $data);
            $this->assertArrayHasKey('tranchesStatus', $data);
            $this->assertArrayHasKey('subjects', $data);
            $this->assertArrayHasKey('rank', $data);

            // Assert that the HTML contains the proper bulletin badge lock/unlock
            if ($data['reste_total'] <= 0) {
                $response->assertSee('Imprimer le Bulletin');
            } else {
                $response->assertSee('Bulletin Bloqué (Scolarité non soldée)');
            }
        }
    }
}

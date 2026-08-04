<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Classe;
use App\Models\Niveau;
use App\Models\Cours;
use App\Models\Lecon;
use App\Models\Apprenant;
use App\Models\Inscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LearnerAndLessonTest extends TestCase
{
    use DatabaseTransactions;

    public function test_learner_age_validation()
    {
        // 1. Authenticate an admin user
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found to run the test.');
        }
        $this->actingAs($admin);

        // Get a valid class
        $classe = Classe::first();
        if (!$classe) {
            $this->markTestSkipped('No class found to run learner registration test.');
        }

        // Clean up any old test data from previous incomplete runs
        $apprs = Apprenant::where('NomApprenant', 'TESTAGE')->get();
        foreach ($apprs as $appr) {
            DB::table('famille')->where('IdApprenant', $appr->IdApprenant)->delete();
            Inscription::where('IdApprenant', $appr->IdApprenant)->delete();
            $appr->delete();
        }

        // Test case A: Age < 3 years (e.g. 2 years ago) -> Should fail
        $underageDate = date('Y-m-d', strtotime('-2 years'));
        $response = $this->post(route('apprenants.store'), [
            'nomApprenant' => 'TESTAGE',
            'prenomApprenant' => 'UNDERAGE',
            'sexeApprenant' => 'M',
            'classeApprenant' => $classe->IdClasse,
            'dateNaisApprenant' => $underageDate,
        ]);
        $response->assertSessionHas('error', "L'apprenant doit avoir au moins 3 ans.");

        // Test case B: Age >= 3 years (e.g. 4 years ago) -> Should succeed
        $validAgeDate = date('Y-m-d', strtotime('-4 years'));
        $response = $this->post(route('apprenants.store'), [
            'nomApprenant' => 'TESTAGE',
            'prenomApprenant' => 'VALIDAGE',
            'sexeApprenant' => 'M',
            'classeApprenant' => $classe->IdClasse,
            'dateNaisApprenant' => $validAgeDate,
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');
    }

    public function test_lesson_default_coefficient()
    {
        // 1. Authenticate an admin user
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found to run the test.');
        }
        $this->actingAs($admin);

        // Get or create Niveau
        $niveau = Niveau::firstOrCreate(
            ['Code' => 'TESTNIV2'],
            ['Libelle' => 'Test Niveau 2', 'idcycle' => 1, 'actif' => 0]
        );

        // Create a unique course
        $cours = Cours::create([
            'libellecours' => 'Maths Test ' . uniqid(),
        ]);

        // Post to storeLecon without coef -> Should default to 1
        $response = $this->post(route('lessons.store-lecon'), [
            'id_niveau' => $niveau->IdNiveau,
            'idcours' => $cours->idcours,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('lecon', [
            'id_niveau' => $niveau->IdNiveau,
            'idcours' => $cours->idcours,
            'coef' => 1.0,
        ]);
    }
}

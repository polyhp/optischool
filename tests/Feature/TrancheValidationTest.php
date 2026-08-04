<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Niveau;
use App\Models\MontantFrais;
use App\Models\Tranche;
use App\Services\SchoolYearService;
use Tests\TestCase;

class TrancheValidationTest extends TestCase
{
    public function test_tranche_creation_validations()
    {
        // 1. Authenticate an admin user
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found to run the test.');
        }

        $this->actingAs($admin);

        // 2. Create or find a test Niveau
        $niveau = Niveau::firstOrCreate(
            ['Code' => 'TESTNIV'],
            ['Libelle' => 'Test Niveau', 'idcycle' => 1, 'actif' => 0]
        );

        $currentYearId = SchoolYearService::sessionYearIdOrDefault();

        // Clean up previous runs
        Tranche::where('IdNiveau', $niveau->IdNiveau)->where('IdAnneeScolaire', $currentYearId)->delete();
        MontantFrais::where('IdNiveau', $niveau->IdNiveau)->where('IdAnneeScolaire', $currentYearId)->delete();

        // Test Case A: Try creating tranche when no scolarité is configured
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 5000,
            'date_limite' => '2026-09-01'
        ]);
        $response->assertSessionHasErrors(['montant']);

        // Test Case B: Configure scolarité to 100000
        MontantFrais::create([
            'IdAnneeScolaire' => $currentYearId,
            'IdNiveau' => $niveau->IdNiveau,
            'IdTypePaiement' => 1, // SCOLARITE
            'Montant' => 100000
        ]);

        // Test Case C: Create 1st tranche (40000) -> Should succeed
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 40000,
            'date_limite' => '2026-09-01'
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tranche', [
            'IdNiveau' => $niveau->IdNiveau,
            'MontantTranche' => 40000
        ]);

        // Test Case D: Create 2nd tranche (70000) -> Should fail because sum exceeds 100000
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 70000,
            'date_limite' => '2026-10-01'
        ]);
        $response->assertSessionHasErrors(['montant']);

        // Test Case E: Create 2nd tranche (30000) -> Should succeed
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 30000,
            'date_limite' => '2026-10-01'
        ]);
        $response->assertSessionHasNoErrors();

        // Test Case F: Create 3rd tranche (20000) -> Should fail because sum (40000+30000+20000 = 90000) != 100000
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 20000,
            'date_limite' => '2026-11-01'
        ]);
        $response->assertSessionHasErrors(['montant']);

        // Test Case G: Create 3rd tranche (30000) -> Should succeed since 40000+30000+30000 = 100000
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 30000,
            'date_limite' => '2026-11-01'
        ]);
        $response->assertSessionHasNoErrors();

        // Test Case H: Create 4th tranche -> Should fail since limit is 3
        $response = $this->post(route('settings.store-tranche'), [
            'niveau_id' => $niveau->IdNiveau,
            'montant' => 1000,
            'date_limite' => '2026-12-01'
        ]);
        $response->assertSessionHasErrors(['montant']);

        // Clean up
        Tranche::where('IdNiveau', $niveau->IdNiveau)->where('IdAnneeScolaire', $currentYearId)->delete();
        MontantFrais::where('IdNiveau', $niveau->IdNiveau)->where('IdAnneeScolaire', $currentYearId)->delete();
        $niveau->delete();
    }
}

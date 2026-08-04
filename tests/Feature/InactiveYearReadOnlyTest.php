<?php

namespace Tests\Feature;

use App\Models\AnneeScolaire;
use App\Models\Setting;
use App\Models\User;
use App\Services\SchoolYearService;
use Tests\TestCase;

class InactiveYearReadOnlyTest extends TestCase
{
    public function test_mutations_blocked_when_viewing_inactive_year(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        $annees = AnneeScolaire::where('ecole_id', $admin->ecole_id)->orderBy('IdAnneeScolaire')->get();
        if ($annees->count() < 2) {
            $this->markTestSkipped('Need at least two school years for this test.');
        }

        $active = $annees->first();
        $other = $annees->last();

        Setting::updateOrCreate(
            ['ecole_id' => $admin->ecole_id],
            ['currentY' => $active->libelle]
        );

        $this->actingAs($admin)
            ->withSession(['active_annee_id' => $other->IdAnneeScolaire])
            ->post(route('apprenants.store'), [
                'nom' => 'Test',
                'prenom' => 'Readonly',
                'sexe' => 'M',
                'date_naissance' => '2015-01-01',
                'classe_id' => 1,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertTrue(SchoolYearService::isViewingInactiveYear());
    }

    public function test_can_define_viewed_year_as_active(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found.');
        }

        $annee = AnneeScolaire::where('ecole_id', $admin->ecole_id)->first();
        if (!$annee) {
            $this->markTestSkipped('No school year found.');
        }

        $this->actingAs($admin)
            ->withSession(['active_annee_id' => $annee->IdAnneeScolaire])
            ->post(route('settings.update-active-year'), [
                'currentYear' => $annee->IdAnneeScolaire,
            ])
            ->assertRedirect(route('settings.index'))
            ->assertSessionHas('success');

        $setting = Setting::where('ecole_id', $admin->ecole_id)->first();
        $this->assertSame($annee->libelle, $setting->getAttributes()['currentY']);
    }

    public function test_non_admin_cannot_define_active_year(): void
    {
        $user = User::where('role', '!=', 'admin')->whereNotNull('ecole_id')->first();
        if (!$user) {
            $this->markTestSkipped('No non-admin user found.');
        }

        $annee = AnneeScolaire::where('ecole_id', $user->ecole_id)->first();
        if (!$annee) {
            $this->markTestSkipped('No school year found.');
        }

        $this->actingAs($user)
            ->post(route('settings.update-active-year'), [
                'currentYear' => $annee->IdAnneeScolaire,
            ])
            ->assertForbidden();
    }
}

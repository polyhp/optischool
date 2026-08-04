<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ParentModel;
use App\Models\Ecole;
use App\Services\UsernameGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ParentInvitationTest extends TestCase
{
    /**
     * Test parent creation and setup invitation flow.
     */
    public function test_parent_creation_generates_activation_token_and_activation_process()
    {
        auth()->logout();
        Mail::fake();

        User::where('email', 'invitedparent@test.com')->delete();
        ParentModel::where('EmailParent', 'invitedparent@test.com')->delete();

        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $token = 'test_parent_activation_token_12345';
        $parentName = 'TESTPARENT INVITED';
        $username = (new UsernameGenerator())->generateFromPersonName($parentName);

        $parent = ParentModel::create([
            'NomParent' => 'TESTPARENT',
            'PrenomParent' => 'INVITED',
            'EmailParent' => 'invitedparent@test.com',
            'TelephoneParent' => '0197000000',
            'ecole_id' => $school->id
        ]);

        $user = User::create([
            'ecole_id' => $school->id,
            'name' => $parentName,
            'email' => 'invitedparent@test.com',
            'username' => $username,
            'role' => 'parent',
            'parent_id' => $parent->IdParent,
            'activation_token' => $token,
            'password' => Hash::make('temp_pass')
        ]);

        $response = $this->get("/invite/accept/{$token}");
        $response->assertStatus(200);
        $response->assertViewIs('invite_setup');
        $response->assertSee('Activer votre Compte');
        $response->assertSee($username);

        $postResponse = $this->post("/invite/accept/{$token}", [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'tel' => '0198765432',
            'sexe' => 'M',
            'adresse' => 'Cotonou, Bénin'
        ]);

        $postResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNull($user->activation_token, "Activation token should be cleared.");
        $this->assertEquals($username, $user->username, "Username should remain the auto-generated value.");
        $this->assertMatchesRegularExpression('/^testparentinvited\d{3}$/', $user->username);
        $this->assertTrue(Hash::check('newpassword123', $user->password), "Password should be updated.");

        $parent->refresh();
        $this->assertEquals('0198765432', $parent->TelephoneParent);
        $this->assertEquals('M', $parent->SexeParent);
        $this->assertEquals('Cotonou, Bénin', $parent->AdresseParent);
    }
}

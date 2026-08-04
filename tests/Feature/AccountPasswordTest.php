<?php

namespace Tests\Feature;

use App\Models\Ecole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountPasswordTest extends TestCase
{
    protected function tearDown(): void
    {
        User::whereIn('email', ['account-user@example.com', 'account-user2@example.com'])->delete();
        parent::tearDown();
    }

    public function test_authenticated_user_can_update_password_from_account_page(): void
    {
        User::where('email', 'account-user@example.com')->delete();

        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Account User',
            'email' => 'account-user@example.com',
            'username' => 'accountuser321',
            'password' => Hash::make('currentpass'),
            'role' => 'admin',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('account.index'));
        $response->assertStatus(200);
        $response->assertSee('accountuser321');
        $response->assertSee('Modifier le mot de passe');

        $updateResponse = $this->post(route('account.password.update'), [
            'current_password' => 'currentpass',
            'password' => 'newsecurepass',
            'password_confirmation' => 'newsecurepass',
        ]);

        $updateResponse->assertRedirect(route('account.index'));
        $updateResponse->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('newsecurepass', $user->password));
    }

    public function test_password_update_fails_with_wrong_current_password(): void
    {
        User::where('email', 'account-user2@example.com')->delete();

        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Account User 2',
            'email' => 'account-user2@example.com',
            'username' => 'accountuser654',
            'password' => Hash::make('currentpass'),
            'role' => 'parent',
        ]);

        $this->actingAs($user);

        $response = $this->post(route('account.password.update'), [
            'current_password' => 'wrongpass',
            'password' => 'newsecurepass',
            'password_confirmation' => 'newsecurepass',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('current_password');

        $user->refresh();
        $this->assertTrue(Hash::check('currentpass', $user->password));
    }
}

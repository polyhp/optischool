<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ecole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    protected function cleanUp(): void
    {
        User::where('email', 'user@example.com')->delete();
        User::where('email', 'multi@example.com')->delete();
        DB::table('password_reset_tokens')->whereIn('email', ['user@example.com', 'multi@example.com'])->delete();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->cleanUp();
    }

    protected function tearDown(): void
    {
        $this->cleanUp();
        parent::tearDown();
    }

    public function test_forgot_password_page_loads(): void
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(200);
        $response->assertSee('Identifiant ou mot de passe oublié');
    }

    public function test_lookup_fails_for_invalid_email(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'nonexistent@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
    }

    public function test_lookup_shows_accounts_for_valid_email(): void
    {
        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        User::create([
            'ecole_id' => $school->id,
            'name' => 'Test User',
            'email' => 'user@example.com',
            'username' => 'testuser123',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
        ]);

        $response = $this->post('/forgot-password', [
            'email' => 'user@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Sélectionnez votre compte');
        $response->assertSee('testuser123');
    }

    public function test_lookup_shows_multiple_accounts_with_same_email(): void
    {
        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        User::create([
            'ecole_id' => $school->id,
            'name' => 'Parent User',
            'email' => 'multi@example.com',
            'username' => 'parentuser111',
            'password' => Hash::make('oldpassword'),
            'role' => 'parent',
        ]);
        User::create([
            'ecole_id' => $school->id,
            'name' => 'Employee User',
            'email' => 'multi@example.com',
            'username' => 'employeuser222',
            'password' => Hash::make('oldpassword'),
            'role' => 'employe',
        ]);

        $response = $this->post('/forgot-password', [
            'email' => 'multi@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertSee('parentuser111');
        $response->assertSee('employeuser222');
    }

    public function test_send_otp_succeeds_for_selected_account(): void
    {
        Mail::fake();

        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Test User',
            'email' => 'user@example.com',
            'username' => 'testuser456',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
        ]);

        $response = $this->post('/forgot-password/send-otp', [
            'email' => 'user@example.com',
            'user_id' => $user->id,
        ]);

        $response->assertRedirect(route('password.reset', [
            'email' => 'user@example.com',
            'user_id' => $user->id,
        ]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('password_reset_tokens', [
            'user_id' => $user->id,
            'email' => 'user@example.com',
        ]);
    }

    public function test_reset_password_page_loads(): void
    {
        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Test User',
            'email' => 'user@example.com',
            'username' => 'testuser789',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
        ]);

        $response = $this->get('/reset-password?email=user@example.com&user_id=' . $user->id);
        $response->assertStatus(200);
        $response->assertSee('Nouveau mot de passe');
        $response->assertSee('testuser789');
    }

    public function test_reset_password_succeeds_with_correct_otp(): void
    {
        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Test User',
            'email' => 'user@example.com',
            'username' => 'testuser000',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
        ]);

        DB::table('password_reset_tokens')->insert([
            'user_id' => $user->id,
            'email' => 'user@example.com',
            'token' => '123456',
            'created_at' => now(),
        ]);

        $response = $this->post('/reset-password', [
            'email' => 'user@example.com',
            'user_id' => $user->id,
            'otp' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('password_reset_tokens', [
            'user_id' => $user->id,
        ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_reset_password_fails_with_incorrect_otp(): void
    {
        $school = Ecole::first() ?? Ecole::create(['name' => 'Test School', 'email' => 'school@test.com']);
        $user = User::create([
            'ecole_id' => $school->id,
            'name' => 'Test User',
            'email' => 'user@example.com',
            'username' => 'testuser999',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
        ]);

        DB::table('password_reset_tokens')->insert([
            'user_id' => $user->id,
            'email' => 'user@example.com',
            'token' => '123456',
            'created_at' => now(),
        ]);

        $response = $this->post('/reset-password', [
            'email' => 'user@example.com',
            'user_id' => $user->id,
            'otp' => '654321',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('otp');

        $user->refresh();
        $this->assertTrue(Hash::check('oldpassword', $user->password));
    }
}

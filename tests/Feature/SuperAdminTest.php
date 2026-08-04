<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ecole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed default super-admin
        User::create([
            'name' => 'Root Super-Admin',
            'email' => 'superadmin@opticlass.com',
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'super-admin',
            'is_active' => true,
            'ecole_id' => null,
        ]);
    }

    /**
     * Test login with default superadmin credentials.
     */
    public function test_super_admin_can_login_with_default_credentials()
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin',
        ]);

        $response->assertRedirect('/super-admin/dashboard');
    }

    /**
     * Test super admin can access super admin dashboard.
     */
    public function test_super_admin_can_access_dashboard()
    {
        $superAdmin = User::where('role', 'super-admin')->first();

        $response = $this->actingAs($superAdmin)
            ->get('/super-admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Tableau de Bord SaaS');
    }

    /**
     * Test normal user cannot access super admin dashboard.
     */
    public function test_normal_user_cannot_access_super_admin_dashboard()
    {
        // Create an school first
        $school = Ecole::create([
            'name' => 'Test School',
            'email' => 'school@test.com',
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'Standard User',
            'email' => 'user@test.com',
            'username' => 'user123',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'ecole_id' => $school->id,
        ]);

        $response = $this->actingAs($user)
            ->get('/super-admin/dashboard');

        // Should return forbidden or redirect
        $response->assertStatus(403);
    }

    /**
     * Test suspended user is blocked.
     */
    public function test_suspended_user_cannot_login()
    {
        $superAdmin = User::where('role', 'super-admin')->first();
        $superAdmin->update(['is_active' => false]);

        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin',
        ]);

        $response->assertSessionHas('error', 'Votre compte a été suspendu par l\'administrateur.');
    }
}

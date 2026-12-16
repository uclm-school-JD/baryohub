<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_resident_sees_own_dashboard_and_cannot_access_privileged_dashboards(): void
    {
        $resident = User::factory()->create();
        $this->actingAs($resident)->get(route('dashboard'))->assertOk()->assertSeeText('Resident dashboard');
        $this->get(route('staff.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_staff_login_redirects_to_staff_dashboard(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $this->post('/login', ['email' => $staff->email, 'password' => 'password'])
            ->assertRedirect(route('staff.dashboard'));
        $this->get(route('staff.dashboard'))->assertOk()->assertSeeText('Staff dashboard');
        $this->get(route('dashboard'))->assertRedirect(route('staff.dashboard'));
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSeeText('Administrator dashboard');
        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('staff.dashboard'))->assertForbidden();
        $this->get(route('office.requests.index'))->assertOk();
    }

    public function test_unverified_staff_can_access_their_role_dashboard(): void
    {
        $staff = User::factory()->unverified()->create(['role' => User::ROLE_STAFF]);
        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk()->assertSeeText('Staff dashboard');
    }

    public function test_guests_must_sign_in(): void
    {
        foreach (['dashboard', 'staff.dashboard', 'admin.dashboard'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_public_registration_does_not_allow_role_escalation(): void
    {
        $this->post('/register', [
            'name' => 'Test Resident',
            'email' => 'role-check@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'role-check@example.test', 'role' => User::ROLE_RESIDENT, 'approval_status' => 'pending']);
    }
}

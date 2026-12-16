<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_admin_is_verified_approved_and_password_is_hashed(): void
    {
        $password = 'Example-test-password-123!';
        $this->artisan('baryohub:create-admin')
            ->expectsQuestion('Administrator name', 'Test Administrator')
            ->expectsQuestion('Administrator email', 'new-admin@example.test')
            ->expectsQuestion('Choose a strong password (at least 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->expectsConfirmation('Create this verified administrator in the configured MySQL database?', 'yes')
            ->assertExitCode(0);

        $user = User::query()->where('email', 'new-admin@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertSame('approved', $user->approval_status);
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));

        $this->post('/login', ['email' => $user->email, 'password' => $password])
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_duplicate_admin_creation_does_not_overwrite_an_account(): void
    {
        $user = User::factory()->create();
        $this->artisan('baryohub:create-admin')
            ->expectsQuestion('Administrator name', 'Another name')
            ->expectsQuestion('Administrator email', $user->email)
            ->assertExitCode(1);
        $this->assertSame(User::ROLE_RESIDENT, $user->fresh()->role);
        $this->assertSame($user->password, $user->fresh()->password);
    }

    public function test_controlled_existing_account_can_be_promoted_and_verified(): void
    {
        $user = User::factory()->unverified()->create(['approval_status' => 'pending']);
        $this->artisan('baryohub:grant-admin', ['email' => $user->email, '--verify' => true])
            ->expectsConfirmation('Confirm you control this account and authorize marking its email verified?', 'yes')
            ->assertExitCode(0);
        $fresh = $user->fresh();
        $this->assertSame(User::ROLE_ADMIN, $fresh->role);
        $this->assertSame('approved', $fresh->approval_status);
        $this->assertTrue($fresh->hasVerifiedEmail());
        $this->assertSame($user->password, $fresh->password);
    }

    public function test_declining_verification_leaves_existing_account_unchanged(): void
    {
        $user = User::factory()->unverified()->create();
        $this->artisan('baryohub:grant-admin', ['email' => $user->email, '--verify' => true])
            ->expectsConfirmation('Confirm you control this account and authorize marking its email verified?', 'no')
            ->assertExitCode(1);
        $this->assertSame(User::ROLE_RESIDENT, $user->fresh()->role);
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}

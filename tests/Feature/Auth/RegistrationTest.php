<?php

namespace Tests\Feature\Auth;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'resident', 'approval_status' => 'pending']);
        $response->assertRedirect(route('dashboard', absolute: false));
        Notification::assertNotSentTo(auth()->user(), VerifyEmail::class);
        $this->assertNull(auth()->user()->fresh()->email_verified_at);
        $this->get('/dashboard')->assertOk()->assertSeeText('Resident dashboard');
    }
}

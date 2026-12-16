<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Enums\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_verification_page_redirects_to_dashboard(): void
    {
        $user=User::factory()->unverified()->create();
        $this->actingAs($user)->get('/verify-email')->assertRedirect(route('dashboard'));
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_resident_can_access_dashboard_services_and_profile(): void
    {
        $user=User::factory()->unverified()->create();
        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSeeText('Resident dashboard')->assertDontSeeText('Email verified');
        $this->get(route('resident-services.index'))->assertOk();
        $this->get(route('profile.edit'))->assertOk()->assertDontSeeText('Your email address is unverified.');
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_pending_unverified_resident_still_requires_admin_approval(): void
    {
        $user=User::factory()->unverified()->create(['approval_status'=>'pending']);
        $this->actingAs($user)->post(route('requests.store'),['type'=>DocumentType::BarangayClearance->value,'purpose'=>'Demo'])->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_approved_unverified_resident_can_submit_documents(): void
    {
        $user=User::factory()->unverified()->create(['approval_status'=>'approved']);
        $this->actingAs($user)->post(route('requests.store'),['type'=>DocumentType::BarangayClearance->value,'purpose'=>'Demo'])->assertRedirect(route('requests.index'));
        $this->assertDatabaseHas('document_requests',['user_id'=>$user->id,'purpose'=>'Demo']);
        $this->assertNull($user->fresh()->email_verified_at);
    }
}

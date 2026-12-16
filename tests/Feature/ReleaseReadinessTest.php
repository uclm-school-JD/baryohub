<?php
namespace Tests\Feature;
use App\Models\User;
use App\Enums\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;
class ReleaseReadinessTest extends TestCase {
    use RefreshDatabase;
    public function test_staff_lifecycle_and_audit(): void {
        Notification::fake();
        $admin=User::factory()->create(['role'=>User::ROLE_ADMIN]);
        $this->actingAs($admin)->post(route('admin.staff.store'),['name'=>'Demo Staff','email'=>'staff@example.test'])->assertRedirect()->assertSessionHasNoErrors();
        $staff=User::where('email','staff@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_STAFF,$staff->role);
        $this->post(route('admin.staff.reset',$staff))->assertRedirect()->assertSessionHasNoErrors();
        Notification::assertSentTo($staff,ResetPassword::class);
        $this->patch(route('admin.staff.active',$staff),['is_active'=>false])->assertRedirect();
        $this->assertDatabaseHas('users',['id'=>$staff->id,'is_active'=>false]);
        $this->actingAs($staff->fresh())->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->actingAs($admin)->patch(route('admin.staff.active',$staff),['is_active'=>true])->assertRedirect();
        $this->assertDatabaseHas('users',['id'=>$staff->id,'is_active'=>true]);
        $this->get(route('capstone.admin.audit',['from'=>now()->toDateString(),'to'=>now()->toDateString()]))->assertOk()->assertSee('staff.disabled');
        $this->get(route('capstone.admin.released'))->assertOk()->assertDownload('baryohub-released-documents.csv');
    }
    public function test_pending_resident_cannot_submit_document_but_can_complete_profile(): void {
        $resident=User::factory()->create(['approval_status'=>'pending']);
        $this->actingAs($resident)->post(route('requests.store'),['type'=>DocumentType::BarangayClearance->value,'purpose'=>'Test'])->assertForbidden();
        $this->post(route('resident-services.profile'),['birth_date'=>'2000-01-01','sex'=>'Male','civil_status'=>'Single','barangay'=>'Lahug','address'=>'Sample','contact_no'=>'09123456789','postal_code'=>'6000','occupation'=>'Student'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('resident_profiles',['user_id'=>$resident->id,'postal_code'=>'6000']);
        $this->get(route('capstone.admin.audit'))->assertForbidden();
    }
    public function test_disabled_staff_cannot_log_in(): void {
        $staff=User::factory()->create(['role'=>User::ROLE_STAFF,'is_active'=>false]);
        $this->post(route('login'),['email'=>$staff->email,'password'=>'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}

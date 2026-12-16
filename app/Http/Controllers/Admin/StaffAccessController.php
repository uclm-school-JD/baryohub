<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffAccessController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:255']]);
        $search = $filters['q'] ?? '';

        $users = User::query()
            ->whereIn('role', [User::ROLE_RESIDENT, User::ROLE_STAFF])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.staff.index', compact('users', 'search'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in([User::ROLE_RESIDENT, User::ROLE_STAFF])],
        ]);

        abort_unless(in_array($user->role, [User::ROLE_RESIDENT, User::ROLE_STAFF], true), 404);
        $updated = User::query()
            ->whereKey($user->getKey())
            ->whereIn('role', [User::ROLE_RESIDENT, User::ROLE_STAFF])
            ->update(['role' => $validated['role']]);

        abort_if($updated === 0 && $user->fresh()?->role !== $validated['role'], 404);

        if ($user->role !== $validated['role']) AuditLog::record($request->user()->id,'staff.role.'.$validated['role'],'user:'.$user->id);
        return back()->with('status', $validated['role'] === User::ROLE_STAFF
            ? __('Staff access granted.')
            : __('Staff access revoked.'));
    }

    public function store(Request $request): RedirectResponse {
        $data=$request->validate(['name'=>['required','string','max:255'],'email'=>['required','email','lowercase','max:255','unique:users,email']]);
        DB::transaction(function() use($request,$data){
            $staff=new User([...$data,'password'=>Str::random(48)]);
            $staff->role=User::ROLE_STAFF;
            $staff->approval_status='approved';
            $staff->save();
            AuditLog::record($request->user()->id,'staff.created','user:'.$staff->id);
        });
        return back()->with('status','Staff account created. Send a password setup link below; email verification is required.');
    }
    public function active(Request $request, User $user): RedirectResponse {
        abort_unless($user->role===User::ROLE_STAFF,404);
        $data=$request->validate(['is_active'=>['required','boolean']]);
        DB::transaction(function() use($request,$user,$data){
            $staff=User::query()->whereKey($user->id)->where('role',User::ROLE_STAFF)->lockForUpdate()->firstOrFail();
            $staff->is_active=(bool)$data['is_active'];
            if(!$staff->is_active) $staff->remember_token=Str::random(60);
            $staff->save();
            if(!$staff->is_active && config('session.driver')==='database') {
                DB::connection(config('session.connection'))->table(config('session.table','sessions'))->where('user_id',$staff->id)->delete();
            }
            AuditLog::record($request->user()->id,$staff->is_active?'staff.enabled':'staff.disabled','user:'.$staff->id);
        });
        return back()->with('status','Staff account status updated.');
    }
    public function reset(Request $request, User $user): RedirectResponse {
        abort_unless($user->role===User::ROLE_STAFF && $user->is_active,404);
        $result=Password::sendResetLink(['email'=>$user->email]);
        if($result!==Password::RESET_LINK_SENT) return back()->withErrors(['email'=>__($result)]);
        AuditLog::record($request->user()->id,'staff.reset_link_sent','user:'.$user->id);
        return back()->with('status','Password setup/reset link sent.');
    }
}

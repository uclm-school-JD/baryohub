<?php

namespace App\Http\Controllers;

use App\Enums\DocumentRequestStatus;
use App\Models\DocumentRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->dashboardRoute() !== 'dashboard') {
            return redirect()->route($user->dashboardRoute());
        }
        abort_unless($user->role === User::ROLE_RESIDENT, 403);

        $requests = $user->documentRequests();

        return view('dashboard', [
            'pendingRequests' => (clone $requests)->where('status', DocumentRequestStatus::Pending->value)->count(),
            'readyRequests' => (clone $requests)->where('status', DocumentRequestStatus::ReadyForPickup->value)->count(),
            'unreadNotices' => DB::table('service_notifications')->where('user_id', $user->id)->whereNull('read_at')->count(),
            'hasProfile' => DB::table('resident_profiles')->where('user_id', $user->id)->exists(),
        ]);
    }

    public function staff(): View
    {
        return view('dashboards.staff', [
            'counts' => $this->requestCounts(),
            'recentRequests' => DocumentRequest::query()->latest('id')->limit(5)->get(['id', 'reference', 'type', 'status']),
        ]);
    }

    public function admin(): View
    {
        $counts = $this->requestCounts();

        return view('dashboards.admin', [
            'stats' => [
                'Registered residents' => User::query()->where('role', User::ROLE_RESIDENT)->count(),
                'Pending approvals' => User::query()->where('role', User::ROLE_RESIDENT)->where('approval_status', 'pending')->count(),
                'Barangay staff' => User::query()->where('role', User::ROLE_STAFF)->count(),
                'Pending requests' => $counts['pending'],
                'Released documents' => $counts['released'],
                'Open incidents' => DB::table('incident_reports')->where('status', '!=', 'resolved')->count(),
            ],
            'counts' => $counts,
        ]);
    }

    private function requestCounts(): array
    {
        $totals = DB::table('document_requests')->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $counts = [];
        foreach (DocumentRequestStatus::cases() as $status) {
            $counts[$status->value] = (int) ($totals[$status->value] ?? 0);
        }

        return $counts;
    }
}

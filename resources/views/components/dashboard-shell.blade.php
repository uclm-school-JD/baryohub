@props(['role', 'title', 'description'])
<div class="bh-role-shell">
    <aside class="bh-role-sidebar" aria-label="Dashboard navigation">
        <p class="bh-role-eyebrow">BARYOHUB WORKSPACE</p>
        <div class="bh-role-identity"><span class="bh-role-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span><div><strong class="break-words">{{ auth()->user()->name }}</strong><small>{{ $role }}</small></div></div>
        <nav aria-label="Role navigation" class="bh-role-nav">
            <a href="{{ route(auth()->user()->dashboardRoute()) }}" aria-current="page" class="bh-role-active"><span aria-hidden="true">▦</span> Overview</a>
            @if (auth()->user()->role === \App\Models\User::ROLE_RESIDENT)
                <a href="{{ route('requests.index') }}#new-request"><span aria-hidden="true">▤</span> Request documents</a>
                <a href="{{ route('requests.index') }}#request-history"><span aria-hidden="true">↗</span> Track requests</a>
                <a href="{{ route('resident-services.index') }}#personal-data"><span aria-hidden="true">◎</span> Personal data sheet</a>
                <a href="{{ route('resident-services.index') }}#incidents"><span aria-hidden="true">!</span> Incident reporting</a>
                <a href="{{ route('resident-services.index') }}#notifications"><span aria-hidden="true">◉</span> Notifications</a>
                <a href="{{ route('barangay-updates.index') }}"><span aria-hidden="true">◇</span> Announcements</a>
            @endif
            @can('process-document-requests')
                <a href="{{ route('office.requests.index') }}"><span aria-hidden="true">▤</span> Document queue</a>
            @endcan
            @can('manage-staff-access')
                <a href="{{ route('capstone.admin.index') }}#residents"><span aria-hidden="true">◎</span> Residents & approvals</a>
                <a href="{{ route('admin.staff.index') }}"><span aria-hidden="true">◉</span> Staff management</a>
                <a href="{{ route('capstone.admin.index') }}#officials"><span aria-hidden="true">◇</span> Barangay officials</a>
                <a href="{{ route('capstone.admin.index') }}#incidents"><span aria-hidden="true">!</span> Incident records</a>
                <a href="{{ route('admin.barangay-updates.index') }}"><span aria-hidden="true">▤</span> Announcements</a>
                <a href="{{ route('capstone.admin.index') }}#reports"><span aria-hidden="true">↗</span> Analytics & reports</a>
            @endcan
            <a href="{{ route('profile.edit') }}"><span aria-hidden="true">⚙</span> Account settings</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="bh-role-logout">@csrf
            <button type="submit">Sign out <span aria-hidden="true">→</span></button>
        </form>
    </aside>
    <div class="bh-role-content">
        <div class="bh-role-heading"><div><p class="bh-role-eyebrow">{{ $role }} portal</p><h1>{{ $title }}</h1><p>{{ $description }}</p></div><span class="bh-role-verified">✓ Email verified</span></div>
        {{ $slot }}
    </div>
</div>

<x-app-layout>
    <x-dashboard-shell role="Administrator" title="Administrator dashboard" description="Monitor barangay operations, residents and services.">
        <section class="bh-role-hero bh-hero">
            <span class="bh-kicker">ADMINISTRATION · MANAGEMENT WORKSPACE</span>
            <h2>Welcome, {{ auth()->user()->name }}!</h2><p>Review resident accounts, manage staff and monitor the performance of barangay services.</p>
            <a class="bh-cta bh-cta-light" href="{{ route('capstone.admin.index') }}#residents">Manage residents →</a>
        </section>
        <div class="bh-stat-grid">
            @foreach ($stats as $label => $count)
                <x-dashboard-stat :label="$label" :value="$count" />
            @endforeach
        </div>
        <section class="bh-role-section"><h2>Document status overview</h2><div class="bh-table-card p-5 space-y-3">
            @php($max = max(1, ...array_values($counts)))
            @foreach (\App\Enums\DocumentRequestStatus::cases() as $status)
                <div class="bh-status-line"><span>{{ $status->label() }}</span><div class="bh-status-track"><div style="width: {{ 100 * $counts[$status->value] / $max }}%"></div></div><strong>{{ $counts[$status->value] }}</strong></div>
            @endforeach
            <a class="bh-cta" href="{{ route('capstone.admin.export') }}">Download CSV report</a>
        </div></section>
        <section class="bh-role-section"><h2>Management tools</h2><div class="bh-action-grid">
            <x-dashboard-action title="Residents and approvals" description="Review accounts and resident classifications." :href="route('capstone.admin.index').'#residents'" icon="◎" />
            <x-dashboard-action title="Staff management" description="Manage authorized staff access." :href="route('admin.staff.index')" icon="◉" />
            <x-dashboard-action title="Barangay officials" description="Maintain the list of barangay officials." :href="route('capstone.admin.index').'#officials'" icon="◇" />
            <x-dashboard-action title="Document processing" description="Review the office queue and update requests." :href="route('office.requests.index')" icon="▤" />
            <x-dashboard-action title="Incident records" description="Review and resolve submitted reports." :href="route('capstone.admin.index').'#incidents'" icon="!" />
            <x-dashboard-action title="Announcements" description="Publish updates for residents." :href="route('admin.barangay-updates.index')" icon="▣" />
            <x-dashboard-action title="Analytics and reports" description="Review monthly activity and export data." :href="route('capstone.admin.index').'#reports'" icon="↗" />
        </div></section>
    </x-dashboard-shell>
</x-app-layout>

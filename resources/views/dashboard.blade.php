<x-app-layout>
    <x-dashboard-shell role="Resident" title="Resident dashboard" description="Manage your requests and stay connected to your barangay.">
        <section class="bh-role-hero bh-hero">
            <span class="bh-kicker">YOUR COMMUNITY · YOUR SERVICES</span>
            <h2>Welcome, {{ auth()->user()->name }}!</h2>
            <p>Access your documents, personal information and barangay updates in one place.</p>
            <a class="bh-cta bh-cta-light" href="{{ route('resident-services.index') }}#personal-data">Review personal data →</a>
        </section>
        @if (auth()->user()->approval_status !== 'approved')
            <div class="bh-role-notice" role="status">Account status: <strong>{{ ucfirst(auth()->user()->approval_status ?? 'pending') }}</strong>. Document requests and incident submissions require administrator approval.</div>
        @endif
        <div class="bh-stat-grid">
            <x-dashboard-stat label="Pending requests" :value="$pendingRequests" icon="▤" :href="route('requests.index').'#request-history'" />
            <x-dashboard-stat label="Ready for pickup" :value="$readyRequests" icon="✓" :href="route('requests.index').'#request-history'" />
            <x-dashboard-stat label="Unread notifications" :value="$unreadNotices" icon="◉" :href="route('resident-services.index').'#notifications'" />
        </div>
        <section class="bh-role-section"><h2>Resident services</h2><div class="bh-action-grid">
            <x-dashboard-action title="Request a document" description="Apply for a clearance or certificate when your account is approved." :href="route('requests.index').'#new-request'" icon="▤" />
            <x-dashboard-action title="Track your requests" description="Check application status and pickup information." :href="route('requests.index').'#request-history'" icon="↗" />
            <x-dashboard-action title="Personal data sheet" description="Review and update your personal information." :href="route('resident-services.index').'#personal-data'" icon="◎" />
            <x-dashboard-action title="Resident record card" description="Access your printable prototype card when eligible." :href="route('resident-services.index').'#personal-data'" icon="▣" />
            <x-dashboard-action title="Incident reporting" description="Submit or review non-emergency reports." :href="route('resident-services.index').'#incidents'" icon="!" />
            <x-dashboard-action title="Barangay announcements" description="Stay informed about your community." :href="route('barangay-updates.index')" icon="◇" />
        </div></section>
    </x-dashboard-shell>
</x-app-layout>

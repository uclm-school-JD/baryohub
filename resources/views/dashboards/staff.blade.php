<x-app-layout>
    <x-dashboard-shell role="Barangay staff" title="Staff dashboard" description="Process document applications and monitor the office queue.">
        <section class="bh-role-hero bh-hero">
            <span class="bh-kicker">DOCUMENT PROCESSING · OFFICE WORKSPACE</span>
            <h2>Welcome, {{ auth()->user()->name }}!</h2><p>Review incoming applications, update statuses and prepare documents for release.</p>
            <a class="bh-cta bh-cta-light" href="{{ route('office.requests.index') }}">Open document queue →</a>
        </section>
        <div class="bh-stat-grid">
            @foreach (\App\Enums\DocumentRequestStatus::cases() as $status)
                <x-dashboard-stat :label="$status->label()" :value="$counts[$status->value]" icon="▤" :href="route('office.requests.index', ['status' => $status->value])" />
            @endforeach
        </div>
        <section class="bh-role-section"><h2>Recent applications</h2><div class="bh-table-card"><div class="overflow-x-auto"><table class="bh-role-table"><thead><tr><th scope="col">Reference</th><th scope="col">Document</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead><tbody>
        @forelse ($recentRequests as $item)
            <tr><td>{{ $item->reference }}</td><td>{{ $item->type->label() }}</td><td><span class="bh-table-status">{{ $item->status->label() }}</span></td><td><a class="font-semibold text-teal-800 underline" href="{{ route('office.requests.index', ['reference' => $item->reference]) }}">Review</a></td></tr>
        @empty
            <tr><td colspan="4">No document requests yet.</td></tr>
        @endforelse
        </tbody></table></div></div></section>
    </x-dashboard-shell>
</x-app-layout>

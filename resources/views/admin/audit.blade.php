<x-app-layout><x-slot name="header"><h1 class="text-xl font-bold">Administrative audit log</h1></x-slot>
<div class="max-w-7xl mx-auto p-4 space-y-4">
<form method="GET" class="bg-white rounded-xl p-4 flex flex-wrap gap-3 items-end">
<label>From <input class="block rounded" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
<label>To <input class="block rounded" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
<x-primary-button>Filter dates</x-primary-button><a class="underline" href="{{ route('capstone.admin.audit') }}">Clear</a></form>
@foreach($errors->all() as $error)<p class="text-red-700">{{ $error }}</p>@endforeach
<div class="overflow-x-auto bg-white rounded-xl p-4"><table class="w-full text-left"><thead><tr><th>Date</th><th>Actor</th><th>Action</th><th>Target</th></tr></thead><tbody>
@forelse($logs as $log)<tr class="border-t"><td class="p-2">{{ $log->created_at }}</td><td>{{ $log->actor ?? 'Former account' }}</td><td>{{ $log->action }}</td><td>{{ $log->target }}</td></tr>@empty<tr><td colspan="4" class="p-4">No activity in this period.</td></tr>@endforelse
</tbody></table></div>{{ $logs->links() }}</div></x-app-layout>
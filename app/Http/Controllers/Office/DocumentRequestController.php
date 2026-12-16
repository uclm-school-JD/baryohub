<?php

namespace App\Http\Controllers\Office;

use App\Enums\DocumentRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Support\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DocumentRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'reference' => ['nullable', 'string', 'max:30'],
            'status' => ['nullable', Rule::enum(DocumentRequestStatus::class)],
        ]);
        $reference = Str::upper($filters['reference'] ?? '');
        $status = $filters['status'] ?? null;

        $documentRequests = DocumentRequest::query()
            ->with('user:id,name,email')
            ->when($reference !== '', fn ($query) => $query->where('reference', $reference))
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->appends($filters);

        return view('office.requests.index', [
            'documentRequests' => $documentRequests,
            'statuses' => DocumentRequestStatus::cases(),
            'reference' => $reference,
            'status' => $status,
        ]);
    }

    public function update(Request $request, DocumentRequest $documentRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(DocumentRequestStatus::class)],
        ]);

        DB::transaction(function () use ($request, $documentRequest, $validated) {
            $current = DocumentRequest::query()->lockForUpdate()->findOrFail($documentRequest->getKey());
            $next = DocumentRequestStatus::from($validated['status']);

            if ($current->status === $next) {
                return;
            }
            if (! in_array($next, $current->status->allowedNextStatuses(), true)) {
                throw ValidationException::withMessages(['status' => 'This status change is not allowed. Refresh the queue and try again.']);
            }

            $current->status = $next;
            $current->save();
            AuditLog::record($request->user()->id,'document.'.$next->value,'document:'.$current->reference);
            DB::table('service_notifications')->insert([
                'user_id' => $current->user_id,
                'message' => 'Document '.$current->reference.': '.$next->value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('status', "Request {$documentRequest->reference} was updated.");
    }
}

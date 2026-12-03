<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Institute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstituteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['PENDING', 'APPROVED', 'REJECTED'])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $institutes = Institute::query()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('institute_name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.institutes.index', compact('institutes', 'filters'));
    }

    public function approve(Institute $institute, Request $request): RedirectResponse
    {
        return $this->processApplication($institute, $request, 'APPROVED');
    }

    public function reject(Institute $institute, Request $request): RedirectResponse
    {
        return $this->processApplication($institute, $request, 'REJECTED');
    }

    private function processApplication(Institute $institute, Request $request, string $status): RedirectResponse
    {
        $processed = DB::transaction(function () use ($institute, $request, $status): bool {
            $lockedInstitute = Institute::whereKey($institute->id)->lockForUpdate()->firstOrFail();

            if ($lockedInstitute->status !== 'PENDING') {
                return false;
            }

            $lockedInstitute->update([
                'status' => $status,
                'approved_at' => $status === 'APPROVED' ? now() : null,
            ]);

            $lockedInstitute->users()->update([
                'status' => $status === 'APPROVED' ? 'ACTIVE' : 'INACTIVE',
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'INSTITUTE_'.$status,
                'entity_type' => Institute::class,
                'entity_id' => $lockedInstitute->id,
                'details' => 'Institute application '.$status.'.',
            ]);

            return true;
        });

        if (! $processed) {
            return back()->with('error', 'This application has already been processed.');
        }

        return back()->with('success', 'Institute application '.strtolower($status).'.');
    }
}

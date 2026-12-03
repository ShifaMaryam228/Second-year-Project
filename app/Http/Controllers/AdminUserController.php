<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'role' => ['nullable', Rule::in(['STUDENT', 'INSTITUTE_STAFF'])],
            'status' => ['nullable', Rule::in(['ACTIVE', 'INACTIVE'])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $users = User::with('institute:id,institute_name')
            ->whereIn('role', ['STUDENT', 'INSTITUTE_STAFF'])
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users', compact('users', 'filters'));
    }

    public function toggleStatus(User $user, Request $request): RedirectResponse
    {
        abort_unless(in_array($user->role, ['STUDENT', 'INSTITUTE_STAFF'], true), 404);
        abort_if($user->is($request->user()), 403, 'You cannot change your own account status here.');

        $validated = $request->validate([
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ]);

        if ($validated['status'] === 'ACTIVE'
            && $user->role === 'INSTITUTE_STAFF'
            && $user->institute?->status !== 'APPROVED') {
            return back()->with('error', 'Only staff at an approved institute can be activated.');
        }

        DB::transaction(function () use ($user, $request, $validated): void {
            $user->update(['status' => $validated['status']]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'USER_STATUS_CHANGED',
                'entity_type' => User::class,
                'entity_id' => $user->id,
                'details' => 'Account status changed to '.$validated['status'].'.',
            ]);
        });

        return back()->with('success', 'User status updated.');
    }
}

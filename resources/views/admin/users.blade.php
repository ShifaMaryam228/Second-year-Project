@extends('layouts.dashboard')

@section('title', 'User management')
@section('page-title', 'Users')
@section('page-description', 'Search accounts and control access for students and institute staff.')

@section('content')
<section class="dashboard-card mb-4"><div class="dashboard-card-body">
    <form class="dashboard-filter-form" method="GET" action="{{ route('admin.users.index') }}">
        <div class="dashboard-form-field search-field"><label for="user-search">Search users</label><input class="form-control" id="user-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or email"></div>
        <div class="dashboard-form-field"><label for="user-role">Account type</label><select class="form-select" id="user-role" name="role"><option value="">All users</option>@foreach (['STUDENT', 'INSTITUTE_STAFF'] as $role)<option value="{{ $role }}" @selected(($filters['role'] ?? '') === $role)>{{ str_replace('_', ' ', $role) }}</option>@endforeach</select></div>
        <div class="dashboard-form-field"><label for="user-status">Account status</label><select class="form-select" id="user-status" name="status"><option value="">All statuses</option>@foreach (['ACTIVE', 'INACTIVE'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></div>
        <button class="dashboard-button" type="submit">Apply</button><a class="dashboard-button dashboard-button-outline" href="{{ route('admin.users.index') }}">Clear</a>
    </form>
</div></section>
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>User accounts</h2><span class="status-pill">{{ $users->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table">
        <thead><tr><th>User</th><th>Role</th><th>Institute</th><th>Status</th><th>Access</th></tr></thead>
        <tbody>@forelse ($users as $user)
            <tr>
                <td><span class="primary-cell">{{ $user->name }}</span><span class="secondary-cell">{{ $user->email }}</span></td>
                <td>{{ str_replace('_', ' ', $user->role) }}</td>
                <td>{{ $user->institute?->institute_name ?? '—' }}</td>
                <td><span class="status-pill {{ strtolower($user->status) }}">{{ $user->status }}</span></td>
                <td><form method="POST" action="{{ route('admin.users.status', $user) }}">@csrf
                    <input type="hidden" name="status" value="{{ $user->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE' }}">
                    <button class="dashboard-button {{ $user->status === 'ACTIVE' ? 'dashboard-button-danger' : 'dashboard-button-outline' }}" type="submit">{{ $user->status === 'ACTIVE' ? 'Deactivate' : 'Activate' }}</button>
                </form></td>
            </tr>
        @empty<tr><td class="dashboard-empty" colspan="5">No users match these filters.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($users->hasPages())<div class="dashboard-pagination">{{ $users->links() }}</div>@endif
</section>
@endsection

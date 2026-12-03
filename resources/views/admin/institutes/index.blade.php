@extends('layouts.dashboard')

@section('title', 'Institute management')
@section('page-title', 'Institutes')
@section('page-description', 'Review applications and manage institute access.')

@section('content')
<section class="dashboard-card mb-4">
    <div class="dashboard-card-body">
        <form class="dashboard-filter-form" method="GET" action="{{ route('admin.institutes.index') }}">
            <div class="dashboard-form-field search-field">
                <label for="institute-search">Search institutes</label>
                <input class="form-control" id="institute-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or email">
            </div>
            <div class="dashboard-form-field">
                <label for="institute-status">Application status</label>
                <select class="form-select" id="institute-status" name="status">
                    <option value="">All statuses</option>
                    @foreach (['PENDING', 'APPROVED', 'REJECTED'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', $status) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="dashboard-button" type="submit">Apply filters</button>
            <a class="dashboard-button dashboard-button-outline" href="{{ route('admin.institutes.index') }}">Clear</a>
        </form>
    </div>
</section>

<section class="dashboard-card">
    <div class="dashboard-card-heading">
        <h2>Institute applications</h2>
        <span class="status-pill">{{ $institutes->total() }} records</span>
    </div>
    <div class="dashboard-table-wrap">
        <table class="table dashboard-table">
            <thead><tr><th>Institute</th><th>Contact</th><th>Submitted</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($institutes as $institute)
                <tr>
                    <td><span class="primary-cell">{{ $institute->institute_name }}</span><span class="secondary-cell">{{ $institute->address }}</span></td>
                    <td><span class="primary-cell">{{ $institute->email }}</span><span class="secondary-cell">{{ $institute->phone ?: 'Phone not provided' }}</span></td>
                    <td>{{ $institute->submitted_at?->format('d M Y') ?? '—' }}</td>
                    <td><span class="status-pill {{ strtolower($institute->status) }}">{{ str_replace('_', ' ', $institute->status) }}</span></td>
                    <td>
                        @if ($institute->status === 'PENDING')
                            <div class="d-flex flex-wrap gap-1">
                                <form method="POST" action="{{ route('admin.institutes.approve', $institute) }}">
                                    @csrf
                                    <button class="dashboard-button" type="submit">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.institutes.reject', $institute) }}">
                                    @csrf
                                    <button class="dashboard-button dashboard-button-danger" type="submit">Reject</button>
                                </form>
                            </div>
                        @else
                            <span class="secondary-cell">Application processed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td class="dashboard-empty" colspan="5">No institute applications match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($institutes->hasPages())
        <div class="dashboard-pagination">{{ $institutes->links() }}</div>
    @endif
</section>
@endsection

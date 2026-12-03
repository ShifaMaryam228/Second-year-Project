@extends('layouts.dashboard')

@section('title', 'Verification activity')
@section('page-title', 'Verification activity')
@section('page-description', 'Review public certificate checks and filter by outcome or method.')

@section('content')
<section class="dashboard-card mb-4"><div class="dashboard-card-body">
    <form class="dashboard-filter-form" method="GET" action="{{ route('admin.activity') }}">
        <div class="dashboard-form-field search-field"><label for="activity-search">Certificate ID</label><input class="form-control" id="activity-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search certificate ID"></div>
        <div class="dashboard-form-field"><label for="activity-result">Result</label><select class="form-select" id="activity-result" name="result"><option value="">All results</option>@foreach (['VALID', 'REVOKED', 'NOT_FOUND'] as $result)<option value="{{ $result }}" @selected(($filters['result'] ?? '') === $result)>{{ str_replace('_', ' ', $result) }}</option>@endforeach</select></div>
        <div class="dashboard-form-field"><label for="activity-method">Method</label><select class="form-select" id="activity-method" name="method"><option value="">All methods</option>@foreach (['MANUAL_ID', 'QR_CODE'] as $method)<option value="{{ $method }}" @selected(($filters['method'] ?? '') === $method)>{{ str_replace('_', ' ', $method) }}</option>@endforeach</select></div>
        <button class="dashboard-button" type="submit">Filter</button><a class="dashboard-button dashboard-button-outline" href="{{ route('admin.activity') }}">Clear</a>
    </form>
</div></section>
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Verification log</h2><span class="status-pill">{{ $activity->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table">
        <thead><tr><th>Certificate ID</th><th>Institute</th><th>Method</th><th>Outcome</th><th>Verified</th></tr></thead>
        <tbody>@forelse ($activity as $log)
            <tr><td class="primary-cell">{{ $log->searched_certificate_code ?: '—' }}</td><td>{{ $log->certificate?->institute?->institute_name ?? '—' }}</td><td>{{ str_replace('_', ' ', $log->verification_method) }}</td><td><span class="status-pill {{ strtolower(str_replace('_', '-', $log->result)) }}">{{ str_replace('_', ' ', $log->result) }}</span></td><td>{{ $log->verified_at?->format('d M Y, H:i') }}</td></tr>
        @empty<tr><td class="dashboard-empty" colspan="5">No verification records found.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($activity->hasPages())<div class="dashboard-pagination">{{ $activity->links() }}</div>@endif
</section>
@endsection

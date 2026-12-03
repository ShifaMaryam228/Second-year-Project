@extends('layouts.dashboard')

@section('title', 'Administrator dashboard')
@section('page-title', 'Overview')
@section('page-description', 'A live view of EduVerify Nepal platform activity.')

@section('content')
<div class="dashboard-stat-grid">
    <article class="dashboard-stat"><span class="dashboard-stat-label">Total institutes</span><strong class="dashboard-stat-value">{{ number_format($stats['institutes']) }}</strong><span class="dashboard-stat-note">{{ number_format($stats['pendingInstitutes']) }} awaiting review</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Registered users</span><strong class="dashboard-stat-value">{{ number_format($stats['users']) }}</strong><span class="dashboard-stat-note">Students and institute staff</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Certificates</span><strong class="dashboard-stat-value">{{ number_format($stats['certificates']) }}</strong><span class="dashboard-stat-note">{{ number_format($stats['validCertificates']) }} currently valid</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Verifications today</span><strong class="dashboard-stat-value">{{ number_format($stats['verificationsToday']) }}</strong><span class="dashboard-stat-note">Public verification requests</span></article>
</div>
<div class="dashboard-grid-two">
    <section class="dashboard-card">
        <div class="dashboard-card-heading"><h2>Pending institute applications</h2><a href="{{ route('admin.institutes.index', ['status' => 'PENDING']) }}">Review all →</a></div>
        @if ($pendingInstitutes->isEmpty())
            <div class="dashboard-empty">There are no applications waiting for review.</div>
        @else
            <div class="dashboard-table-wrap"><table class="table dashboard-table">
                <thead><tr><th>Institute</th><th>Received</th><th></th></tr></thead>
                <tbody>@foreach ($pendingInstitutes as $institute)
                    <tr><td><span class="primary-cell">{{ $institute->institute_name }}</span><span class="secondary-cell">{{ $institute->email }}</span></td><td>{{ $institute->submitted_at?->format('d M Y') ?? '—' }}</td><td><span class="status-pill pending">PENDING</span></td></tr>
                @endforeach</tbody>
            </table></div>
        @endif
    </section>
    <section class="dashboard-card">
        <div class="dashboard-card-heading"><h2>Recent verification activity</h2><a href="{{ route('admin.activity') }}">View all →</a></div>
        @if ($recentVerifications->isEmpty())
            <div class="dashboard-empty">Verification activity will appear here.</div>
        @else
            <div class="dashboard-table-wrap"><table class="table dashboard-table">
                <thead><tr><th>Certificate ID</th><th>Result</th><th>Time</th></tr></thead>
                <tbody>@foreach ($recentVerifications as $log)
                    <tr><td><span class="primary-cell">{{ $log->searched_certificate_code ?: '—' }}</span><span class="secondary-cell">{{ $log->certificate?->institute?->institute_name ?? 'No matching certificate' }}</span></td><td><span class="status-pill {{ strtolower(str_replace('_', '-', $log->result)) }}">{{ str_replace('_', ' ', $log->result) }}</span></td><td>{{ $log->verified_at?->format('d M, H:i') ?? '—' }}</td></tr>
                @endforeach</tbody>
            </table></div>
        @endif
    </section>
</div>
@endsection

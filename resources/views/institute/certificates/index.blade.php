@extends('layouts.dashboard')

@section('title', 'Certificate management')
@section('page-title', 'Certificates')
@section('page-description', 'Issue, monitor, and revoke certificates issued by your institute.')
@section('page-action')
    <a class="dashboard-button" href="{{ route('institute.certificates.create') }}">Issue a certificate</a>
@endsection

@section('content')
@if (session('issued_certificate_code'))
    <section class="dashboard-card mb-4"><div class="dashboard-card-body">
        <h2 class="h6 mb-2">Certificate issued</h2>
        <p class="dashboard-info-note mb-3">Keep this certificate ID with the student. The certificate is now available for public verification.</p>
        <div class="dashboard-code">{{ session('issued_certificate_code') }}</div>
    </div></section>
@endif
<section class="dashboard-card mb-4"><div class="dashboard-card-body">
    <form class="dashboard-filter-form" method="GET" action="{{ route('institute.certificates.index') }}">
        <div class="dashboard-form-field search-field"><label for="certificate-search">Search</label><input class="form-control" id="certificate-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="ID, title, or student name"></div>
        <div class="dashboard-form-field"><label for="certificate-status">Status</label><select class="form-select" id="certificate-status" name="status"><option value="">All statuses</option>@foreach (['VALID', 'REVOKED'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>@endforeach</select></div>
        <button class="dashboard-button" type="submit">Filter</button><a class="dashboard-button dashboard-button-outline" href="{{ route('institute.certificates.index') }}">Clear</a>
    </form>
</div></section>
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Issued certificates</h2><span class="status-pill">{{ $certificates->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table">
        <thead><tr><th>Certificate</th><th>Student</th><th>Issued</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>@forelse ($certificates as $certificate)
            <tr><td><span class="primary-cell">{{ $certificate->certificate_code }}</span><span class="secondary-cell">{{ $certificate->certificate_title }}</span></td><td><span class="primary-cell">{{ $certificate->student->full_name }}</span><span class="secondary-cell">{{ $certificate->student->student_number }}</span></td><td>{{ $certificate->issue_date->format('d M Y') }}</td><td><span class="status-pill {{ strtolower($certificate->status) }}">{{ $certificate->status }}</span></td>
                <td>@if ($certificate->status === 'VALID')<form method="POST" action="{{ route('institute.certificates.revoke', $certificate) }}" onsubmit="return confirm('Revoke this certificate? It will no longer verify as valid.')">@csrf<button class="dashboard-button dashboard-button-danger" type="submit">Revoke</button></form>@else<span class="secondary-cell">Revoked {{ $certificate->revoked_at?->format('d M Y') }}</span>@endif</td>
            </tr>
        @empty<tr><td class="dashboard-empty" colspan="5">No certificates match these filters. Add a student record before issuing a certificate.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($certificates->hasPages())<div class="dashboard-pagination">{{ $certificates->links() }}</div>@endif
</section>
@endsection

@extends('layouts.dashboard')

@section('title', 'Student dashboard')
@section('page-title', 'My learning record')
@section('page-description', 'Your linked academic records and verified certificates.')

@section('content')
<div class="dashboard-stat-grid">
    <article class="dashboard-stat"><span class="dashboard-stat-label">Linked student records</span><strong class="dashboard-stat-value">{{ number_format($profiles->count()) }}</strong><span class="dashboard-stat-note">Records connected to this account</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">My certificates</span><strong class="dashboard-stat-value">{{ number_format($certificateCount) }}</strong><span class="dashboard-stat-note">From linked institute records</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Valid certificates</span><strong class="dashboard-stat-value">{{ number_format($validCertificateCount) }}</strong><span class="dashboard-stat-note">Ready to verify</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Account status</span><strong class="dashboard-stat-value" style="font-size: 19px">ACTIVE</strong><span class="dashboard-stat-note">Your sign-in is enabled</span></article>
</div>
@if ($profiles->isEmpty())
    <section class="dashboard-card mb-4"><div class="dashboard-card-heading"><h2>Link an institute student record</h2></div>
        <div class="dashboard-card-body">
            <p class="dashboard-info-note mb-3">If your institute has created your academic record, enter the one-time claim code they provided. The email on your student account must match the email on that record. Codes can only be used once.</p>
            <form method="POST" action="{{ route('student.claim') }}" class="dashboard-filter-form">
                @csrf
                <div class="dashboard-form-field search-field"><label for="claim_code">One-time claim code</label><input class="form-control" id="claim_code" name="claim_code" required autocomplete="off" maxlength="100"></div>
                <button class="dashboard-button" type="submit">Link my record</button>
            </form>
        </div>
    </section>
@else
    <section class="dashboard-card mb-4">
        <div class="dashboard-card-heading"><h2>My institute records</h2></div>
        <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Institute</th><th>Program</th><th>Graduation year</th><th>Certificates</th></tr></thead><tbody>
            @foreach ($profiles as $profile)
                <tr><td class="primary-cell">{{ $profile->institute->institute_name }}</td><td>{{ $profile->course }}</td><td>{{ $profile->graduation_year }}</td><td>{{ $profile->certificates->count() }}</td></tr>
            @endforeach
        </tbody></table></div>
    </section>
@endif
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Recent certificates</h2><a href="{{ route('student.certificates') }}">View all →</a></div>
    @if ($recentCertificates->isEmpty())<div class="dashboard-empty">Your certificates will appear here after your student record is linked and your institute issues them.</div>
    @else<div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Certificate</th><th>Institute</th><th>Issue date</th><th>Status</th></tr></thead><tbody>
        @foreach ($recentCertificates as $certificate)
            <tr><td><a class="primary-cell" href="{{ route('student.certificates.show', $certificate) }}">{{ $certificate->certificate_title }}</a><span class="secondary-cell">{{ $certificate->certificate_code }}</span></td><td>{{ $certificate->institute->institute_name }}</td><td>{{ $certificate->issue_date->format('d M Y') }}</td><td><span class="status-pill {{ strtolower($certificate->status) }}">{{ $certificate->status }}</span></td></tr>
        @endforeach
    </tbody></table></div>@endif
</section>
@endsection

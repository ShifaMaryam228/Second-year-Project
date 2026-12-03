@extends('layouts.dashboard')

@section('title', 'Certificate details')
@section('page-title', 'Certificate details')
@section('page-description', 'View or print your academic credential.')
@section('page-action')
    <div class="d-flex flex-wrap gap-2 print-hide">
        <a class="dashboard-button dashboard-button-outline" href="{{ route('student.certificates') }}">Back to certificates</a>
        <button class="dashboard-button" type="button" onclick="window.print()">Print / save as PDF</button>
    </div>
@endsection

@section('content')
<article class="certificate-paper">
    <span class="status-pill {{ strtolower($certificate->status) }}">{{ $certificate->status }} CERTIFICATE</span>
    <p class="mt-4 mb-1">EDUVERIFY NEPAL · ACADEMIC CREDENTIAL</p>
    <h2>{{ $certificate->certificate_title }}</h2>
    <p>This certifies that</p>
    <div class="certificate-recipient">{{ $certificate->student->full_name }}</div>
    <p>has successfully completed the academic program at<br><strong>{{ $certificate->institute->institute_name }}</strong></p>
    <p>Graduation year: {{ $certificate->graduation_year }}<br>Issue date: {{ $certificate->issue_date->format('d F Y') }}</p>
    <div class="certificate-code">CERTIFICATE ID · {{ $certificate->certificate_code }}</div>
    <p class="mt-4 mb-0">Verify this credential at EduVerify Nepal using the certificate ID above.</p>
</article>
<p class="dashboard-info-note mt-3 print-hide">To save a PDF, choose “Save as PDF” in your browser’s print dialog.</p>
@endsection

@extends('layouts.dashboard')

@section('title', 'Institute dashboard')
@section('page-title', 'Institute overview')
@section('page-description', 'Manage your student records and issued credentials.')

@section('content')
<div class="dashboard-stat-grid">
    <article class="dashboard-stat"><span class="dashboard-stat-label">Student records</span><strong class="dashboard-stat-value">{{ number_format($stats['students']) }}</strong><span class="dashboard-stat-note">Registered with your institute</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Certificates issued</span><strong class="dashboard-stat-value">{{ number_format($stats['certificates']) }}</strong><span class="dashboard-stat-note">All certificate records</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Valid certificates</span><strong class="dashboard-stat-value">{{ number_format($stats['validCertificates']) }}</strong><span class="dashboard-stat-note">Available for verification</span></article>
    <article class="dashboard-stat"><span class="dashboard-stat-label">Verifications today</span><strong class="dashboard-stat-value">{{ number_format($stats['verificationsToday']) }}</strong><span class="dashboard-stat-note">Checks for your certificates</span></article>
</div>
<div class="dashboard-grid-two">
    <section class="dashboard-card">
        <div class="dashboard-card-heading"><h2>Recently added students</h2><a href="{{ route('institute.students.index') }}">Manage students →</a></div>
        @if ($recentStudents->isEmpty())<div class="dashboard-empty">Add your first student record to get started.</div>
        @else<div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Student</th><th>Number</th><th>Course</th></tr></thead><tbody>
            @foreach ($recentStudents as $student)<tr><td class="primary-cell">{{ $student->full_name }}</td><td>{{ $student->student_number }}</td><td>{{ $student->course }}</td></tr>@endforeach
        </tbody></table></div>@endif
    </section>
    <section class="dashboard-card">
        <div class="dashboard-card-heading"><h2>Recently issued certificates</h2><a href="{{ route('institute.certificates.index') }}">View certificates →</a></div>
        @if ($recentCertificates->isEmpty())<div class="dashboard-empty">Certificates you issue will appear here.</div>
        @else<div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Certificate</th><th>Student</th><th>Status</th></tr></thead><tbody>
            @foreach ($recentCertificates as $certificate)<tr><td><span class="primary-cell">{{ $certificate->certificate_code }}</span><span class="secondary-cell">{{ $certificate->certificate_title }}</span></td><td>{{ $certificate->student->full_name }}</td><td><span class="status-pill {{ strtolower($certificate->status) }}">{{ $certificate->status }}</span></td></tr>@endforeach
        </tbody></table></div>@endif
    </section>
</div>
@endsection

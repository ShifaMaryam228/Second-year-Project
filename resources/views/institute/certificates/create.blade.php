@extends('layouts.dashboard')

@section('title', 'Issue certificate')
@section('page-title', 'Issue a certificate')
@section('page-description', 'Create a verifiable credential for a student record.')
@section('page-action')
    <a class="dashboard-button dashboard-button-outline" href="{{ route('institute.certificates.index') }}">Back to certificates</a>
@endsection

@section('content')
<section class="dashboard-card dashboard-form-card" style="max-width: 760px">
    @if ($students->isEmpty())
        <p class="dashboard-info-note">Add a student record before issuing a certificate.</p>
        <div class="dashboard-form-actions"><a class="dashboard-button" href="{{ route('institute.students.index') }}">Manage students</a></div>
    @else
        <form method="POST" action="{{ route('institute.certificates.store') }}">
            @csrf
            <div class="dashboard-form-grid">
                <div class="dashboard-form-field full-width"><label for="student_id">Student</label><select class="form-select" id="student_id" name="student_id" required><option value="">Select a student</option>@foreach ($students as $student)<option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>{{ $student->full_name }} — {{ $student->student_number }} ({{ $student->graduation_year }})</option>@endforeach</select></div>
                <div class="dashboard-form-field full-width"><label for="certificate_title">Certificate title</label><input class="form-control" id="certificate_title" name="certificate_title" value="{{ old('certificate_title') }}" placeholder="e.g. Bachelor of Science" required maxlength="255"></div>
                <div class="dashboard-form-field"><label for="issue_date">Issue date</label><input class="form-control" id="issue_date" name="issue_date" type="date" value="{{ old('issue_date', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required></div>
            </div>
            <p class="dashboard-info-note mt-3">The graduation year is taken from the selected student record. Issued certificates can be permanently verified or revoked by authorized institute staff.</p>
            <div class="dashboard-form-actions"><button class="dashboard-button" type="submit">Issue certificate</button><a class="dashboard-button dashboard-button-outline" href="{{ route('institute.certificates.index') }}">Cancel</a></div>
        </form>
    @endif
</section>
@endsection

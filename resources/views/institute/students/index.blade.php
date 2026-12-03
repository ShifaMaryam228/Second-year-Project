@extends('layouts.dashboard')

@section('title', 'Student records')
@section('page-title', 'Students')
@section('page-description', 'Create and maintain student records for your institute.')
@section('page-action')
    <a class="dashboard-button" href="#add-student">Add student</a>
@endsection

@section('content')
@if (session('claim_code'))
    <section class="dashboard-card mb-4"><div class="dashboard-card-body">
        <h2 class="h6 mb-2">One-time student claim code</h2>
        <p class="dashboard-info-note mb-3">Share this code securely with the student. It is shown only once and can only be used by an account with the student record's email address.</p>
        <div class="dashboard-code">{{ session('claim_code') }}</div>
    </div></section>
@endif
<section class="dashboard-card mb-4" id="add-student">
    <div class="dashboard-card-heading"><h2>Add a student record</h2></div>
    <div class="dashboard-form-card">
        <form method="POST" action="{{ route('institute.students.store') }}">
            @csrf
            <div class="dashboard-form-grid">
                <div class="dashboard-form-field"><label for="student_number">Student number</label><input class="form-control" id="student_number" name="student_number" value="{{ old('student_number') }}" required maxlength="255"></div>
                <div class="dashboard-form-field"><label for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" value="{{ old('full_name') }}" required maxlength="255"></div>
                <div class="dashboard-form-field"><label for="email">Student email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"></div>
                <div class="dashboard-form-field"><label for="course">Course or qualification</label><input class="form-control" id="course" name="course" value="{{ old('course') }}" required maxlength="255"></div>
                <div class="dashboard-form-field"><label for="graduation_year">Graduation year</label><input class="form-control" id="graduation_year" name="graduation_year" type="number" min="1901" max="{{ now()->year }}" value="{{ old('graduation_year', now()->year) }}" required></div>
            </div>
            <div class="dashboard-form-actions"><button class="dashboard-button" type="submit">Add student and create claim code</button></div>
        </form>
    </div>
</section>
<section class="dashboard-card mb-4"><div class="dashboard-card-body">
    <form class="dashboard-filter-form" method="GET" action="{{ route('institute.students.index') }}">
        <div class="dashboard-form-field search-field"><label for="student-search">Search students</label><input class="form-control" id="student-search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, student number, or email"></div>
        <button class="dashboard-button" type="submit">Search</button>
        <a class="dashboard-button dashboard-button-outline" href="{{ route('institute.students.index') }}">Clear</a>
    </form>
</div></section>
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Student records</h2><span class="status-pill">{{ $students->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table">
        <thead><tr><th>Student</th><th>Student number</th><th>Course</th><th>Certificates</th><th>Account link</th><th>Actions</th></tr></thead>
        <tbody>@forelse ($students as $student)
            <tr>
                <td><span class="primary-cell">{{ $student->full_name }}</span><span class="secondary-cell">{{ $student->email }}</span></td>
                <td>{{ $student->student_number }}</td><td>{{ $student->course }}<span class="secondary-cell">Graduated {{ $student->graduation_year }}</span></td>
                <td>{{ $student->certificates_count }}</td>
                <td>@if ($student->user_id)<span class="status-pill">CLAIMED</span>@else<span class="status-pill pending">NOT CLAIMED</span>@endif</td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <a class="dashboard-button dashboard-button-outline" href="{{ route('institute.students.edit', $student) }}">Edit</a>
                        @if (! $student->user_id)
                            <form method="POST" action="{{ route('institute.students.claim-code', $student) }}">@csrf
                                <button class="dashboard-button dashboard-button-outline" type="submit">Issue new code</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty<tr><td class="dashboard-empty" colspan="6">No student records match your search.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($students->hasPages())<div class="dashboard-pagination">{{ $students->links() }}</div>@endif
</section>
@endsection

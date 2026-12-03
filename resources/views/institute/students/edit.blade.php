@extends('layouts.dashboard')

@section('title', 'Edit student record')
@section('page-title', 'Edit student')
@section('page-description', 'Update the academic record maintained by your institute.')
@section('page-action')
    <a class="dashboard-button dashboard-button-outline" href="{{ route('institute.students.index') }}">Back to students</a>
@endsection

@section('content')
<section class="dashboard-card dashboard-form-card" style="max-width: 760px">
    <form method="POST" action="{{ route('institute.students.update', $student) }}">
        @csrf
        @method('PUT')
        <div class="dashboard-form-grid">
            <div class="dashboard-form-field"><label for="student_number">Student number</label><input class="form-control" id="student_number" name="student_number" value="{{ old('student_number', $student->student_number) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="email">Student email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="course">Course or qualification</label><input class="form-control" id="course" name="course" value="{{ old('course', $student->course) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="graduation_year">Graduation year</label><input class="form-control" id="graduation_year" name="graduation_year" type="number" min="1901" max="{{ now()->year }}" value="{{ old('graduation_year', $student->graduation_year) }}" required></div>
        </div>
        <div class="dashboard-form-actions"><button class="dashboard-button" type="submit">Save student record</button><a class="dashboard-button dashboard-button-outline" href="{{ route('institute.students.index') }}">Cancel</a></div>
    </form>
</section>
@endsection

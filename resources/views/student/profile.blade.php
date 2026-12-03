@extends('layouts.dashboard')

@section('title', 'Profile settings')
@section('page-title', 'Profile settings')
@section('page-description', 'Update your sign-in name and password.')

@section('content')
<section class="dashboard-card dashboard-form-card" style="max-width: 720px">
    <form method="POST" action="{{ route('student.profile.update') }}">
        @csrf
        @method('PUT')
        <div class="dashboard-form-grid">
            <div class="dashboard-form-field"><label for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="email">Email address</label><input class="form-control" id="email" type="email" value="{{ auth()->user()->email }}" disabled><small class="text-muted">Email is used to securely match your student record.</small></div>
            <div class="dashboard-form-field"><label for="password">New password <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8"></div>
            <div class="dashboard-form-field"><label for="password_confirmation">Confirm new password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"></div>
        </div>
        <div class="dashboard-form-actions"><button class="dashboard-button" type="submit">Save profile</button></div>
    </form>
</section>
@endsection

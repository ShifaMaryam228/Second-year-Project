@extends('layouts.dashboard')

@section('title', 'Institute settings')
@section('page-title', 'Institute settings')
@section('page-description', 'Keep your institute contact details up to date.')

@section('content')
<section class="dashboard-card dashboard-form-card" style="max-width: 760px">
    <form method="POST" action="{{ route('institute.settings.update') }}">
        @csrf
        @method('PUT')
        <div class="dashboard-form-grid">
            <div class="dashboard-form-field"><label for="institute_name">Institute name</label><input class="form-control" id="institute_name" name="institute_name" value="{{ old('institute_name', $institute->institute_name) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="email">Contact email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', $institute->email) }}" required maxlength="255"></div>
            <div class="dashboard-form-field"><label for="phone">Phone number</label><input class="form-control" id="phone" name="phone" value="{{ old('phone', $institute->phone) }}" maxlength="20"></div>
            <div class="dashboard-form-field"><label for="address">Address</label><textarea class="form-control" id="address" name="address" rows="3" required maxlength="2000">{{ old('address', $institute->address) }}</textarea></div>
        </div>
        <div class="dashboard-form-actions"><button class="dashboard-button" type="submit">Save institute details</button></div>
    </form>
</section>
@endsection

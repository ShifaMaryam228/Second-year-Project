@extends('layouts.dashboard')

@section('title', 'My certificates')
@section('page-title', 'My certificates')
@section('page-description', 'View certificates belonging to your linked student records.')

@section('content')
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Certificate collection</h2><span class="status-pill">{{ $certificates->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Credential</th><th>Student record</th><th>Issue date</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse ($certificates as $certificate)
            <tr><td><span class="primary-cell">{{ $certificate->certificate_title }}</span><span class="secondary-cell">{{ $certificate->certificate_code }}</span></td><td>{{ $certificate->student->full_name }}<span class="secondary-cell">{{ $certificate->student->student_number }}</span></td><td>{{ $certificate->issue_date->format('d M Y') }}</td><td><span class="status-pill {{ strtolower($certificate->status) }}">{{ $certificate->status }}</span></td><td><a class="dashboard-button dashboard-button-outline" href="{{ route('student.certificates.show', $certificate) }}">View</a></td></tr>
        @empty<tr><td class="dashboard-empty" colspan="5">No certificates are linked to your account yet.</td></tr>@endforelse
    </tbody></table></div>
    @if ($certificates->hasPages())<div class="dashboard-pagination">{{ $certificates->links() }}</div>@endif
</section>
@endsection

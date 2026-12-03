@extends('layouts.dashboard')

@section('title', 'Verification history')
@section('page-title', 'Verification history')
@section('page-description', 'Public checks made against certificates issued by your institute.')

@section('content')
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Certificate verification log</h2><span class="status-pill">{{ $activity->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Certificate ID</th><th>Student</th><th>Method</th><th>Result</th><th>Verified</th></tr></thead>
        <tbody>@forelse ($activity as $log)
            <tr><td class="primary-cell">{{ $log->searched_certificate_code ?: '—' }}</td><td>{{ $log->certificate?->student?->full_name ?? '—' }}</td><td>{{ str_replace('_', ' ', $log->verification_method) }}</td><td><span class="status-pill {{ strtolower(str_replace('_', '-', $log->result)) }}">{{ str_replace('_', ' ', $log->result) }}</span></td><td>{{ $log->verified_at?->format('d M Y, H:i') }}</td></tr>
        @empty<tr><td class="dashboard-empty" colspan="5">No public verification activity for your institute yet.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($activity->hasPages())<div class="dashboard-pagination">{{ $activity->links() }}</div>@endif
</section>
@endsection

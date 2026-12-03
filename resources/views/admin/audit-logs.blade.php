@extends('layouts.dashboard')

@section('title', 'Audit logs')
@section('page-title', 'Audit logs')
@section('page-description', 'Trace administrative and institute changes across the platform.')

@section('content')
<section class="dashboard-card">
    <div class="dashboard-card-heading"><h2>Recorded actions</h2><span class="status-pill">{{ $logs->total() }} records</span></div>
    <div class="dashboard-table-wrap"><table class="table dashboard-table">
        <thead><tr><th>Action</th><th>Actor</th><th>Details</th><th>Time</th></tr></thead>
        <tbody>@forelse ($logs as $log)
            <tr><td><span class="primary-cell">{{ str_replace('_', ' ', $log->action) }}</span><span class="secondary-cell">{{ class_basename($log->entity_type ?? '') }} #{{ $log->entity_id ?? '—' }}</span></td><td>{{ $log->user?->name ?? 'Former user' }}</td><td>{{ $log->details ?: '—' }}</td><td>{{ $log->created_at?->format('d M Y, H:i') }}</td></tr>
        @empty<tr><td class="dashboard-empty" colspan="4">No audit records have been created yet.</td></tr>@endforelse</tbody>
    </table></div>
    @if ($logs->hasPages())<div class="dashboard-pagination">{{ $logs->links() }}</div>@endif
</section>
@endsection

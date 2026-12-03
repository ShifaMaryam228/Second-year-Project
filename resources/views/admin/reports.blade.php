@extends('layouts.dashboard')

@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-description', 'Summary of certificate, institute, and public verification records.')
@section('page-action')
    <a class="dashboard-button" href="{{ route('admin.reports.certificates') }}">Download certificate CSV</a>
@endsection

@section('content')
<div class="dashboard-grid-two">
    <section class="dashboard-card"><div class="dashboard-card-heading"><h2>Certificates by status</h2></div>
        <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Status</th><th>Total</th></tr></thead><tbody>
            @forelse ($certificateTotals as $status => $total)<tr><td><span class="status-pill {{ strtolower($status) }}">{{ $status }}</span></td><td class="primary-cell">{{ number_format($total) }}</td></tr>@empty<tr><td class="dashboard-empty" colspan="2">No certificates issued yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="dashboard-card"><div class="dashboard-card-heading"><h2>Institutes by application status</h2></div>
        <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Status</th><th>Total</th></tr></thead><tbody>
            @forelse ($instituteTotals as $status => $total)<tr><td><span class="status-pill {{ strtolower($status) }}">{{ $status }}</span></td><td class="primary-cell">{{ number_format($total) }}</td></tr>@empty<tr><td class="dashboard-empty" colspan="2">No institute applications yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="dashboard-card"><div class="dashboard-card-heading"><h2>Verification results</h2></div>
        <div class="dashboard-table-wrap"><table class="table dashboard-table"><thead><tr><th>Result</th><th>Total</th></tr></thead><tbody>
            @forelse ($verificationTotals as $result => $total)<tr><td><span class="status-pill {{ strtolower(str_replace('_', '-', $result)) }}">{{ str_replace('_', ' ', $result) }}</span></td><td class="primary-cell">{{ number_format($total) }}</td></tr>@empty<tr><td class="dashboard-empty" colspan="2">No verification activity yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection

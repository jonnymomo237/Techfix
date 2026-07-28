@extends('admin.layouts.master')
@section('title','Commissions')
@section('page-title','Platform Commissions')
@section('content')
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold text-success">XAF {{ number_format($total_commission) }}</div><div class="text-muted small">Total Earned</div></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold text-warning">XAF {{ number_format($pending_commission) }}</div><div class="text-muted small">Pending</div></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="fs-4 fw-bold" style="color:#06BBCC">XAF {{ number_format($paid_commission) }}</div><div class="text-muted small">Paid Out</div></div></div>
</div>
<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Recent Transactions</h6></div>
  <div class="card-body p-0">
    <table class="table mb-0">
      <thead><tr><th>Client</th><th>Booking</th><th>Commission</th><th>Date</th></tr></thead>
      <tbody>
        @forelse($recent_payments as $p)
        <tr>
          <td>{{ $p->client?->name ?? '—' }}</td>
          <td>{{ $p->booking?->reference ?? '—' }}</td>
          <td class="text-success fw-semibold">XAF {{ number_format($p->commission) }}</td>
          <td class="small text-muted">{{ $p->paid_at?->format('d M Y') ?? $p->created_at->format('d M Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted py-4">No payments yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

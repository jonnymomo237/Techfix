@extends('admin.layouts.master')
@section('title','Payments')
@section('page-title', $pageTitle ?? 'Payment Reports')
@section('content')

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="fs-4 fw-bold text-success">XAF {{ number_format($totalRevenue) }}</div>
      <div class="text-muted small">Total Revenue</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="fs-4 fw-bold" style="color:#06BBCC">XAF {{ number_format($totalCommission) }}</div>
      <div class="text-muted small">Platform Commission (10%)</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="fs-4 fw-bold text-primary">XAF {{ number_format($totalRevenue - $totalCommission) }}</div>
      <div class="text-muted small">Paid to Technicians</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">All Transactions</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Transaction ID</th><th>Client</th><th>Booking Ref</th>
          <th>Amount</th><th>Commission</th><th>Payout</th><th>Method</th><th>Date</th><th>Status</th>
        </tr></thead>
        <tbody>
          @forelse($payments as $p)
          <tr>
            <td class="small font-monospace">{{ $p->transaction_id ?? '—' }}</td>
            <td class="small">{{ $p->client?->name ?? '—' }}</td>
            <td class="small">{{ $p->booking?->reference ?? '—' }}</td>
            <td class="small fw-semibold">XAF {{ number_format($p->amount) }}</td>
            <td class="small text-danger">XAF {{ number_format($p->commission) }}</td>
            <td class="small text-success">XAF {{ number_format($p->technician_payout) }}</td>
            <td class="small">{{ ucfirst($p->payment_method ?? '—') }}</td>
            <td class="small">{{ $p->paid_at?->format('d M Y') ?? $p->created_at->format('d M Y') }}</td>
            <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
          </tr>
          @empty
          <tr><td colspan="9" class="text-center text-muted py-5">No payments yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($payments->hasPages())
  <div class="card-footer bg-white">{{ $payments->links() }}</div>
  @endif
</div>
@endsection

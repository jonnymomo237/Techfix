@extends('layouts.app')
@section('title','Earnings')
@section('page-title','My Earnings')
@section('content')

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-4 text-center">
      <i class="bi bi-cash-coin fs-1 mb-2" style="color:#06BBCC"></i>
      <div class="fw-bold fs-3">XAF {{ number_format($total) }}</div>
      <div class="text-muted">Total Earned (All Time)</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-4 text-center">
      <i class="bi bi-calendar-month fs-1 mb-2 text-success"></i>
      <div class="fw-bold fs-3">
        XAF {{ number_format($monthly->first()?->total ?? 0) }}
      </div>
      <div class="text-muted">This Month</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-4 text-center">
      <i class="bi bi-receipt-cutoff fs-1 mb-2 text-primary"></i>
      <div class="fw-bold fs-3">{{ $payments->total() }}</div>
      <div class="text-muted">Paid Transactions</div>
    </div>
  </div>
</div>

<div class="row g-3">
  {{-- Monthly Breakdown --}}
  @if($monthly->isNotEmpty())
  <div class="col-md-4">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Monthly Breakdown</h6></div>
      <ul class="list-group list-group-flush">
        @foreach($monthly as $m)
        <li class="list-group-item d-flex justify-content-between py-2">
          <span class="small text-muted">
            {{ DateTime::createFromFormat('!m', $m->month)->format('F') }} {{ $m->year }}
          </span>
          <span class="fw-semibold small text-success">XAF {{ number_format($m->total) }}</span>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
  @endif

  {{-- Transaction History --}}
  <div class="{{ $monthly->isNotEmpty() ? 'col-md-8' : 'col-12' }}">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Transaction History</h6></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr>
              <th>Client</th><th>Service</th><th>Amount</th><th>Commission Deducted</th><th>Your Payout</th><th>Date</th>
            </tr></thead>
            <tbody>
              @forelse($payments as $p)
              <tr>
                <td class="small">{{ $p->booking?->client?->name ?? '—' }}</td>
                <td class="small">{{ Str::limit($p->booking?->service ?? '—', 22) }}</td>
                <td class="small">XAF {{ number_format($p->amount) }}</td>
                <td class="small text-danger">−XAF {{ number_format($p->commission) }}</td>
                <td class="small fw-bold text-success">XAF {{ number_format($p->technician_payout) }}</td>
                <td class="small text-muted">{{ $p->paid_at?->format('d M Y') }}</td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-5">No earnings yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if($payments->hasPages())
      <div class="card-footer bg-white">{{ $payments->links() }}</div>
      @endif
    </div>
  </div>
</div>
@endsection

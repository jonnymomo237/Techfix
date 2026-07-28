@extends('layouts.app')
@section('title','Admin Dashboard')
@section('page-title','Admin Dashboard')
@section('content')

{{-- Stats Row --}}
<div class="row g-3 mb-4">
  @php
  $cards = [
    ['label'=>'Total Revenue','value'=>'XAF '.number_format($stats['total_revenue'],0),'icon'=>'bi-cash-coin','color'=>'#06BBCC','bg'=>'rgba(6,187,204,.1)'],
    ['label'=>'Platform Earnings','value'=>'XAF '.number_format($stats['platform_earnings'],0),'icon'=>'bi-graph-up-arrow','color'=>'#198754','bg'=>'rgba(25,135,84,.1)'],
    ['label'=>'Total Bookings','value'=>$stats['total_bookings'],'icon'=>'bi-calendar-check-fill','color'=>'#0d6efd','bg'=>'rgba(13,110,253,.1)'],
    ['label'=>'Pending Technicians','value'=>$stats['pending_techs'],'icon'=>'bi-clock-history','color'=>'#ffc107','bg'=>'rgba(255,193,7,.1)'],
    ['label'=>'Total Clients','value'=>$stats['total_clients'],'icon'=>'bi-people-fill','color'=>'#6610f2','bg'=>'rgba(102,16,242,.1)'],
    ['label'=>'Verified Technicians','value'=>$stats['total_technicians'],'icon'=>'bi-person-badge-fill','color'=>'#0dcaf0','bg'=>'rgba(13,202,240,.1)'],
  ];
  @endphp
  @foreach($cards as $c)
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card stat-card p-3 h-100">
      <div class="icon-box mb-3" style="background:{{ $c['bg'] }};color:{{ $c['color'] }}">
        <i class="bi {{ $c['icon'] }}"></i>
      </div>
      <div class="fw-bold fs-5">{{ $c['value'] }}</div>
      <div class="text-muted small">{{ $c['label'] }}</div>
    </div>
  </div>
  @endforeach
</div>

<div class="row g-3 mb-4">
  {{-- Pending Technicians Alert --}}
  @if($stats['pending_techs'] > 0)
  <div class="col-12">
    <div class="alert alert-warning d-flex align-items-center gap-3 mb-0">
      <i class="bi bi-exclamation-triangle-fill fs-4"></i>
      <div>
        <strong>{{ $stats['pending_techs'] }} technician(s)</strong> are awaiting verification.
        <a href="{{ route('admin.technicians.pending') }}" class="alert-link ms-2">Review now →</a>
      </div>
    </div>
  </div>
  @endif
</div>

<div class="row g-3">
  {{-- Recent Bookings --}}
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold">Recent Bookings</h6>
        <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr>
              <th>Reference</th><th>Client</th><th>Technician</th><th>Service</th><th>Amount</th><th>Status</th>
            </tr></thead>
            <tbody>
              @forelse($recent_bookings as $b)
              <tr>
                <td><span class="badge bg-light text-dark">{{ $b->reference }}</span></td>
                <td>{{ $b->client?->name ?? '—' }}</td>
                <td>{{ $b->technician?->name ?? '—' }}</td>
                <td>{{ Str::limit($b->service,20) }}</td>
                <td>XAF {{ number_format($b->total_amount) }}</td>
                <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Quick Actions</h6></div>
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('admin.technicians.pending') }}" class="btn btn-warning btn-sm text-start">
          <i class="bi bi-clock-history me-2"></i> Review Pending Technicians
          @if($stats['pending_techs'])<span class="badge bg-danger float-end">{{ $stats['pending_techs'] }}</span>@endif
        </a>
        <a href="{{ route('admin.technicians') }}" class="btn btn-outline-primary btn-sm text-start">
          <i class="bi bi-person-gear me-2"></i> Manage Technicians
        </a>
        <a href="{{ route('admin.clients') }}" class="btn btn-outline-secondary btn-sm text-start">
          <i class="bi bi-people-fill me-2"></i> Manage Clients
        </a>
        <a href="{{ route('admin.bookings') }}" class="btn btn-outline-info btn-sm text-start">
          <i class="bi bi-calendar-check me-2"></i> All Bookings
        </a>
        <a href="{{ route('admin.payments') }}" class="btn btn-outline-success btn-sm text-start">
          <i class="bi bi-credit-card me-2"></i> Payments Report
        </a>
      </div>
    </div>

    {{-- Recent Payments --}}
    <div class="card">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Recent Payments</h6>
      </div>
      <ul class="list-group list-group-flush">
        @forelse($recent_payments as $p)
        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
          <div>
            <div class="small fw-semibold">{{ $p->client?->name ?? '—' }}</div>
            <div class="text-muted" style="font-size:.75rem">{{ $p->created_at->format('d M Y') }}</div>
          </div>
          <div class="text-end">
            <div class="fw-bold text-success small">XAF {{ number_format($p->amount) }}</div>
            <span class="badge bg-{{ $p->status_badge }}" style="font-size:.65rem">{{ ucfirst($p->status) }}</span>
          </div>
        </li>
        @empty
        <li class="list-group-item text-center text-muted py-3 small">No payments yet</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

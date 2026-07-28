@extends('admin.layouts.master')
@section('title','Admin Dashboard')
@section('page-title','Admin Dashboard')
@section('content')

<div class="row g-4 mb-4">
  @php
  $cards = [
    ['label'=>'Total Clients','value'=>$stats['total_clients'],'icon'=>'bi-people-fill','color'=>'#6610f2','bg'=>'rgba(102,16,242,.12)'],
    ['label'=>'Verified Technicians','value'=>$stats['total_technicians'],'icon'=>'bi-person-badge-fill','color'=>'#198754','bg'=>'rgba(25,135,84,.12)'],
    ['label'=>'Pending Technicians','value'=>$stats['pending_techs'],'icon'=>'bi-clock-history','color'=>'#ffc107','bg'=>'rgba(255,193,7,.12)'],
    ['label'=>'Pending Subscriptions','value'=>$stats['pending_subscriptions'],'icon'=>'bi-cash-coin','color'=>'#0dcaf0','bg'=>'rgba(13,202,240,.12)'],
    ['label'=>'Pending Refunds','value'=>$stats['pending_refunds'],'icon'=>'bi-arrow-counterclockwise','color'=>'#fd7e14','bg'=>'rgba(253,126,20,.12)'],
    ['label'=>'Total Bookings','value'=>$stats['total_bookings'],'icon'=>'bi-calendar-check-fill','color'=>'#0d6efd','bg'=>'rgba(13,110,253,.12)'],
  ];
  @endphp

  @foreach($cards as $c)
  <div class="col-6 col-md-4 col-lg-2">
    <div class="card stat-card h-100 p-3">
      <div class="mb-3" style="background:{{ $c['bg'] }}; color:{{ $c['color'] }}; width:56px; height:56px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:1.4rem;">
        <i class="bi {{ $c['icon'] }}"></i>
      </div>
      <div class="fw-bold fs-5">{{ $c['value'] }}</div>
      <div class="text-muted small mt-2">{{ $c['label'] }}</div>
    </div>
  </div>
  @endforeach
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0 fw-bold">Recent Bookings</h6>
          <small class="text-muted">Latest booking activity across the platform</small>
        </div>
        <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      @if($recent_bookings->isEmpty())
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
        No recent bookings available.
      </div>
      @else
      <div class="card-body p-0">
        @foreach($recent_bookings as $b)
        <div class="d-flex align-items-start gap-3 p-3 border-bottom">
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
               style="width:44px; height:44px; background:#0d6efd; font-size:1rem;">
            {{ strtoupper(substr($b->reference ?? 'B',0,1)) }}
          </div>
          <div class="flex-1 min-w-0">
            <div class="fw-semibold small">{{ $b->service ?? 'Service' }}</div>
            <div class="text-muted small">{{ $b->client?->name ?? 'Client' }} • {{ $b->technician?->name ?? 'Technician' }}</div>
            <div class="text-muted small">{{ Str::limit($b->address ?? '', 45) }}</div>
            <div class="small fw-bold text-primary mt-1">XAF {{ number_format($b->total_amount) }}</div>
          </div>
          <span class="badge bg-{{ $b->status_badge }} align-self-center">{{ ucfirst(str_replace('_',' ', $b->status)) }}</span>
        </div>
        @endforeach
      </div>
      @endif
    </div>

    <div class="card mb-4">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0 fw-bold">Pending Actions</h6>
          <small class="text-muted">Quick access to items that need admin attention</small>
        </div>
        <a href="{{ route('admin.technicians.pending') }}" class="btn btn-sm btn-outline-secondary">Manage</a>
      </div>
      <div class="card-body p-3">
        <div class="row g-3">
          <div class="col-sm-6">
            <div class="p-3 rounded-3 border h-100">
              <div class="text-muted small">Technician approvals</div>
              <div class="fw-bold fs-4">{{ $stats['pending_techs'] }}</div>
              <a href="{{ route('admin.technicians.pending') }}" class="text-decoration-none small">Review pending technicians</a>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded-3 border h-100">
              <div class="text-muted small">Subscriptions awaiting action</div>
              <div class="fw-bold fs-4">{{ $stats['pending_subscriptions'] }}</div>
              <a href="{{ route('admin.subscriptions.pending') }}" class="text-decoration-none small">View pending subscriptions</a>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded-3 border h-100">
              <div class="text-muted small">Refund requests</div>
              <div class="fw-bold fs-4">{{ $stats['pending_refunds'] }}</div>
              <a href="{{ route('admin.refunds.pending') }}" class="text-decoration-none small">Review refund claims</a>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded-3 border h-100">
              <div class="text-muted small">Completed bookings</div>
              <div class="fw-bold fs-4">{{ $stats['completed_bookings'] }}</div>
              <span class="text-muted small">Total completed orders</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-4">
      <div class="card-body d-flex align-items-center gap-3 p-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
             style="width:60px; height:60px; background:#06BBCC; font-size:1.4rem;">
          {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        <div>
          <div class="fw-bold">{{ auth()->user()->name }}</div>
          <div class="text-muted small">{{ auth()->user()->email }}</div>
          <span class="badge bg-dark">Administrator</span>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('admin.technicians') }}" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-person-gear me-1"></i> Manage Technicians
        </a>
        <a href="{{ route('admin.clients') }}" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-people-fill me-1"></i> Manage Clients
        </a>
        <a href="{{ route('admin.bookings') }}" class="btn btn-outline-info btn-sm">
          <i class="bi bi-calendar-check me-1"></i> View Bookings
        </a>
        <a href="{{ route('admin.subscriptions') }}" class="btn btn-outline-success btn-sm">
          <i class="bi bi-credit-card me-1"></i> Subscriptions
        </a>
        <a href="{{ route('admin.refunds') }}" class="btn btn-outline-warning btn-sm">
          <i class="bi bi-arrow-counterclockwise me-1"></i> Refunds
        </a>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Admin Summary</h6></div>
      <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-3">
          <div>
            <div class="text-muted small">Clients</div>
            <div class="fw-bold fs-4">{{ $stats['total_clients'] }}</div>
          </div>
          <i class="bi bi-people-fill fs-3 text-primary"></i>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-3">
          <div>
            <div class="text-muted small">Technicians</div>
            <div class="fw-bold fs-4">{{ $stats['total_technicians'] }}</div>
          </div>
          <i class="bi bi-person-badge-fill fs-3 text-success"></i>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-3">
          <div>
            <div class="text-muted small">Revenue</div>
            <div class="fw-bold fs-4">XAF {{ number_format($stats['subscription_revenue']) }}</div>
          </div>
          <i class="bi bi-cash-stack fs-3 text-warning"></i>
        </div>
        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3">
          <div>
            <div class="text-muted small">Active Subscriptions</div>
            <div class="fw-bold fs-4">{{ $stats['active_subscriptions'] }}</div>
          </div>
          <i class="bi bi-card-checklist fs-3 text-info"></i>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

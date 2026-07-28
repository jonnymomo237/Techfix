@extends('layouts.app')
@section('title','My Dashboard')
@section('page-title','My Dashboard')
@section('content')

<div class="row g-3 mb-4">
  @php
  $cards = [
    ['Total Bookings',$stats['total_bookings'],'bi-calendar-check-fill','#06BBCC','rgba(6,187,204,.1)'],
    ['Completed',$stats['completed'],'bi-check-circle-fill','#198754','rgba(25,135,84,.1)'],
    ['Pending',$stats['pending'],'bi-clock-fill','#ffc107','rgba(255,193,7,.1)'],
    ['Total Spent','XAF '.number_format($stats['total_spent']),'bi-cash-coin','#0d6efd','rgba(13,110,253,.1)'],
  ];
  @endphp
  @foreach($cards as [$label,$val,$icon,$color,$bg])
  <div class="col-6 col-md-3">
    <div class="card stat-card p-3 h-100">
      <div class="icon-box mb-3" style="background:{{ $bg }};color:{{ $color }}">
        <i class="bi {{ $icon }}"></i>
      </div>
      <div class="fw-bold fs-5">{{ $val }}</div>
      <div class="text-muted small">{{ $label }}</div>
    </div>
  </div>
  @endforeach
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Recent Bookings</h6>
        <a href="{{ route('client.bookings') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr><th>Reference</th><th>Service</th><th>Technician</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse($bookings as $b)
              <tr>
                <td class="small font-monospace">{{ $b->reference }}</td>
                <td class="small">{{ Str::limit($b->service,22) }}</td>
                <td class="small">{{ $b->technician?->name ?? '—' }}</td>
                <td class="small">{{ $b->scheduled_date?->format('d M Y') }}</td>
                <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
                <td>
                  @if($b->canBeReviewed())
                    <a href="{{ route('client.review.form', $b) }}" class="btn btn-sm btn-outline-warning">Review</a>
                  @elseif(in_array($b->status, ['pending','confirmed']) && !$b->payment)
                    <a href="{{ route('client.payment', $b) }}" class="btn btn-sm btn-success">Pay</a>
                  @endif
                </td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet. <a href="{{ route('client.technicians') }}">Find a technician!</a></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-body text-center p-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
             style="width:64px;height:64px;background:#06BBCC;font-size:1.5rem">
          {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        <h6 class="fw-bold mb-0">{{ auth()->user()->name }}</h6>
        <div class="text-muted small mb-1">{{ auth()->user()->email }}</div>
        <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1" style="color:#06BBCC"></i>{{ auth()->user()->city ?? 'Cameroon' }}</div>
      </div>
    </div>
    <div class="card">
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('client.technicians') }}" class="btn btn-primary">
          <i class="bi bi-search me-2"></i> Find a Technician
        </a>
        <a href="{{ route('client.bookings') }}" class="btn btn-outline-secondary">
          <i class="bi bi-calendar-check me-2"></i> My Bookings
        </a>
        <a href="{{ route('client.job-requests.create') }}" class="btn btn-outline-success">
          <i class="bi bi-plus-circle me-2"></i> Post a Job
        </a>
        <a href="{{ route('messages.inbox') }}" class="btn btn-outline-info">
          <i class="bi bi-chat-dots me-2"></i> Messages
        </a>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-2">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-briefcase me-2" style="color:#0d6efd"></i>My Job Requests</h6>
        <a href="{{ route('client.job-requests.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 small">
            <thead><tr><th>Title</th><th>Quotes</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse(auth()->user()->jobRequests()->latest()->take(5)->get() as $job)
              <tr>
                <td>{{ Str::limit($job->title, 20) }}</td>
                <td><span class="badge bg-info">{{ $job->devis->count() }}</span></td>
                <td><span class="badge bg-{{ $job->status === 'open' ? 'success' : ($job->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($job->status) }}</span></td>
                <td><a href="{{ route('client.job-requests.show', $job) }}" class="btn btn-xs btn-link btn-view">View</a></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-3">No jobs posted. <a href="{{ route('client.job-requests.create') }}">Post one now!</a></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-quote me-2" style="color:#198754"></i>Quotes Received</h6>
        <a href="{{ route('client.devis.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 small">
            <thead><tr><th>Technician</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse(auth()->user()->devisAsClient()->latest()->take(5)->get() as $devis)
              <tr>
                <td>{{ Str::limit($devis->technician->name, 16) }}</td>
                <td><strong>${{ number_format($devis->total_amount, 2) }}</strong></td>
                <td><span class="badge bg-{{ $devis->status === 'pending' ? 'warning' : ($devis->status === 'accepted' ? 'success' : 'danger') }}">{{ ucfirst($devis->status) }}</span></td>
                <td><a href="{{ route('devis.show', $devis) }}" class="btn btn-xs btn-link">View</a></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-3">No quotes yet. Post a job to get started!</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Technician Dashboard')
@section('page-title','My Dashboard')
@section('content')

@if(!auth()->user()->is_verified)
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
  <i class="bi bi-hourglass-split fs-4"></i>
  <div>
    <strong>Account Pending Verification</strong> — Your profile is under review by our admin team.
    You'll receive access to all features once approved. Add your services and profile details in the meantime.
  </div>
</div>
@endif

<div class="row g-3 mb-4">
  @php
  $cards = [
    ['Total Bookings',$stats['total_bookings'],'bi-calendar-check-fill','#06BBCC','rgba(6,187,204,.1)'],
    ['Pending',$stats['pending'],'bi-clock-fill','#ffc107','rgba(255,193,7,.1)'],
    ['Completed',$stats['completed'],'bi-check-circle-fill','#198754','rgba(25,135,84,.1)'],
    ['Total Earned','XAF '.number_format($stats['total_earned']),'bi-cash-coin','#0d6efd','rgba(13,110,253,.1)'],
    ['Avg Rating',$stats['avg_rating'].'★','bi-star-fill','#fd7e14','rgba(253,126,20,.1)'],
    ['Total Reviews',$stats['total_reviews'],'bi-chat-square-text-fill','#6610f2','rgba(102,16,242,.1)'],
  ];
  @endphp
  @foreach($cards as [$label,$val,$icon,$color,$bg])
  <div class="col-6 col-md-4 col-lg-2">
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
  {{-- Pending Bookings --}}
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">New Booking Requests</h6>
        <a href="{{ route('technician.bookings') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      @if($pending_bookings->isEmpty())
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
        No pending booking requests.
      </div>
      @else
      <div class="card-body p-0">
        @foreach($pending_bookings as $b)
        <div class="d-flex align-items-start gap-3 p-3 border-bottom">
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
               style="width:40px;height:40px;background:#6610f2;font-size:.9rem">
            {{ strtoupper(substr($b->client?->name ?? 'C',0,1)) }}
          </div>
          <div class="flex-1 min-w-0">
            <div class="fw-semibold small">{{ $b->client?->name }}</div>
            <div class="text-muted small">{{ $b->service }} · {{ $b->scheduled_date?->format('d M Y H:i') }}</div>
            <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($b->address, 40) }}</div>
            <div class="small fw-bold text-primary mt-1">XAF {{ number_format($b->total_amount) }}</div>
          </div>
          <div class="d-flex flex-column gap-1">
            <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
              @csrf <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-sm btn-success"><i class="bi bi-check"></i> Accept</button>
            </form>
            <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
              @csrf <input type="hidden" name="status" value="rejected">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x"></i> Reject</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
      @endif
    </div>
  </div>

  {{-- Quick Info --}}
  <div class="col-lg-5">
    <div class="card mb-3">
      <div class="card-body d-flex align-items-center gap-3 p-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
             style="width:60px;height:60px;background:#06BBCC;font-size:1.4rem;flex-shrink:0">
          {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        <div>
          <div class="fw-bold">{{ auth()->user()->name }}</div>
          <div class="text-muted small">{{ auth()->user()->city }}</div>
          @if(auth()->user()->is_verified)
            <span class="badge bg-success"><i class="bi bi-shield-check me-1"></i>Verified Pro</span>
          @else
            <span class="badge bg-warning text-dark">Pending Approval</span>
          @endif
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('technician.profile.edit') }}" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-person-gear me-1"></i> Edit My Profile
        </a>
        <a href="{{ route('technician.services') }}" class="btn btn-outline-success btn-sm">
          <i class="bi bi-plus-circle me-1"></i> Manage Services
        </a>
        <a href="{{ route('technician.earnings') }}" class="btn btn-outline-info btn-sm">
          <i class="bi bi-graph-up me-1"></i> View Earnings
        </a>
        <a href="{{ route('technician.devis.create') }}" class="btn btn-outline-warning btn-sm">
          <i class="bi bi-quote me-1"></i> Submit Quote
        </a>
        <a href="{{ route('technician.portfolio.index') }}" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-images me-1"></i> My Portfolio
        </a>
        <a href="{{ route('messages.inbox') }}" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-chat-dots me-1"></i> Messages
        </a>
      </div>
    </div>

    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Recent Activity</h6></div>
      <ul class="list-group list-group-flush">
        @forelse($recent_bookings as $b)
        <li class="list-group-item py-2">
          <div class="d-flex justify-content-between">
            <div>
              <div class="small fw-semibold">{{ $b->client?->name }}</div>
              <div class="text-muted" style="font-size:.72rem">{{ $b->service }}</div>
            </div>
            <span class="badge bg-{{ $b->status_badge }} align-self-center">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
          </div>
        </li>
        @empty
        <li class="list-group-item text-center text-muted py-4 small">No activity yet</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>

<div class="row g-3 mt-2">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-briefcase me-2" style="color:#0d6efd"></i>Available Jobs</h6>
        <a href="{{ route('technician.jobs.available') }}" class="btn btn-sm btn-outline-primary">Browse All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 small">
            <thead><tr><th>Title</th><th>Budget</th><th>Urgency</th><th></th></tr></thead>
            <tbody>
              @forelse(\App\Models\JobRequest::where('status', 'open')->latest()->take(5)->get() as $job)
              <tr>
                <td>{{ Str::limit($job->title, 18) }}</td>
                <td>${{ number_format($job->budget_min, 2) }}-${{ number_format($job->budget_max, 2) }}</td>
                <td><span class="badge bg-{{ $job->urgency === 'high' ? 'danger' : ($job->urgency === 'normal' ? 'warning' : 'info') }}">{{ ucfirst($job->urgency) }}</span></td>
                <td><a href="{{ route('client.job-requests.show', $job) }}" class="btn btn-xs btn-link btn-view">View</a></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-3">No jobs available right now</td></tr>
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
        <h6 class="mb-0 fw-bold"><i class="bi bi-quote me-2" style="color:#198754"></i>My Quotes</h6>
        <a href="{{ route('technician.devis.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 small">
            <thead><tr><th>Job</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse(auth()->user()->devisAsTechnician()->latest()->take(5)->get() as $devis)
              <tr>
                <td>{{ Str::limit($devis->jobRequest->title ?? 'N/A', 16) }}</td>
                <td><strong>${{ number_format($devis->total_amount, 2) }}</strong></td>
                <td><span class="badge bg-{{ $devis->status === 'pending' ? 'warning' : ($devis->status === 'accepted' ? 'success' : 'danger') }}">{{ ucfirst($devis->status) }}</span></td>
                <td><a href="{{ route('technician.devis.show', $devis) }}" class="btn btn-xs btn-link btn-view">View</a></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-3">No quotes submitted yet. <a href="{{ route('technician.devis.create') }}">Submit one!</a></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

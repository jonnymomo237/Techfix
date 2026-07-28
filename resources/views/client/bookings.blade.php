@extends('layouts.app')
@section('title','My Bookings')
@section('page-title','My Bookings')
@section('content')

{{-- Status Filter --}}
<div class="d-flex flex-wrap gap-2 mb-4">
  <a href="{{ route('client.bookings') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
  @foreach(\App\Models\Booking::STATUSES as $s)
  <a href="{{ route('client.bookings', ['status'=>$s]) }}"
     class="btn btn-sm {{ request('status')===$s ? 'btn-primary' : 'btn-outline-secondary' }}">
    {{ ucfirst(str_replace('_',' ',$s)) }}
  </a>
  @endforeach
</div>

@if($bookings->isEmpty())
<div class="card p-5 text-center">
  <i class="bi bi-calendar-x" style="font-size:3rem;color:#06BBCC"></i>
  <h5 class="mt-3">No bookings found</h5>
  <p class="text-muted">You haven't made any bookings yet.</p>
  <a href="{{ route('client.technicians') }}" class="btn btn-primary mx-auto" style="width:fit-content">
    <i class="bi bi-search me-1"></i> Find a Technician
  </a>
</div>
@else
<div class="d-flex flex-column gap-3">
  @foreach($bookings as $b)
  <div class="card">
    <div class="card-body">
      <div class="row align-items-start g-3">
        <div class="col-md-6">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-light text-dark font-monospace">{{ $b->reference }}</span>
            <span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
          </div>
          <h6 class="fw-bold mb-1">{{ $b->service }}</h6>
          <div class="text-muted small mb-1">
            <i class="bi bi-person-fill me-1"></i> Technician: <strong>{{ $b->technician?->name ?? 'N/A' }}</strong>
          </div>
          <div class="text-muted small mb-1">
            <i class="bi bi-calendar-event me-1"></i> {{ $b->scheduled_date?->format('D, d M Y H:i') }}
          </div>
          <div class="text-muted small">
            <i class="bi bi-geo-alt-fill me-1"></i> {{ $b->address }}
          </div>
          @if($b->rejection_reason)
          <div class="alert alert-danger py-1 px-2 mt-2 mb-0 small">
            <strong>Reason:</strong> {{ $b->rejection_reason }}
          </div>
          @endif
        </div>
        <div class="col-md-3">
          <div class="fw-bold fs-5 text-primary">XAF {{ number_format($b->total_amount) }}</div>
          <div class="text-muted small">
            Payment: {{ $b->payment ? ucfirst($b->payment->status) : 'Unpaid' }}
          </div>
          <div class="text-muted small">Booked {{ $b->created_at->diffForHumans() }}</div>
        </div>
        <div class="col-md-3 d-flex flex-column gap-2">
          @if($b->canBeReviewed())
            <a href="{{ route('client.review.form', $b) }}" class="btn btn-warning btn-sm">
              <i class="bi bi-star me-1"></i> Leave Review
            </a>
          @endif
          @if((in_array($b->status, ['pending','confirmed']) || $b->status === 'completed') && !$b->payment)
            <a href="{{ route('client.payment', $b) }}" class="btn btn-success btn-sm">
              <i class="bi bi-credit-card me-1"></i> Pay Now
            </a>
          @endif
          @if($b->canBeCancelled())
            <form action="{{ route('client.bookings.cancel', $b) }}" method="POST">
              @csrf
              <button class="btn btn-outline-danger btn-sm w-100"
                      onclick="return confirm('Cancel this booking?')">
                <i class="bi bi-x-circle me-1"></i> Cancel
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="mt-4">{{ $bookings->links() }}</div>
@endif
@endsection

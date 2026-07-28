@extends('layouts.app')
@section('title','Booking Details')
@section('page-title','Booking Details')
@section('content')

<div class="row g-3">
  <!-- Main Content -->
  <div class="col-lg-8">
    <!-- Booking Header -->
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="fw-bold mb-2">{{ $booking->service }}</h5>
            <span class="badge bg-light text-dark font-monospace">{{ $booking->reference }}</span>
          </div>
          <span class="badge bg-{{ $booking->status_badge }} fs-6">
            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
          </span>
        </div>

        <hr class="my-3">

        <!-- Booking Timeline -->
        <div class="booking-timeline mb-4">
          <h6 class="fw-bold mb-3">Status Timeline</h6>
          
          <div class="timeline">
            @php
              $statuses = ['pending', 'confirmed', 'in_progress', 'completed'];
              $statusLabels = [
                'pending' => 'Scheduled',
                'confirmed' => 'Confirmed',
                'in_progress' => 'In Progress',
                'completed' => 'Completed'
              ];
              $statusIcons = [
                'pending' => 'calendar-event',
                'confirmed' => 'check-circle',
                'in_progress' => 'hourglass-split',
                'completed' => 'check-all'
              ];
            @endphp

            @foreach($statuses as $index => $status)
              @php
                $isActive = $booking->status === $status;
                $isCompleted = in_array($booking->status, array_slice($statuses, $index));
              @endphp
              <div class="timeline-item {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}">
                <div class="timeline-marker">
                  @if($isCompleted && $status !== $booking->status)
                    <i class="bi bi-check"></i>
                  @elseif($isActive)
                    <span class="spinner-border spinner-border-sm"></span>
                  @else
                    <i class="bi bi-circle"></i>
                  @endif
                </div>
                <div class="timeline-content">
                  <h6 class="mb-1">{{ $statusLabels[$status] }}</h6>
                  <p class="text-muted small mb-0">Step {{ $index + 1 }} of {{ count($statuses) }}</p>
                </div>
              </div>
            @endforeach

            <!-- Rating Step (if completed) -->
            @if($booking->status === 'completed')
              @php
                $hasReview = $booking->review()->exists();
              @endphp
              <div class="timeline-item {{ $hasReview ? 'completed' : 'active' }}">
                <div class="timeline-marker">
                  @if($hasReview)
                    <i class="bi bi-check"></i>
                  @else
                    <span class="spinner-border spinner-border-sm"></span>
                  @endif
                </div>
                <div class="timeline-content">
                  <h6 class="mb-1">Rate Service</h6>
                  <p class="text-muted small mb-0">Optional - Share your feedback</p>
                </div>
              </div>
            @endif
          </div>
        </div>

        <hr class="my-3">

        <!-- Service & Technician Details -->
        <div class="row">
          <div class="col-md-6">
            <h6 class="fw-bold mb-2">Service Details</h6>
            <div class="text-muted small">
              <p class="mb-2">
                <strong>Service:</strong> {{ $booking->service }}
              </p>
              <p class="mb-2">
                <strong>Scheduled Date:</strong> {{ $booking->scheduled_date?->format('D, d M Y H:i') ?? 'N/A' }}
              </p>
              <p class="mb-0">
                <strong>Location:</strong> {{ $booking->address }}
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <h6 class="fw-bold mb-2">Technician Information</h6>
            <div class="d-flex gap-2 mb-3">
              @if($booking->technician?->avatar)
                <img src="{{ $booking->technician->avatar_url }}" alt="{{ $booking->technician->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
              @else
                <div class="avatar-placeholder rounded-circle" style="width: 40px; height: 40px; background: #06BBCC; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                  {{ substr($booking->technician?->name ?? 'T', 0, 1) }}
                </div>
              @endif
              <div class="text-muted small">
                <p class="mb-0"><strong>{{ $booking->technician?->name ?? 'N/A' }}</strong></p>
                <p class="mb-0">{{ $booking->technician?->email ?? '' }}</p>
                @if($booking->technician)
                  <p class="mb-0">
                    <i class="bi bi-star-fill text-warning"></i>
                    {{ number_format($booking->technician->average_rating, 1) }}
                    ({{ $booking->technician->approvedReviewsReceived()->count() }} reviews)
                  </p>
                @endif
              </div>
            </div>
          </div>
        </div>

        @if($booking->notes)
          <hr class="my-3">
          <h6 class="fw-bold mb-2">Notes</h6>
          <p class="text-muted">{{ $booking->notes }}</p>
        @endif
      </div>
    </div>

    <!-- Review Section (if completed) -->
    @if($booking->status === 'completed')
      <div class="card">
        <div class="card-body">
          @if($booking->review)
            <h6 class="fw-bold mb-3">Your Rating</h6>
            <div class="d-flex align-items-start gap-3">
              <div>
                <div class="text-warning fw-bold fs-5 mb-2">
                  {{ $booking->review->stars }}
                </div>
                <p class="text-muted small">
                  <i class="bi bi-calendar"></i> {{ $booking->review->created_at->format('d M Y') }}
                </p>
              </div>
              <div class="flex-grow-1">
                @if($booking->review->comment)
                  <p class="mb-0">{{ $booking->review->comment }}</p>
                @else
                  <p class="text-muted mb-0 small">No comment provided</p>
                @endif
              </div>
            </div>
          @else
            <h6 class="fw-bold mb-2">Rate This Service</h6>
            <p class="text-muted small mb-3">Help other clients find great technicians by sharing your experience.</p>
            <a href="{{ route('client.review.form', $booking) }}" class="btn btn-primary">
              <i class="bi bi-star me-1"></i> Leave a Rating
            </a>
          @endif
        </div>
      </div>
    @endif

    <!-- Refund Section -->
    @if($booking->refund)
      <div class="card mt-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Refund Request Status</h6>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="text-muted small mb-1">Reason: {{ $booking->refund->reason_label }}</p>
              <p class="text-muted small mb-0">Requested: {{ $booking->refund->requested_at->format('d M Y') }}</p>
            </div>
            <span class="badge bg-{{ $booking->refund->status_badge }}">{{ ucfirst($booking->refund->status) }}</span>
          </div>
          <a href="{{ route('client.refund.show', $booking->refund) }}" class="btn btn-sm btn-outline-primary mt-3">
            <i class="bi bi-info-circle me-1"></i> View Details
          </a>
        </div>
      </div>
    @elseif($booking->payment && $booking->payment->status === 'paid')
      <div class="card mt-3">
        <div class="card-body">
          <h6 class="fw-bold mb-2">Not Satisfied?</h6>
          <p class="text-muted small mb-3">If you're not satisfied with the service, you can request a refund.</p>
          <a href="{{ route('client.refund.form', $booking) }}" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-cash-refund me-1"></i> Request Refund
          </a>
        </div>
      </div>
    @endif
  </div>

  <!-- Sidebar -->
  <div class="col-lg-4">
    <!-- Payment Summary -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Payment Summary</h6>
        
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted small">Service Amount:</span>
          <span class="small">XAF {{ number_format($booking->total_amount) }}</span>
        </div>
        
        <hr class="my-2">
        
        <div class="d-flex justify-content-between mb-3">
          <strong>Total:</strong>
          <strong class="text-primary">XAF {{ number_format($booking->total_amount) }}</strong>
        </div>

        @if($booking->payment)
          <div class="alert alert-{{ $booking->payment->status === 'paid' ? 'success' : 'warning' }} py-2 px-3 mb-0 small">
            <i class="bi bi-info-circle me-1"></i>
            <strong>Status:</strong> {{ ucfirst($booking->payment->status) }}
            @if($booking->payment->paid_at)
              <br>
              <strong>Paid:</strong> {{ $booking->payment->paid_at->format('d M Y H:i') }}
            @endif
          </div>
        @else
          @if(in_array($booking->status, ['pending','confirmed']))
            <a href="{{ route('client.payment', $booking) }}" class="btn btn-success btn-sm w-100">
              <i class="bi bi-credit-card me-1"></i> Pay Now
            </a>
          @else
            <div class="alert alert-info py-2 px-3 mb-0 small">
              <i class="bi bi-info-circle me-1"></i> Payment not yet processed
            </div>
          @endif
        @endif
      </div>
    </div>

    <!-- Actions -->
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Actions</h6>
        
        <div class="d-flex flex-column gap-2">
          @if($booking->canBeCancelled())
            <form action="{{ route('client.bookings.cancel', $booking) }}" method="POST">
              @csrf
              <button class="btn btn-outline-danger btn-sm w-100"
                      onclick="return confirm('Are you sure you want to cancel this booking?')">
                <i class="bi bi-x-circle me-1"></i> Cancel Booking
              </button>
            </form>
          @endif
          
          @if($booking->canBeReviewed())
            <a href="{{ route('client.review.form', $booking) }}" class="btn btn-warning btn-sm w-100">
              <i class="bi bi-star me-1"></i> Rate Service
            </a>
          @endif

          <a href="{{ route('client.bookings') }}" class="btn btn-outline-secondary btn-sm w-100">
            <i class="bi bi-arrow-left me-1"></i> Back to Bookings
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .timeline {
    position: relative;
    padding-left: 2rem;
  }

  .timeline::before {
    content: '';
    position: absolute;
    left: 0.4rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e0e0e0;
  }

  .timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
  }

  .timeline-item.completed .timeline-marker {
    background-color: #06BBCC;
    border-color: #06BBCC;
    color: white;
  }

  .timeline-item.completed::before,
  .timeline-item.active::before {
    background-color: #06BBCC;
  }

  .timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    background-color: white;
    border: 2px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    color: #999;
  }

  .timeline-item.active .timeline-marker {
    background-color: #06BBCC;
    border-color: #06BBCC;
    color: white;
  }

  .timeline-content {
    padding-top: 0.25rem;
  }

  .timeline-content h6 {
    color: #333;
    margin-bottom: 0.25rem;
  }

  .timeline-item.active .timeline-content h6 {
    color: #06BBCC;
  }

  .avatar-placeholder {
    font-size: 0.875rem;
  }
</style>

@endsection

@extends('layouts.app')
@section('title','Refund Details')
@section('page-title','Refund Request Details')
@section('content')

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="fw-bold mb-2">Refund Request #{{ $refund->id }}</h5>
            <p class="text-muted small mb-0">Booking: {{ $refund->booking->reference }}</p>
          </div>
          <span class="badge bg-{{ $refund->status_badge }} fs-6">{{ ucfirst($refund->status) }}</span>
        </div>

        <hr class="my-3">

        <!-- Request Details -->
        <h6 class="fw-bold mb-3">Request Details</h6>
        <div class="row mb-3">
          <div class="col-md-6">
            <p class="text-muted small mb-1">Service</p>
            <p class="mb-3">{{ $refund->booking->service }}</p>
            
            <p class="text-muted small mb-1">Refund Reason</p>
            <p class="mb-3">{{ $refund->reason_label }}</p>
          </div>
          <div class="col-md-6">
            <p class="text-muted small mb-1">Requested Date</p>
            <p class="mb-3">{{ $refund->requested_at->format('d M Y H:i') }}</p>
            
            <p class="text-muted small mb-1">Status</p>
            <p class="mb-3"><span class="badge bg-{{ $refund->status_badge }}">{{ ucfirst($refund->status) }}</span></p>
          </div>
        </div>

        <hr class="my-3">

        <!-- Description -->
        <h6 class="fw-bold mb-2">Description</h6>
        <p class="text-muted">{{ $refund->description }}</p>

        @if($refund->admin_notes)
          <hr class="my-3">
          <h6 class="fw-bold mb-2">Admin Response</h6>
          <div class="alert alert-{{ $refund->isRejected() ? 'danger' : 'success' }} mb-0">
            {{ $refund->admin_notes }}
          </div>
        @endif

        @if($refund->processed_at)
          <hr class="my-3">
          <p class="text-muted small">
            <i class="bi bi-check-circle me-1"></i>
            Processed on {{ $refund->processed_at->format('d M Y H:i') }}
          </p>
        @endif
      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="col-lg-4">
    <!-- Refund Summary -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Refund Summary</h6>
        
        <div class="d-flex justify-content-between mb-2">
          <span class="text-muted small">Original Amount:</span>
          <span class="small">XAF {{ number_format($refund->booking->total_amount) }}</span>
        </div>
        
        <hr class="my-2">
        
        <div class="d-flex justify-content-between mb-3">
          <strong>Refund Amount:</strong>
          <strong class="text-primary">XAF {{ number_format($refund->amount) }}</strong>
        </div>

        <div class="alert alert-{{ $refund->isPending() ? 'warning' : ($refund->isApproved() ? 'info' : ($refund->isCompleted() ? 'success' : 'danger')) }} py-2 px-3 mb-0 small">
          <i class="bi bi-info-circle me-1"></i>
          @if($refund->isPending())
            <strong>Status:</strong> Awaiting admin review
          @elseif($refund->isApproved())
            <strong>Status:</strong> Approved - Processing refund
          @elseif($refund->isCompleted())
            <strong>Status:</strong> Refund completed - Check your payment method
          @else
            <strong>Status:</strong> Refund rejected
          @endif
        </div>
      </div>
    </div>

    <!-- Booking Details -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-2">Booking Information</h6>
        <div class="small text-muted">
          <p class="mb-2">
            <strong>Reference:</strong><br>
            {{ $refund->booking->reference }}
          </p>
          <p class="mb-2">
            <strong>Service Date:</strong><br>
            {{ $refund->booking->scheduled_date?->format('d M Y H:i') ?? 'N/A' }}
          </p>
          <p class="mb-2">
            <strong>Status:</strong><br>
            {{ ucfirst(str_replace('_', ' ', $refund->booking->status)) }}
          </p>
          <p class="mb-0">
            <strong>Technician:</strong><br>
            {{ $refund->booking->technician?->name ?? 'N/A' }}
          </p>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Actions</h6>
        
        <div class="d-flex flex-column gap-2">
          @if($refund->isPending())
            <button type="button" class="btn btn-outline-danger btn-sm"
                    onclick="cancelRefund({{ $refund->id }})">
              <i class="bi bi-x-circle me-1"></i> Cancel Request
            </button>
          @endif
          
          <a href="{{ route('client.bookings.show', $refund->booking) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> View Booking
          </a>

          <a href="{{ route('client.refunds.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-list me-1"></i> All Refunds
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="cancelRefundForm" method="POST" style="display:none;">
  @csrf
  @method('DELETE')
</form>

<script>
  function cancelRefund(refundId) {
    if (confirm('Are you sure you want to cancel this refund request?')) {
      const form = document.getElementById('cancelRefundForm');
      form.action = `/client/refunds/${refundId}`;
      form.submit();
    }
  }
</script>

@endsection

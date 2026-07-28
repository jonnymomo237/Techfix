@extends('layouts.app')
@section('title','My Refund Requests')
@section('page-title','My Refund Requests')
@section('content')

@if($refunds->isEmpty())
  <div class="card p-5 text-center">
    <i class="bi bi-inbox" style="font-size:3rem;color:#06BBCC"></i>
    <h5 class="mt-3">No refund requests yet</h5>
    <p class="text-muted">You haven't submitted any refund requests.</p>
    <a href="{{ route('client.bookings') }}" class="btn btn-primary mx-auto" style="width:fit-content">
      <i class="bi bi-arrow-left me-1"></i> Back to Bookings
    </a>
  </div>
@else
<div class="d-flex flex-column gap-3">
  @foreach($refunds as $refund)
  <div class="card">
    <div class="card-body">
      <div class="row align-items-start g-3">
        <div class="col-md-6">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="badge bg-light text-dark font-monospace">{{ $refund->booking->reference }}</span>
            <span class="badge bg-{{ $refund->status_badge }}">{{ ucfirst($refund->status) }}</span>
          </div>
          <h6 class="fw-bold mb-1">{{ $refund->booking->service }}</h6>
          <div class="text-muted small mb-2">
            <p class="mb-1"><strong>Reason:</strong> {{ $refund->reason_label }}</p>
            <p class="mb-0"><strong>Requested:</strong> {{ $refund->requested_at->format('d M Y H:i') }}</p>
          </div>
          <p class="text-muted small mb-0">{{ Str::limit($refund->description, 80) }}</p>
        </div>
        <div class="col-md-3">
          <div class="fw-bold fs-5 text-primary">XAF {{ number_format($refund->amount) }}</div>
          <div class="text-muted small">Booking: {{ $refund->booking->reference }}</div>
          @if($refund->processed_at)
            <div class="text-muted small">
              <i class="bi bi-check"></i> Processed {{ $refund->processed_at->format('d M Y') }}
            </div>
          @endif
        </div>
        <div class="col-md-3">
          <a href="{{ route('client.refund.show', $refund) }}" class="btn btn-sm btn-outline-primary w-100">
            <i class="bi bi-eye me-1"></i> View Details
          </a>
          @if($refund->isPending())
            <button type="button" class="btn btn-sm btn-outline-danger w-100 mt-2" 
                    onclick="cancelRefund({{ $refund->id }})">
              <i class="bi bi-x me-1"></i> Cancel Request
            </button>
          @endif
        </div>
      </div>

      @if($refund->admin_notes && !$refund->isPending())
        <div class="alert alert-{{ $refund->isRejected() ? 'danger' : 'info' }} py-2 px-3 mt-3 mb-0 small">
          <strong>Admin Response:</strong> {{ $refund->admin_notes }}
        </div>
      @endif
    </div>
  </div>
  @endforeach
</div>

<div class="mt-4">{{ $refunds->links() }}</div>
@endif

<!-- Cancel Refund Modal -->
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

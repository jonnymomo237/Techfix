@extends('admin.layouts.master')
@section('title','Subscription Details')
@section('page-title','Subscription Details')
@section('content')

<div class="row">
  <div class="col-lg-8 mb-4">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Subscription Information</h5>
        <span class="badge bg-{{ $subscription->getStatusBadgeClass() }} fs-6">{{ $subscription->getStatusLabel() }}</span>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="text-muted small">Technician</label>
            <p class="fw-bold mb-0">{{ $subscription->technician?->name ?? '—' }}</p>
            <p class="text-muted small mb-0">{{ $subscription->technician?->email }}</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Subscription Plan</label>
            <p class="fw-bold mb-0">
              <span class="badge bg-info">{{ ucfirst($subscription->plan_type) }}</span>
            </p>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="text-muted small">Amount</label>
            <p class="fw-bold mb-0">XAF {{ number_format($subscription->amount) }}</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Payment Method</label>
            <p class="fw-bold mb-0">{{ ucfirst(str_replace('_', ' ', $subscription->payment_method ?? 'N/A')) }}</p>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="text-muted small">Active Since</label>
            <p class="fw-bold mb-0">{{ $subscription->starts_at?->format('d M Y H:i') ?? '—' }}</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Expires On</label>
            <p class="fw-bold mb-0">{{ $subscription->ends_at?->format('d M Y H:i') ?? '—' }}</p>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="text-muted small">Payment Date</label>
            <p class="fw-bold mb-0">{{ $subscription->paid_at?->format('d M Y H:i') ?? 'Pending' }}</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Days Remaining</label>
            <p class="fw-bold mb-0">
              @if($subscription->daysRemaining() !== null)
                <span class="badge bg-{{ $subscription->isExpired() ? 'danger' : 'success' }}">
                  {{ $subscription->daysRemaining() }} days
                </span>
              @else
                <span class="text-muted">—</span>
              @endif
            </p>
          </div>
        </div>

        @if($subscription->transaction_id)
        <div class="mb-3">
          <label class="text-muted small">Transaction ID</label>
          <p class="font-monospace small bg-light p-2 rounded mb-0">{{ $subscription->transaction_id }}</p>
        </div>
        @endif

        @if($subscription->notes)
        <div class="mb-3">
          <label class="text-muted small">Notes</label>
          <p class="text-muted mb-0">{{ $subscription->notes }}</p>
        </div>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-4">
    {{-- Admin Actions --}}
    @if($subscription->status === 'pending')
    <div class="card border-warning mb-3">
      <div class="card-header bg-warning bg-opacity-10 text-dark py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Approval Required</h6>
      </div>
      <div class="card-body">
        <p class="small text-muted mb-3">Verify payment received and approve this subscription to make the technician visible on the platform.</p>

        <form action="{{ route('admin.subscriptions.approve', $subscription->id) }}" method="POST" class="mb-2">
          @csrf
          <div class="mb-3">
            <label class="form-label small">Admin Notes</label>
            <textarea name="notes" class="form-control form-control-sm" rows="3" placeholder="Optional notes about this subscription..."></textarea>
          </div>
          <button type="submit" class="btn btn-success btn-sm w-100">
            <i class="bi bi-check-circle me-1"></i>Approve Subscription
          </button>
        </form>

        <form action="{{ route('admin.subscriptions.reject', $subscription->id) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label small">Rejection Reason *</label>
            <textarea name="rejection_reason" class="form-control form-control-sm" rows="3" placeholder="Why are you rejecting this subscription?" required></textarea>
          </div>
          <button type="submit" class="btn btn-danger btn-sm w-100">
            <i class="bi bi-x-circle me-1"></i>Reject Subscription
          </button>
        </form>
      </div>
    </div>
    @elseif($subscription->status === 'active')
    <div class="card border-success mb-3">
      <div class="card-header bg-success bg-opacity-10 text-dark py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-check-circle me-2"></i>Active Subscription</h6>
      </div>
      <div class="card-body">
        <p class="small text-muted mb-3">This technician's profile is visible to clients and can receive bookings.</p>

        <form action="{{ route('admin.subscriptions.extend', $subscription->id) }}" method="POST" class="mb-2">
          @csrf
          <div class="mb-3">
            <label class="form-label small">Extend by (days) *</label>
            <input type="number" name="extension_days" class="form-control form-control-sm" min="1" max="365" value="30" required>
          </div>
          <button type="submit" class="btn btn-info btn-sm w-100">
            <i class="bi bi-arrow-repeat me-1"></i>Extend Subscription
          </button>
        </form>

        <form action="{{ route('admin.subscriptions.delete', $subscription->id) }}" method="POST" onsubmit="return confirm('Are you sure? This will deactivate the technician profile.');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-outline-danger btn-sm w-100">
            <i class="bi bi-trash me-1"></i>Cancel Subscription
          </button>
        </form>
      </div>
    </div>
    @else
    <div class="card border-secondary mb-3">
      <div class="card-header bg-secondary bg-opacity-10 text-dark py-3">
        <h6 class="mb-0 fw-bold">{{ $subscription->getStatusLabel() }}</h6>
      </div>
      <div class="card-body">
        <p class="small text-muted mb-3">This subscription is {{ strtolower($subscription->getStatusLabel()) }}. The technician cannot receive bookings.</p>
        <a href="{{ route('admin.subscriptions') }}" class="btn btn-sm btn-outline-secondary w-100">Back to List</a>
      </div>
    </div>
    @endif

    {{-- Technician Info Card --}}
    @if($subscription->technician)
    <div class="card">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Technician Profile</h6>
      </div>
      <div class="card-body">
        <div class="mb-2">
          <strong>{{ $subscription->technician->name }}</strong>
          <p class="small text-muted mb-0">{{ $subscription->technician->email }}</p>
        </div>
        <div class="mb-2">
          <p class="small"><span class="fw-bold">Phone:</span> {{ $subscription->technician->phone ?? '—' }}</p>
        </div>
        <div class="mb-2">
          <p class="small"><span class="fw-bold">City:</span> {{ $subscription->technician->city ?? '—' }}</p>
        </div>
        <div class="mb-3">
          <p class="small"><span class="fw-bold">Verified:</span> 
            @if($subscription->technician->is_verified)
              <span class="badge bg-success">Yes</span>
            @else
              <span class="badge bg-warning">No</span>
            @endif
          </p>
        </div>
        <a href="{{ route('admin.technicians.view', $subscription->technician->id) }}" class="btn btn-sm btn-outline-primary w-100">View Full Profile</a>
      </div>
    </div>
    @endif
  </div>
</div>

@endsection

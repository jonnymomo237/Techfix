@extends('admin.layouts.master')
@section('title','Refund Details')
@section('page-title','Refund Request #' . $refund->id)
@section('content')
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h5 class="fw-bold mb-2">Refund Request #{{ $refund->id }}</h5>
            <p class="text-muted small mb-0">Client: <strong>{{ $refund->client->name }}</strong></p>
          </div>
          <span class="badge bg-{{ $refund->status_badge }} fs-6">{{ ucfirst($refund->status) }}</span>
        </div>

        <hr class="my-3">

        <!-- Request Details -->
        <h6 class="fw-bold mb-3">Request Details</h6>
        <div class="row mb-3">
          <div class="col-md-6">
            <p class="text-muted small mb-1">Reason</p>
            <p class="mb-3">{{ $refund->reason_label }}</p>
            
            <p class="text-muted small mb-1">Requested Date</p>
            <p class="mb-0">{{ $refund->requested_at->format('d M Y H:i') }}</p>
          </div>
          <div class="col-md-6">
            <p class="text-muted small mb-1">Amount</p>
            <p class="mb-3"><strong class="text-primary">XAF {{ number_format($refund->amount) }}</strong></p>
            
            @if($refund->processed_at)
              <p class="text-muted small mb-1">Processed Date</p>
              <p class="mb-0">{{ $refund->processed_at->format('d M Y H:i') }}</p>
            @endif
          </div>
        </div>

        <hr class="my-3">

        <!-- Description -->
        <h6 class="fw-bold mb-2">Description</h6>
        <p>{{ $refund->description }}</p>

        <hr class="my-3">

        <!-- Booking Details -->
        <h6 class="fw-bold mb-2">Booking Information</h6>
        <div class="row small">
          <div class="col-md-6">
            <p class="text-muted mb-1"><strong>Reference:</strong> {{ $refund->booking->reference }}</p>
            <p class="text-muted mb-1"><strong>Service:</strong> {{ $refund->booking->service }}</p>
            <p class="text-muted mb-0"><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $refund->booking->status)) }}</p>
          </div>
          <div class="col-md-6">
            <p class="text-muted mb-1"><strong>Technician:</strong> {{ $refund->booking->technician?->name ?? 'N/A' }}</p>
            <p class="text-muted mb-1"><strong>Amount:</strong> XAF {{ number_format($refund->booking->total_amount) }}</p>
            <p class="text-muted mb-0"><strong>Scheduled:</strong> {{ $refund->booking->scheduled_date?->format('d M Y H:i') ?? 'N/A' }}</p>
          </div>
        </div>

        @if($refund->admin_notes)
          <hr class="my-3">
          <h6 class="fw-bold mb-2">Admin Notes</h6>
          <p class="mb-0">{{ $refund->admin_notes }}</p>
        @endif
      </div>
    </div>

    <!-- Admin Actions -->
    @if($refund->isPending())
      <div class="card mt-3">
        <div class="card-header bg-white py-3">
          <h6 class="mb-0 fw-bold">Admin Actions</h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3 mb-md-0">
              <h6 class="fw-bold mb-2">Approve Refund</h6>
              <form action="{{ route('admin.refunds.approve', $refund->id) }}" method="POST">
                @csrf
                <div class="mb-2">
                  <label for="approve_notes" class="form-label small">Notes (optional)</label>
                  <textarea name="admin_notes" id="approve_notes" class="form-control form-control-sm" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success btn-sm w-100">
                  <i class="bi bi-check-circle me-1"></i> Approve Refund
                </button>
              </form>
            </div>
            <div class="col-md-6">
              <h6 class="fw-bold mb-2">Reject Refund</h6>
              <form action="{{ route('admin.refunds.reject', $refund->id) }}" method="POST">
                @csrf
                <div class="mb-2">
                  <label for="reject_notes" class="form-label small">Rejection Reason</label>
                  <textarea name="admin_notes" id="reject_notes" class="form-control form-control-sm" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Reject this refund?')">
                  <i class="bi bi-x-circle me-1"></i> Reject Refund
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @elseif($refund->isApproved())
      <div class="card mt-3">
        <div class="card-header bg-white py-3">
          <h6 class="mb-0 fw-bold">Mark as Completed</h6>
        </div>
        <div class="card-body">
          <p class="text-muted small mb-3">Once you've processed the refund to the client's account, mark it as completed.</p>
          <form action="{{ route('admin.refunds.complete', $refund->id) }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="complete_notes" class="form-label small">Processing Notes (optional)</label>
              <textarea name="admin_notes" id="complete_notes" class="form-control form-control-sm" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">
              <i class="bi bi-check2-all me-1"></i> Mark as Completed
            </button>
          </form>
        </div>
      </div>
    @endif
  </div>

  <!-- Sidebar -->
  <div class="col-lg-4">
    <!-- Client Info -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Client Information</h6>
        <div class="d-flex gap-2 mb-3">
          @if($refund->client->avatar)
            <img src="{{ $refund->client->avatar_url }}" alt="{{ $refund->client->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
          @else
            <div class="avatar-placeholder rounded-circle" style="width: 40px; height: 40px; background: #06BBCC; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
              {{ substr($refund->client->name, 0, 1) }}
            </div>
          @endif
          <div class="small">
            <p class="mb-0"><strong>{{ $refund->client->name }}</strong></p>
            <p class="text-muted mb-0">{{ $refund->client->email }}</p>
            <p class="text-muted mb-0">{{ $refund->client->phone }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Refund Summary -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Refund Summary</h6>
        
        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
          <div>
            <p class="text-muted small mb-0">Requested Amount</p>
            <h5 class="fw-bold mb-0 text-primary">XAF {{ number_format($refund->amount) }}</h5>
          </div>
          <div class="text-end">
            <p class="text-muted small mb-0">Status</p>
            <p class="fw-bold mb-0">
              <span class="badge bg-{{ $refund->status_badge }}">{{ ucfirst($refund->status) }}</span>
            </p>
          </div>
        </div>

        <div class="small text-muted">
          <p class="mb-2">
            <i class="bi bi-calendar-event me-1"></i>
            <strong>Requested:</strong> {{ $refund->requested_at->diffForHumans() }}
          </p>
          @if($refund->processed_at)
            <p class="mb-0">
              <i class="bi bi-check-circle me-1"></i>
              <strong>Processed:</strong> {{ $refund->processed_at->diffForHumans() }}
            </p>
          @endif
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Actions</h6>
        
        <div class="d-flex flex-column gap-2 small">
          <a href="{{ route('admin.refunds.view', $refund->id) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-box me-1"></i> View Booking
          </a>
          <a href="{{ route('admin.refunds') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list me-1"></i> All Refunds
          </a>
          @if($refund->isPending())
            <form action="{{ route('admin.refunds.delete', $refund->id) }}" method="POST">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this refund request?')">
                <i class="bi bi-trash me-1"></i> Delete
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

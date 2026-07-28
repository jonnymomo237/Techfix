@extends('layouts.app')
@section('title','My Bookings')
@section('page-title','My Bookings')
@section('content')

<div class="d-flex flex-wrap gap-2 mb-4">
  <a href="{{ route('technician.bookings') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
  @foreach(\App\Models\Booking::STATUSES as $s)
  <a href="{{ route('technician.bookings', ['status'=>$s]) }}"
     class="btn btn-sm {{ request('status')===$s ? 'btn-primary' : 'btn-outline-secondary' }}">
    {{ ucfirst(str_replace('_',' ',$s)) }}
  </a>
  @endforeach
</div>

@if($bookings->isEmpty())
<div class="card p-5 text-center">
  <i class="bi bi-calendar2-x" style="font-size:3rem;color:#06BBCC"></i>
  <h5 class="mt-3">No bookings</h5>
  <p class="text-muted">No bookings match your filter.</p>
</div>
@else
<div class="d-flex flex-column gap-3">
  @foreach($bookings as $b)
  <div class="card">
    <div class="card-body">
      <div class="row g-3 align-items-start">
        <div class="col-md-6">
          <div class="d-flex justify-content-between mb-2">
            <span class="badge bg-light text-dark font-monospace small">{{ $b->reference }}</span>
            <span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
          </div>
          <h6 class="fw-bold mb-1">{{ $b->service }}</h6>
          <div class="text-muted small mb-1">
            <i class="bi bi-person-fill me-1"></i> <strong>{{ $b->client?->name }}</strong> · {{ $b->client?->phone }}
          </div>
          <div class="text-muted small mb-1">
            <i class="bi bi-calendar-event me-1"></i> {{ $b->scheduled_date?->format('D, d M Y H:i') }}
          </div>
          <div class="text-muted small mb-1">
            <i class="bi bi-geo-alt-fill me-1"></i> {{ $b->address }}
          </div>
          @if($b->notes)
          <div class="text-muted small bg-light rounded p-2 mt-2">
            <i class="bi bi-chat-left-text me-1"></i> {{ $b->notes }}
          </div>
          @endif
          @if($b->rejection_reason)
          <div class="alert alert-danger py-1 px-2 mt-2 mb-0 small">
            Rejection reason: {{ $b->rejection_reason }}
          </div>
          @endif
        </div>
        <div class="col-md-3">
          <div class="fw-bold text-primary fs-5">XAF {{ number_format($b->total_amount) }}</div>
          <div class="text-muted small">Booked {{ $b->created_at->diffForHumans() }}</div>
        </div>
        <div class="col-md-3">
          @if($b->status === 'pending')
          <div class="d-flex flex-column gap-2">
            <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
              @csrf <input type="hidden" name="status" value="confirmed">
              <button class="btn btn-success btn-sm w-100"><i class="bi bi-check-circle me-1"></i> Accept</button>
            </form>
            <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $b->id }}">
              <i class="bi bi-x-circle me-1"></i> Reject
            </button>
          </div>
          @elseif($b->status === 'confirmed')
          <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
            @csrf <input type="hidden" name="status" value="in_progress">
            <button class="btn btn-info btn-sm w-100"><i class="bi bi-play-circle me-1"></i> Start Job</button>
          </form>
          @elseif($b->status === 'in_progress')
          <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
            @csrf <input type="hidden" name="status" value="completed">
            <button class="btn btn-success btn-sm w-100" onclick="return confirm('Mark as completed?')">
              <i class="bi bi-check2-all me-1"></i> Mark Completed
            </button>
          </form>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Reject Modal --}}
  @if($b->status === 'pending')
  <div class="modal fade" id="rejectModal{{ $b->id }}" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h6 class="modal-title fw-bold">Reject Booking</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action="{{ route('technician.bookings.status', $b) }}" method="POST">
          @csrf
          <input type="hidden" name="status" value="rejected">
          <div class="modal-body">
            <label class="form-label small fw-semibold">Reason for rejection (optional)</label>
            <textarea name="rejection_reason" class="form-control" rows="3"
                      placeholder="Explain why you're rejecting this booking..."></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger btn-sm">Confirm Rejection</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
  @endforeach
</div>

<div class="mt-4">{{ $bookings->links() }}</div>
@endif
@endsection

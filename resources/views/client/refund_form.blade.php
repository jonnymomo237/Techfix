@extends('layouts.app')
@section('title','Request Refund')
@section('page-title','Request Refund')
@section('content')

<div class="row g-3 justify-content-center">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Refund Request for Booking {{ $booking->reference }}</h5>
        
        <div class="alert alert-info mb-4">
          <i class="bi bi-info-circle me-2"></i>
          <strong>Note:</strong> Please provide details about why you're requesting a refund. Our support team will review and respond within 2-3 business days.
        </div>

        <!-- Booking Summary -->
        <div class="mb-4 p-3 bg-light rounded">
          <h6 class="fw-bold mb-2">Booking Details</h6>
          <div class="row">
            <div class="col-6">
              <p class="small mb-1"><strong>Service:</strong></p>
              <p class="text-muted small">{{ $booking->service }}</p>
            </div>
            <div class="col-6">
              <p class="small mb-1"><strong>Amount:</strong></p>
              <p class="text-muted small">XAF {{ number_format($booking->total_amount) }}</p>
            </div>
            <div class="col-6">
              <p class="small mb-1"><strong>Status:</strong></p>
              <p class="text-muted small">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</p>
            </div>
            <div class="col-6">
              <p class="small mb-1"><strong>Date:</strong></p>
              <p class="text-muted small">{{ $booking->scheduled_date?->format('d M Y H:i') }}</p>
            </div>
          </div>
        </div>

        <form action="{{ route('client.refund.store', $booking) }}" method="POST">
          @csrf

          <!-- Reason -->
          <div class="mb-3">
            <label for="reason" class="form-label fw-bold">Reason for Refund <span class="text-danger">*</span></label>
            <select name="reason" id="reason" class="form-select @error('reason') is-invalid @enderror" required>
              <option value="">-- Select a reason --</option>
              @foreach(\App\Models\Refund::REASONS as $key => $label)
                <option value="{{ $key }}" {{ old('reason') === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
            @error('reason')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label for="description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                      rows="4" placeholder="Please explain why you're requesting a refund..." required>{{ old('description') }}</textarea>
            <small class="text-muted">Minimum 10 characters</small>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Refund Amount (informational) -->
          <div class="mb-4 p-3 bg-primary-light rounded border border-primary">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="small mb-1 text-muted">Refund Amount</p>
                <h5 class="fw-bold mb-0 text-primary">XAF {{ number_format($booking->total_amount) }}</h5>
              </div>
              <i class="bi bi-info-circle text-primary" style="font-size: 1.5rem;"></i>
            </div>
          </div>

          <!-- Buttons -->
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i> Submit Refund Request
            </button>
            <a href="{{ route('client.bookings.show', $booking) }}" class="btn btn-outline-secondary">
              Cancel
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Info Box -->
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">About Refunds</h6>
        <div class="small text-muted">
          <p class="mb-2">
            <i class="bi bi-clock-history me-2"></i>
            <strong>Processing Time:</strong> 2-3 business days
          </p>
          <p class="mb-2">
            <i class="bi bi-shield-check me-2"></i>
            <strong>Safety:</strong> Your refund is protected by our policies
          </p>
          <p class="mb-0">
            <i class="bi bi-question-circle me-2"></i>
            <strong>Questions?</strong> <a href="{{ route('home') }}" class="text-primary">Contact Support</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

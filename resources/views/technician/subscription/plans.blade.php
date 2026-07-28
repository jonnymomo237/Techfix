@extends('layouts.app')
@section('title','Subscription Plans')
@section('page-title','Subscription Plans')
@section('content')

<div class="row mb-4">
  <div class="col-12">
    <div class="alert alert-info">
      <i class="bi bi-info-circle me-2"></i>
      <strong>How it works:</strong> Choose a plan and payment method below. Your profile will be visible to clients once your subscription is active.
    </div>
  </div>
</div>

<div class="row">
  @foreach($plans as $plan)
  <div class="col-md-6 col-lg-4 mb-4">
    <div class="card h-100 {{ $plan['type'] === 'yearly' ? 'border-primary shadow-lg' : 'border-secondary' }}">
      @if($plan['type'] === 'yearly')
      <div class="position-absolute top-0 start-50 translate-middle-x">
        <span class="badge bg-danger">BEST VALUE</span>
      </div>
      @endif

      <div class="card-body text-center pt-4">
        <h5 class="card-title fw-bold mb-2">{{ $plan['name'] }}</h5>
        <p class="text-muted small mb-3">{{ $plan['duration'] }}</p>

        <div class="mb-4">
          <span class="display-4 fw-bold">XAF {{ number_format($plan['price']) }}</span>
          <div class="small text-muted">{{ $plan['currency'] }} {{ $plan['type'] === 'monthly' ? 'per month' : 'per year' }}</div>
        </div>

        <ul class="list-unstyled mb-4">
          @foreach($plan['features'] as $feature)
          <li class="mb-2">
            <i class="bi bi-check-circle text-success me-2"></i>
            <small>{{ $feature }}</small>
          </li>
          @endforeach
        </ul>

        <form action="{{ route('technician.subscription.purchase') }}" method="POST" class="mb-2">
          @csrf
          <input type="hidden" name="plan_type" value="{{ $plan['type'] }}">

          <label class="form-label fw-bold small d-block mb-2">Choose Payment Method</label>
          <div class="mb-3">
            <select name="payment_method" class="form-select form-select-sm" required>
              <option value="">-- Select Payment Method --</option>
              <option value="stripe">💳 Stripe Card Payment</option>
              <option value="mobile_money">📱 Mobile Money</option>
              <option value="bank_transfer">🏦 Bank Transfer</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-credit-card me-1"></i>Get {{ $plan['name'] }}
          </button>
        </form>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="row mt-5">
  <div class="col-12">
    <div class="card bg-light">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Frequently Asked Questions</h5>

        <div class="mb-3">
          <strong class="small">Q: Can I cancel my subscription?</strong>
          <p class="small text-muted mb-0">A: Yes, you can cancel anytime. However, subscription fees are non-refundable once paid.</p>
        </div>

        <div class="mb-3">
          <strong class="small">Q: What happens when my subscription expires?</strong>
          <p class="small text-muted mb-0">A: Your profile will become hidden from clients and you won't receive new bookings. However, you can still complete any existing bookings and earn from them.</p>
        </div>

        <div class="mb-3">
          <strong class="small">Q: Do I pay commission on bookings?</strong>
          <p class="small text-muted mb-0">A: No! There are no per-booking commissions. You keep 100% of what clients pay you. The subscription is the only fee.</p>
        </div>

        <div class="mb-3">
          <strong class="small">Q: Can I upgrade from monthly to yearly?</strong>
          <p class="small text-muted mb-0">A: Yes, you can purchase a yearly plan anytime. The new plan will extend your subscription period.</p>
        </div>

        <div>
          <strong class="small">Q: Which payment method should I use?</strong>
          <p class="small text-muted mb-0">A: Stripe is instant. Mobile money and bank transfer may require admin verification (24-48 hours).</p>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

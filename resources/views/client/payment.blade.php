@extends('layouts.app')
@section('title','Payment')
@section('page-title','Secure Payment')
@section('content')
<div class="row justify-content-center">
<div class="col-md-7 col-lg-6">
  {{-- Order Summary --}}
  <div class="card mb-4">
    <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Order Summary</h6></div>
    <div class="card-body">
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Reference</span>
        <span class="font-monospace small fw-semibold">{{ $booking->reference }}</span>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Service</span>
        <span>{{ $booking->service }}</span>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Technician</span>
        <span>{{ $booking->technician?->name }}</span>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Date</span>
        <span>{{ $booking->scheduled_date?->format('D, d M Y H:i') }}</span>
      </div>
      <hr>
      <div class="d-flex justify-content-between mb-1">
        <span class="text-muted">Subtotal</span>
        <span>XAF {{ number_format($breakdown['amount']) }}</span>
      </div>
      <div class="d-flex justify-content-between mb-1">
        <span class="text-muted">Platform fee (10%)</span>
        <span class="text-muted">Included</span>
      </div>
      <hr>
      <div class="d-flex justify-content-between">
        <span class="fw-bold fs-5">Total</span>
        <span class="fw-bold fs-5 text-primary">XAF {{ number_format($breakdown['amount']) }}</span>
      </div>
    </div>
  </div>

  {{-- Payment Form --}}
  <div class="card">
    <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Choose Payment Method</h6></div>
    <div class="card-body">
      <form id="paymentForm" action="{{ route('client.payment.process', $booking) }}" method="POST">
        @csrf
        <input type="hidden" name="sim_amount" id="sim_amount" value="{{ $breakdown['amount'] }}">
        <input type="hidden" name="sim_pin" id="sim_pin" value="">
        <div class="row g-2 mb-4">
          <div class="col-4">
            <input type="radio" class="btn-check" name="payment_method" id="payCard" value="card" checked>
            <label class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center gap-1" for="payCard">
              <i class="bi bi-credit-card-fill fs-4"></i>
              <span class="small">Card</span>
            </label>
          </div>
          <div class="col-4">
            <input type="radio" class="btn-check" name="payment_method" id="payMobile" value="mobile_money">
            <label class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center gap-1" for="payMobile">
              <i class="bi bi-phone-fill fs-4"></i>
              <span class="small">Mobile Money</span>
            </label>
          </div>
          <div class="col-4">
            <input type="radio" class="btn-check" name="payment_method" id="payCash" value="cash">
            <label class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center gap-1" for="payCash">
              <i class="bi bi-cash-stack fs-4"></i>
              <span class="small">Cash</span>
            </label>
          </div>
        </div>

        <div id="cardDetails" class="mb-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Card Number</label>
            <input type="text" class="form-control font-monospace" placeholder="4242 4242 4242 4242" maxlength="19">
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-semibold">Expiry</label>
              <input type="text" class="form-control" placeholder="MM / YY" maxlength="7">
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">CVV</label>
              <input type="text" class="form-control" placeholder="123" maxlength="3">
            </div>
          </div>
        </div>

        <div class="alert alert-info py-2 small">
          <i class="bi bi-shield-lock-fill me-1"></i>
          Payment is processed securely. Your card details are not stored.
        </div>

        <button type="submit" id="payButton" class="btn btn-success w-100 py-2 fw-semibold">
          <i class="bi bi-lock-fill me-1"></i> Pay XAF {{ number_format($breakdown['amount']) }}
        </button>
      </form>
    </div>
  </div>
</div>
</div>
@push('scripts')
<script>
document.querySelectorAll('input[name="payment_method"]').forEach(r => {
  r.addEventListener('change', () => {
    document.getElementById('cardDetails').style.display = r.value === 'card' ? 'block' : 'none';
  });
});

// Simulate mobile-money flow: ask for amount and PIN when mobile_money selected
document.getElementById('paymentForm').addEventListener('submit', function(e) {
  const selected = document.querySelector('input[name="payment_method"]:checked').value;
  if (selected === 'mobile_money') {
    e.preventDefault();
    // ask amount (prefill) and pin
    const amount = prompt('Enter amount to pay (XAF):', '{{ $breakdown['amount'] }}');
    if (amount === null) return; // cancelled
    const pin = prompt('Enter your mobile-money PIN (simulation):', '');
    if (pin === null) return; // cancelled
    if (!/^[0-9]{3,6}$/.test(pin)) {
      alert('PIN must be 3-6 digits for simulation.');
      return;
    }
    // set hidden inputs and submit
    document.getElementById('sim_amount').value = amount;
    document.getElementById('sim_pin').value = pin;
    // show a simple confirmation
    if (!confirm('Simulate mobile-money payment of XAF ' + amount + '?')) return;
    e.target.submit();
  } else {
    // normal flow: confirm amount
    if (!confirm('Confirm payment of XAF {{ number_format($breakdown['amount']) }}?')) {
      e.preventDefault();
    }
  }
});
</script>
@endpush
@endsection

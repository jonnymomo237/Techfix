@extends('layouts.app')
@section('title','Complete Payment')
@section('page-title','Complete Payment')
@section('content')

<div class="row">
  <div class="col-lg-8 mx-auto">
    <div class="card">
      <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2"></i>Complete Your Subscription Payment</h5>
      </div>
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-6">
            <label class="text-muted small">Plan</label>
            <p class="fw-bold">{{ ucfirst($subscription->plan_type) }} Subscription</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Amount Due</label>
            <p class="fw-bold fs-5 text-success">XAF {{ number_format($subscription->amount) }}</p>
          </div>
        </div>

        @if($subscription->payment_method === 'stripe')
        <div class="alert alert-info mb-4">
          <i class="bi bi-info-circle me-2"></i>
          Pay securely with your credit/debit card. Your payment will be processed immediately.
        </div>

        <form id="payment-form" action="{{ route('technician.subscription.payment.process', $subscription->id) }}" method="POST">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-bold">Card Details</label>
            <div id="card-element" class="form-control p-3 border" style="min-height: 40px;"></div>
            <div id="card-errors" class="text-danger small mt-2"></div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Cardholder Name</label>
            <input type="text" id="card-name" class="form-control" placeholder="Full Name" required>
          </div>

          <div class="d-grid">
            <button type="submit" id="submit-button" class="btn btn-primary btn-lg">
              <i class="bi bi-check-circle me-1"></i>
              Pay XAF {{ number_format($subscription->amount) }} Now
            </button>
          </div>

          <p class="text-muted small text-center mt-3">
            <i class="bi bi-lock"></i> Your payment information is secure and encrypted.
          </p>
        </form>

        <script src="https://js.stripe.com/v3/"></script>
        <script>
          const stripe = Stripe('{{ config("services.stripe.public") }}');
          const elements = stripe.elements();
          const cardElement = elements.create('card');
          cardElement.mount('#card-element');

          cardElement.on('change', ({error}) => {
            const displayError = document.getElementById('card-errors');
            displayError.textContent = error ? error.message : '';
          });

          const form = document.getElementById('payment-form');
          form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitButton = document.getElementById('submit-button');
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            const {token, error} = await stripe.createToken(cardElement, {
              name: document.getElementById('card-name').value,
            });

            if (error) {
              document.getElementById('card-errors').textContent = error.message;
              submitButton.disabled = false;
              submitButton.innerHTML = '<i class="bi bi-check-circle me-1"></i>Pay XAF {{ number_format($subscription->amount) }} Now';
            } else {
              // Add token to form
              const input = document.createElement('input');
              input.type = 'hidden';
              input.name = 'stripeToken';
              input.value = token.id;
              form.appendChild(input);
              form.submit();
            }
          });
        </script>
        @else
        <!-- For mobile money / bank transfer, show instructions -->
        <div class="alert alert-warning mb-4">
          <i class="bi bi-exclamation-triangle me-2"></i>
          <strong>Manual Payment Required</strong>
          <p class="mb-0">Follow the payment instructions below. Your subscription will be activated once the admin verifies your payment (usually within 24-48 hours).</p>
        </div>

        <form action="{{ route('technician.subscription.payment.process', $subscription->id) }}" method="POST">
          @csrf
          <div class="card bg-light mb-3">
            <div class="card-body">
              <p class="text-muted small">Payment instructions will be sent to your email. Contact admin support if you have questions.</p>
              <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-check-circle me-1"></i>I've Sent the Payment
              </button>
            </div>
          </div>
        </form>
        @endif

        <div class="mt-4 pt-3 border-top">
          <a href="{{ route('technician.subscription.plans') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Plans
          </a>
        </div>
      </div>
    </div>

    {{-- Security Information --}}
    <div class="card mt-4">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-shield-check me-2"></i>Security & Privacy</h6>
      </div>
      <div class="card-body small">
        <ul class="list-unstyled">
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Your payment data is encrypted and secure</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>We use industry-standard PCI compliance</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Your card details are never stored on our servers</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>All transactions are verified and secure</li>
        </ul>
      </div>
    </div>
  </div>
</div>

@endsection

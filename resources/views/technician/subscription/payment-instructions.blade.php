@extends('layouts.app')
@section('title','Payment Instructions')
@section('page-title','Payment Instructions')
@section('content')

<div class="row">
  <div class="col-lg-8 mx-auto">
    <div class="card border-success mb-4">
      <div class="card-header bg-success bg-opacity-10 text-dark py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-check-circle me-2"></i>Payment Instructions Received</h5>
      </div>
      <div class="card-body">
        <p class="mb-3">Your subscription request has been created. Follow the payment instructions below based on your chosen payment method.</p>

        <div class="row mb-4">
          <div class="col-md-6">
            <label class="text-muted small">Plan</label>
            <p class="fw-bold">{{ ucfirst($subscription->plan_type) }} Subscription</p>
          </div>
          <div class="col-md-6">
            <label class="text-muted small">Amount to Pay</label>
            <p class="fw-bold fs-5">XAF {{ number_format($subscription->amount) }}</p>
          </div>
        </div>

        @if($subscription->payment_method === 'mobile_money')
        <div class="alert alert-info mb-4">
          <h6 class="fw-bold mb-2"><i class="bi bi-phone me-2"></i>Mobile Money Payment</h6>
          <p class="mb-0">Send your payment using mobile money transfer to the account below:</p>
        </div>

        <div class="card bg-light mb-4">
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="small text-muted">Provider</label>
                <p class="fw-bold">Orange Money or MTN Mobile Money</p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted">Account Number</label>
                <p class="fw-bold font-monospace">+237 6XX XXX XXX</p>
              </div>
            </div>
            <div class="mb-3">
              <label class="small text-muted">Amount</label>
              <p class="fw-bold">XAF {{ number_format($subscription->amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="small text-muted">Reference</label>
              <p class="fw-bold font-monospace">SUB-{{ $subscription->id }}-{{ auth()->id() }}</p>
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('SUB-{{ $subscription->id }}-{{ auth()->id() }}'); alert('Copied!')">Copy Reference</button>
            </div>
            <div>
              <label class="small text-muted">Notes</label>
              <p class="small text-muted mb-0">Include this reference in the payment description/note so we can verify your payment.</p>
            </div>
          </div>
        </div>

        @elseif($subscription->payment_method === 'bank_transfer')
        <div class="alert alert-info mb-4">
          <h6 class="fw-bold mb-2"><i class="bi bi-bank me-2"></i>Bank Transfer Payment</h6>
          <p class="mb-0">Transfer your payment to the bank account below:</p>
        </div>

        <div class="card bg-light mb-4">
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="small text-muted">Bank Name</label>
                <p class="fw-bold">TechFix Business Account</p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted">Account Number</label>
                <p class="fw-bold font-monospace">XXXXXXXXXXXX</p>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="small text-muted">Bank Code</label>
                <p class="fw-bold">XXX</p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted">Currency</label>
                <p class="fw-bold">XAF (Cameroon Francs)</p>
              </div>
            </div>
            <div class="mb-3">
              <label class="small text-muted">Amount</label>
              <p class="fw-bold">XAF {{ number_format($subscription->amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="small text-muted">Reference</label>
              <p class="fw-bold font-monospace">SUB-{{ $subscription->id }}-{{ auth()->id() }}</p>
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('SUB-{{ $subscription->id }}-{{ auth()->id() }}'); alert('Copied!')">Copy Reference</button>
            </div>
            <div>
              <label class="small text-muted">Notes</label>
              <p class="small text-muted mb-0">Include this reference in the transfer description so we can match it to your subscription request.</p>
            </div>
          </div>
        </div>

        @endif

        <div class="alert alert-warning mb-4">
          <i class="bi bi-clock-history me-2"></i>
          <strong>Processing Time:</strong> Your subscription will be activated within 24-48 hours after we verify your payment. You'll receive an email confirmation.
        </div>

        <h6 class="fw-bold mb-3">What to do next:</h6>
        <ol class="small">
          <li class="mb-2">Make the payment using the details above</li>
          <li class="mb-2">Keep your payment receipt (you may need to provide proof)</li>
          <li class="mb-2">Wait for admin verification (24-48 hours)</li>
          <li class="mb-2">Receive email confirmation when your subscription is active</li>
          <li>Start receiving booking requests from clients!</li>
        </ol>

        <div class="card bg-light mt-4 mb-4">
          <div class="card-body">
            <h6 class="fw-bold mb-2"><i class="bi bi-question-circle me-2"></i>Still have questions?</h6>
            <p class="small text-muted mb-2">If your payment was not verified within 48 hours, or if you have any questions:</p>
            <a href="mailto:support@techfix.com" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-envelope me-1"></i>Contact Support
            </a>
          </div>
        </div>

        <a href="{{ route('technician.subscription.status') }}" class="btn btn-primary w-100">
          <i class="bi bi-check-circle me-1"></i>View Subscription Status
        </a>
      </div>
    </div>
  </div>
</div>

@endsection

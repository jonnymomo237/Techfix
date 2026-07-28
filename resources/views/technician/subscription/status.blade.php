@extends('layouts.app')
@section('title','Subscription Status')
@section('page-title','My Subscription')
@section('content')

<div class="row">
  <div class="col-lg-8 mb-4">
    {{-- Current Subscription Status --}}
    @if(auth()->user()->getActiveSubscription())
      @php $sub = auth()->user()->getActiveSubscription(); @endphp
      <div class="card border-success mb-4">
        <div class="card-header bg-success bg-opacity-10 text-dark py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-check-circle me-2"></i>Active Subscription</h5>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="text-muted small">Plan</label>
              <p class="fw-bold fs-5 mb-0">{{ ucfirst($sub->plan_type) }} Plan</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Monthly Fee</label>
              <p class="fw-bold fs-5 mb-0">XAF {{ number_format($sub->amount) }}</p>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="text-muted small">Active Since</label>
              <p class="fw-bold mb-0">{{ $sub->starts_at->format('d M Y') }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Expires On</label>
              <p class="fw-bold mb-0">{{ $sub->ends_at->format('d M Y') }}</p>
            </div>
          </div>

          <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>{{ $sub->daysRemaining() }} days</strong> remaining on your subscription. Your profile is visible to clients and you can receive bookings.
          </div>

          <a href="{{ route('technician.subscription.plans') }}" class="btn btn-primary">
            <i class="bi bi-credit-card me-1"></i>Renew or Upgrade Plan
          </a>
        </div>
      </div>
    @else
      <div class="card border-danger mb-4">
        <div class="card-header bg-danger bg-opacity-10 text-dark py-3">
          <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>No Active Subscription</h5>
        </div>
        <div class="card-body">
          <p class="mb-3">You don't have an active subscription. Your profile is not visible to clients, and you cannot receive booking requests.</p>
          <p class="small text-muted mb-3">To start receiving bookings, you need to purchase a subscription plan.</p>
          <a href="{{ route('technician.subscription.plans') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-credit-card me-1"></i>Purchase Subscription
          </a>
        </div>
      </div>
    @endif

    {{-- Subscription History --}}
    <div class="card">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Subscription History</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Plan</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Started</th>
                <th>Expires</th>
                <th>Payment Method</th>
              </tr>
            </thead>
            <tbody>
              @forelse($subscriptions as $sub)
              <tr>
                <td>{{ ucfirst($sub->plan_type) }}</td>
                <td>XAF {{ number_format($sub->amount) }}</td>
                <td>
                  <span class="badge bg-{{ $sub->getStatusBadgeClass() }}">{{ $sub->getStatusLabel() }}</span>
                </td>
                <td>{{ $sub->starts_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ $sub->ends_at?->format('d M Y') ?? '—' }}</td>
                <td><small>{{ ucfirst(str_replace('_', ' ', $sub->payment_method ?? 'N/A')) }}</small></td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">No subscription history</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    {{ $subscriptions->render() }}
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>How It Works</h6>
      </div>
      <div class="card-body small">
        <h6 class="fw-bold mb-2">Subscription Benefits</h6>
        <ul class="list-unstyled mb-3">
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Appear in client searches</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Receive booking requests</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Build your reputation</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Access to client reviews</li>
          <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Earnings dashboard</li>
        </ul>

        <h6 class="fw-bold mb-2">Payment Options</h6>
        <ul class="list-unstyled mb-3">
          <li class="mb-2"><i class="bi bi-credit-card me-2"></i>Stripe card payments</li>
          <li class="mb-2"><i class="bi bi-mobile-landscape me-2"></i>Mobile money transfers</li>
          <li class="mb-2"><i class="bi bi-bank me-2"></i>Bank transfers</li>
        </ul>

        <h6 class="fw-bold mb-2">Important Notes</h6>
        <ul class="list-unstyled small">
          <li class="mb-2"><i class="bi bi-info-circle text-info me-2"></i>Subscriptions are non-refundable</li>
          <li class="mb-2"><i class="bi bi-info-circle text-info me-2"></i>Monthly plans auto-renew unless cancelled</li>
          <li class="mb-2"><i class="bi bi-info-circle text-info me-2"></i>Your earnings are separate from subscription fees</li>
        </ul>
      </div>
    </div>
  </div>
</div>

@endsection

@extends('admin.layouts.master')
@section('title','Payment Detail')
@section('page-title','Payment Detail')
@section('content')
<div class="card">
  <div class="card-body">
    <p><strong>Transaction:</strong> {{ $payment->transaction_id ?? '—' }}</p>
    <p><strong>Client:</strong> {{ $payment->client?->name ?? '—' }}</p>
    <p><strong>Booking:</strong> {{ $payment->booking?->reference ?? '—' }}</p>
    <p><strong>Amount:</strong> XAF {{ number_format($payment->amount) }}</p>
    <p><strong>Commission:</strong> XAF {{ number_format($payment->commission) }}</p>
    <p><strong>Technician Payout:</strong> XAF {{ number_format($payment->technician_payout) }}</p>
    <p><strong>Method:</strong> {{ ucfirst($payment->payment_method ?? '—') }}</p>
    <p><strong>Status:</strong> <span class="badge bg-{{ $payment->status_badge }}">{{ ucfirst($payment->status) }}</span></p>
    <p><strong>Paid At:</strong> {{ $payment->paid_at?->format('d M Y H:i') ?? '—' }}</p>
  </div>
</div>
<a href="{{ route('admin.payments') }}" class="btn btn-outline-secondary mt-3">Back to Payments</a>
@endsection

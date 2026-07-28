@extends('admin.layouts.master')
@section('title','Booking Detail')
@section('page-title','Booking #{{ $booking->reference }}')
@section('content')
<div class="card">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <p><strong>Reference:</strong> <span class="font-monospace">{{ $booking->reference }}</span></p>
        <p><strong>Service:</strong> {{ $booking->service }}</p>
        <p><strong>Client:</strong> {{ $booking->client?->name ?? '—' }}</p>
        <p><strong>Technician:</strong> {{ $booking->technician?->name ?? '—' }}</p>
      </div>
      <div class="col-md-6">
        <p><strong>Scheduled:</strong> {{ $booking->scheduled_date?->format('D, d M Y H:i') }}</p>
        <p><strong>Address:</strong> {{ $booking->address }}</p>
        <p><strong>Amount:</strong> XAF {{ number_format($booking->total_amount) }}</p>
        <p><strong>Status:</strong> <span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span></p>
      </div>
    </div>
    @if($booking->notes)<p class="mt-2"><strong>Notes:</strong> {{ $booking->notes }}</p>@endif
    <hr>
    <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="row g-2 align-items-end">
      @csrf @method('PUT')
      <div class="col-md-4">
        <label class="form-label small">Update Status</label>
        <select name="status" class="form-select">
          @foreach(\App\Models\Booking::STATUSES as $s)
          <option value="{{ $s }}" {{ $booking->status===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2"><button class="btn btn-primary">Update</button></div>
    </form>
  </div>
</div>
<a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left me-1"></i> Back</a>
@endsection

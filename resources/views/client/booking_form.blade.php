@extends('layouts.app')
@section('title','Book Service')
@section('page-title','Book a Service')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8 col-lg-7">

  {{-- Summary --}}
  <div class="card mb-4">
    <div class="card-body d-flex align-items-center gap-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
           style="width:52px;height:52px;background:#06BBCC;font-size:1.2rem">
        {{ strtoupper(substr($technician->name,0,1)) }}
      </div>
      <div class="flex-1">
        <div class="fw-bold">{{ $technician->name }}</div>
        <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i>{{ $technician->city }}</div>
      </div>
      <div class="text-end">
        <div class="fw-bold text-primary fs-5">XAF {{ number_format($service->price) }}</div>
        <div class="text-muted small">{{ $service->title }}</div>
        <div class="text-muted small"><i class="bi bi-clock me-1"></i>{{ $service->duration }} min</div>
      </div>
    </div>
  </div>

  {{-- Form --}}
  <div class="card">
    <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Booking Details</h6></div>
    <div class="card-body">
      @if($errors->any())
      <div class="alert alert-danger py-2">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
      </div>
      @endif

      <form action="{{ route('client.bookings.store') }}" method="POST">
        @csrf
        <input type="hidden" name="technician_id" value="{{ $technician->id }}">
        <input type="hidden" name="service_id" value="{{ $service->id }}">

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" value="1" id="notify_all" name="notify_all">
          <label class="form-check-label small" for="notify_all">
            Notify all available technicians (open job)
          </label>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small">Preferred Date & Time</label>
          <input type="datetime-local" name="scheduled_date" class="form-control" required
                 min="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}"
                 value="{{ old('scheduled_date') }}">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold small">Service Address</label>
          <input type="text" name="address" class="form-control"
                 placeholder="Street, neighborhood, city..." required
                 value="{{ old('address') }}">
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold small">Job Description (optional)</label>
          <textarea name="notes" class="form-control" rows="4"
                    placeholder="Describe the problem, expected outcome, any special requirements...">{{ old('notes') }}</textarea>
        </div>

        {{-- Price Summary --}}
        <div class="bg-light rounded-3 p-3 mb-4">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Service fee</span>
            <span class="fw-semibold">XAF {{ number_format($service->price) }}</span>
          </div>
          <hr class="my-2">
          <div class="d-flex justify-content-between">
            <span class="fw-bold">Total to pay</span>
            <span class="fw-bold fs-5 text-primary">XAF {{ number_format($service->price) }}</span>
          </div>
        </div>

        <div class="d-flex gap-3">
          <a href="{{ route('client.technicians.view', $technician) }}" class="btn btn-outline-secondary flex-1">
            <i class="bi bi-arrow-left me-1"></i> Back
          </a>
          <button type="submit" class="btn btn-primary flex-1">
            <i class="bi bi-calendar-check me-1"></i> Confirm Booking
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
</div>
@endsection

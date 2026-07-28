@extends('layouts.app')
@section('title','Notifications')
@section('page-title','Notifications')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card mb-4">
      <div class="card-header">Unread Notifications</div>
      <div class="card-body">
        @if($unread->isEmpty())
          <div class="text-muted">No new notifications.</div>
        @else
          @foreach($unread as $n)
            @php
              $type = class_basename($n->type);
              $title = match($type) {
                'BookingRequested' => 'New Booking Request',
                'JobRequestPosted' => 'New Job Request Available',
                'QuoteReceived' => 'Quote Received',
                'JobCompleted' => 'Job Completed',
                default => 'New Notification'
              };
              $icon = match($type) {
                'BookingRequested' => 'bi-calendar-check',
                'JobRequestPosted' => 'bi-briefcase',
                'QuoteReceived' => 'bi-file-earmark-text',
                'JobCompleted' => 'bi-check-circle',
                default => 'bi-bell'
              };
            @endphp
            <div class="mb-3 border rounded p-3 bg-light">
              <div class="d-flex gap-3">
                <div class="flex-shrink-0">
                  <i class="bi {{ $icon }} text-primary" style="font-size: 1.5rem;"></i>
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-2 fw-bold">{{ $title }}</h6>
                  @if($type === 'BookingRequested')
                    <p class="mb-2 text-muted small">
                      <strong>Reference:</strong> {{ data_get($n->data, 'reference') }}<br>
                      <strong>Service:</strong> {{ data_get($n->data, 'service') }}<br>
                      <strong>Scheduled:</strong> {{ data_get($n->data, 'scheduled_date') }}<br>
                      @if(data_get($n->data, 'description'))
                        <strong>Details:</strong> {{ data_get($n->data, 'description') }}
                      @endif
                    </p>
                    <a href="{{ route('technician.bookings') }}" class="btn btn-sm btn-primary">View Booking</a>
                  @elseif($type === 'JobRequestPosted')
                    <p class="mb-2 text-muted small">
                      <strong>Title:</strong> {{ data_get($n->data, 'title') }}<br>
                      <strong>Preferred Date:</strong> {{ data_get($n->data, 'preferred_date') }}<br>
                      <strong>Description:</strong> {{ Str::limit(data_get($n->data, 'description'), 80) }}
                    </p>
                    <a href="{{ route('technician.jobs.available') }}" class="btn btn-sm btn-primary">View Job</a>
                  @elseif($type === 'QuoteReceived')
                    <p class="mb-2 text-muted small">
                      A technician has submitted a quote for your job request.
                    </p>
                    <a href="{{ route('client.devis.index') }}" class="btn btn-sm btn-primary">View Quote</a>
                  @else
                    <p class="mb-2 text-muted small">{{ data_get($n->data, 'description') ?? data_get($n->data, 'message') ?? 'New notification' }}</p>
                  @endif
                  <small class="text-muted d-block mt-2">{{ $n->created_at->diffForHumans() }}</small>
                </div>
              </div>
              <div class="mt-3 text-end">
                <form method="POST" action="{{ route('notifications.read', $n->id) }}" style="display: inline;">
                  @csrf
                  <button class="btn btn-sm btn-outline-primary">Mark as read</button>
                </form>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header">Read Notifications</div>
      <div class="card-body">
        @if($read->isEmpty())
          <div class="text-muted">No older notifications.</div>
        @else
          @foreach($read as $n)
            @php
              $type = class_basename($n->type);
              $title = match($type) {
                'BookingRequested' => 'Booking Request',
                'JobRequestPosted' => 'Job Request',
                'QuoteReceived' => 'Quote Received',
                'JobCompleted' => 'Job Completed',
                default => 'Notification'
              };
            @endphp
            <div class="mb-3 border rounded p-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-1 fw-bold">{{ $title }}</h6>
                  @if($type === 'BookingRequested')
                    <small class="text-muted">{{ data_get($n->data, 'reference') }} - {{ data_get($n->data, 'service') }}</small>
                  @elseif($type === 'JobRequestPosted')
                    <small class="text-muted">{{ data_get($n->data, 'title') }}</small>
                  @else
                    <small class="text-muted">{{ data_get($n->data, 'description') ?? '—' }}</small>
                  @endif
                </div>
                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

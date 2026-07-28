@extends('layouts.app')
@section('title','Open Jobs')
@section('page-title','Open Jobs')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card">
      <div class="card-header">Open Jobs</div>
      <div class="card-body">
        @if($bookings->isEmpty())
          <div class="text-muted">No open jobs available.</div>
        @else
          @foreach($bookings as $b)
            <div class="mb-3 border rounded p-3">
              <div class="d-flex justify-content-between">
                <div>
                  <div class="fw-bold">{{ $b->service }} — {{ $b->reference }}</div>
                  <div class="small text-muted">{{ $b->client->getFullNameAttribute() }} • {{ $b->address }}</div>
                </div>
                <div class="text-end">
                  <div class="small">{{ $b->scheduled_date->format('Y-m-d H:i') }}</div>
                  <form method="POST" action="{{ route('technician.bookings.status', $b) }}">
                    @csrf
                    <input type="hidden" name="status" value="confirmed">
                    <button class="btn btn-sm btn-success mt-2">Accept Job</button>
                  </form>
                </div>
              </div>
              <div class="mt-2">{{ $b->description }}</div>
            </div>
          @endforeach

          {{ $bookings->links() }}
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

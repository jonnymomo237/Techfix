@extends('admin.layouts.master')
@section('title','Statistics')
@section('page-title','Platform Statistics')
@section('content')
<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Top Technicians</h6></div>
      <ul class="list-group list-group-flush">
        @forelse($top_technicians as $t)
        <li class="list-group-item d-flex justify-content-between">
          <span>{{ $t->name }}</span>
          <span class="badge bg-primary">{{ $t->bookings_as_technician_count }} jobs</span>
        </li>
        @empty
        <li class="list-group-item text-muted">No data</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Top Clients</h6></div>
      <ul class="list-group list-group-flush">
        @forelse($top_clients as $c)
        <li class="list-group-item d-flex justify-content-between">
          <span>{{ $c->name }}</span>
          <span class="badge bg-secondary">{{ $c->bookings_as_client_count }} bookings</span>
        </li>
        @empty
        <li class="list-group-item text-muted">No data</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

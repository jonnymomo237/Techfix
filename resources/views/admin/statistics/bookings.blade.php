@extends('admin.layouts.master')
@section('title','Booking Stats')
@section('page-title','Booking Statistics')
@section('content')
<div class="row g-3">
  @foreach($stats as $label => $count)
  <div class="col-md-4 col-lg-2">
    <div class="card p-3 text-center">
      <div class="fs-3 fw-bold">{{ $count }}</div>
      <div class="text-muted small text-capitalize">{{ str_replace('_',' ',$label) }}</div>
    </div>
  </div>
  @endforeach
</div>
@endsection

@extends('admin.layouts.master')
@section('title','Revenue Stats')
@section('page-title','Revenue Statistics')
@section('content')
<div class="row g-3">
  @foreach(['total'=>'Total Revenue','this_month'=>'This Month','last_month'=>'Last Month','this_year'=>'This Year'] as $key => $label)
  <div class="col-md-3">
    <div class="card p-4 text-center">
      <div class="fs-4 fw-bold" style="color:#06BBCC">XAF {{ number_format($stats[$key] ?? 0) }}</div>
      <div class="text-muted small">{{ $label }}</div>
    </div>
  </div>
  @endforeach
</div>
@endsection

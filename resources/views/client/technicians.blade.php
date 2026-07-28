@extends('layouts.app')
@section('title','Find Technicians')
@section('page-title','Find a Technician')
@section('content')

{{-- Filters --}}
<div class="card mb-4">
  <div class="card-body">
    <form class="row g-2" method="GET">
      <div class="col-md-4">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
          <input type="text" name="search" class="form-control" placeholder="Search by name, skills..." value="{{ request('search') }}">
        </div>
      </div>
      <div class="col-md-2">
        <select name="city" class="form-select">
          <option value="">All Cities</option>
          @foreach($cities as $city)
          <option value="{{ $city }}" {{ request('city')===$city?'selected':'' }}>{{ $city }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">All Categories</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->slug }}" {{ request('category')===$cat->slug?'selected':'' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="min_rating" class="form-select">
          <option value="">Any Rating</option>
          <option value="4" {{ request('min_rating')==='4'?'selected':'' }}>4★ & above</option>
          <option value="3" {{ request('min_rating')==='3'?'selected':'' }}>3★ & above</option>
        </select>
      </div>
      <div class="col-md-1 d-flex gap-1">
        <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i></button>
        <a href="{{ route('client.technicians') }}" class="btn btn-outline-secondary">✕</a>
      </div>
    </form>
  </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div class="text-muted small"><strong>{{ $technicians->total() }}</strong> technician(s) found</div>
</div>

@if($technicians->isEmpty())
<div class="card p-5 text-center">
  <i class="bi bi-search" style="font-size:3rem;color:#06BBCC"></i>
  <h5 class="mt-3">No technicians found</h5>
  <p class="text-muted">Try adjusting your search filters.</p>
</div>
@else
<div class="row g-3">
  @foreach($technicians as $t)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body p-4">
        <div class="d-flex align-items-start gap-3 mb-3">
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
               style="width:54px;height:54px;background:#06BBCC;font-size:1.2rem">
            {{ strtoupper(substr($t->name,0,1)) }}
          </div>
          <div class="flex-1 min-w-0">
            <h6 class="fw-bold mb-0">{{ $t->name }}</h6>
            <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i>{{ $t->city }}</div>
            @php $avg = round($t->approvedReviewsReceived->avg('rating') ?? 0, 1); @endphp
            <div class="mt-1">
              @for($i=1;$i<=5;$i++)
                <i class="bi bi-star{{ $avg >= $i ? '-fill' : '' }} text-warning" style="font-size:.75rem"></i>
              @endfor
              <span class="text-muted ms-1" style="font-size:.75rem">({{ $avg }}) · {{ $t->approvedReviewsReceived->count() }} reviews</span>
            </div>
          </div>
          <span class="badge bg-success">Verified</span>
        </div>

        @if($t->bio)
        <p class="text-muted small mb-2">{{ Str::limit($t->bio, 80) }}</p>
        @endif

        @if($t->services->isNotEmpty())
        <div class="mb-3">
          <div class="small fw-semibold text-muted mb-1">Services:</div>
          <div class="d-flex flex-wrap gap-1">
            @foreach($t->services->take(3) as $s)
            <span class="badge bg-light text-dark">{{ $s->title }}</span>
            @endforeach
            @if($t->services->count() > 3)
            <span class="badge bg-light text-muted">+{{ $t->services->count()-3 }} more</span>
            @endif
          </div>
        </div>
        <div class="small text-muted mb-3">
          Starting from <strong class="text-dark">XAF {{ number_format($t->services->min('price')) }}</strong>
        </div>
        @endif

        <div class="d-flex gap-2">
          <a href="{{ route('client.technicians.view', $t) }}" class="btn btn-outline-primary btn-sm flex-1">
            <i class="bi bi-person me-1"></i> View Profile
          </a>

          @php
            // Prefer an active service, but fall back to any service so booking form opens
            $firstService = $t->services->where('is_active', true)->first() ?: $t->services->first();
            $bookUrl = $firstService ? route('client.book', [$t, $firstService]) : route('client.technicians.view', $t);
          @endphp
          <a href="{{ $bookUrl }}" class="btn btn-primary btn-sm flex-1">
            <i class="bi bi-calendar-plus me-1"></i> Book Now
          </a>

          @if($t->portfolios()->where('is_visible', true)->exists())
          <a href="{{ route('client.technician.portfolio', $t) }}" class="btn btn-outline-secondary btn-sm d-none d-md-inline-flex align-items-center">
            <i class="bi bi-images me-1"></i> Portfolio
          </a>
          @endif
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="mt-4">{{ $technicians->links() }}</div>
@endif
@endsection

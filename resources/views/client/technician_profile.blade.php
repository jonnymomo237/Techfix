@extends('layouts.app')
@section('title','Technician Profile')
@section('page-title','Technician Profile')
@section('content')
<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-4 text-center mb-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
           style="width:80px;height:80px;background:#06BBCC;font-size:2rem">
        {{ strtoupper(substr($technician->name,0,1)) }}
      </div>
      <h5 class="fw-bold mb-0">{{ $technician->name }}</h5>
      <div class="text-muted small mb-1"><i class="bi bi-geo-alt-fill me-1"></i>{{ $technician->city }}</div>
      <span class="badge bg-success mb-3">Verified Pro</span>
      <div class="d-grid gap-2 mb-3">
        <a href="{{ route('client.technician.portfolio', $technician) }}" class="btn btn-outline-primary btn-sm">View Portfolio</a>
      </div>
      @php $avg = round($technician->approvedReviewsReceived->avg('rating') ?? 0, 1); @endphp
      <div class="mb-3">
        @for($i=1;$i<=5;$i++)
          <i class="bi bi-star{{ $avg >= $i ? '-fill' : '' }} text-warning"></i>
        @endfor
        <div class="text-muted small mt-1">{{ $avg }}/5 · {{ $technician->approvedReviewsReceived->count() }} reviews · {{ $technician->total_jobs }} jobs</div>
      </div>

      <hr>
      @foreach([
        ['bi-telephone-fill','Phone',$technician->phone ?? 'N/A'],
        ['bi-briefcase-fill','Experience',($technician->experience ?? 0).' years'],
      ] as [$icon,$label,$val])
      <div class="d-flex align-items-center gap-2 mb-2 text-start">
        <i class="bi {{ $icon }} small" style="color:#06BBCC"></i>
        <span class="text-muted small">{{ $label }}:</span>
        <span class="small fw-semibold">{{ $val }}</span>
      </div>
      @endforeach
    </div>
  </div>

  <div class="col-md-8">
    @if($technician->bio)
    <div class="card p-3 mb-3">
      <h6 class="fw-bold mb-2">About</h6>
      <p class="text-muted mb-0">{{ $technician->bio }}</p>
    </div>
    @endif

    {{-- Services & Book --}}
    <div class="card mb-3">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Services Offered</h6></div>
      @if($technician->services->isEmpty())
        <div class="card-body text-center text-muted py-4">No services listed yet.</div>
      @else
      <div class="card-body p-0">
        @foreach($technician->services->where('is_active',true) as $s)
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
          <div>
            <div class="fw-semibold">{{ $s->title }}</div>
            <div class="text-muted small">{{ $s->category?->name }}</div>
            @if($s->description)<div class="text-muted small">{{ Str::limit($s->description,60) }}</div>@endif
            <div class="text-muted small mt-1"><i class="bi bi-clock me-1"></i>{{ $s->duration }} min</div>
          </div>
          <div class="text-end ms-3">
            <div class="fw-bold text-primary">XAF {{ number_format($s->price) }}</div>
            <a href="{{ route('client.book', [$technician, $s]) }}" class="btn btn-sm btn-primary mt-1">
              Book
            </a>
          </div>
        </div>
        @endforeach
      </div>
      @endif
    </div>

    {{-- Reviews --}}
    <div class="card">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Client Reviews ({{ $technician->approvedReviewsReceived->count() }})</h6>
      </div>
      @forelse($technician->approvedReviewsReceived->take(6) as $r)
      <div class="card-body border-bottom py-3">
        <div class="d-flex justify-content-between mb-1">
          <span class="fw-semibold small">{{ $r->client?->name }}</span>
          <span class="text-warning small">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5-$r->rating) }}</span>
        </div>
        <p class="text-muted small mb-0">{{ $r->comment }}</p>
        <div class="text-muted mt-1" style="font-size:.72rem">{{ $r->created_at->format('d M Y') }}</div>
      </div>
      @empty
      <div class="card-body text-center text-muted py-4">No reviews yet.</div>
      @endforelse
    </div>
    
      {{-- Prominent Book Now CTA --}}
      <div class="mt-4 text-center">
        @php
          $defaultService = $technician->services->where('is_active', true)->first() ?: $technician->services->first();
        @endphp
        @if($defaultService)
          <a href="{{ route('client.book', [$technician, $defaultService]) }}" 
             class="btn btn-lg text-white" 
             style="background:#06BBCC;border-color:#06BBCC;min-width:220px">
            <i class="bi bi-calendar-check me-1"></i> Book Now
          </a>
        @else
          <a href="{{ route('client.job-requests.create') }}" 
             class="btn btn-lg text-white" 
             style="background:#06BBCC;border-color:#06BBCC;min-width:220px">
            <i class="bi bi-calendar-plus me-1"></i> Request a Job
          </a>
        @endif
      </div>
  </div>
</div>
@endsection

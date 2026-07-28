@extends('layouts.app')
@section('title','Portfolio')
@section('page-title','Portfolio')
@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="mb-0">{{ $technician->name }}'s Portfolio</h4>
      <div class="text-muted small">{{ $technician->city }} · {{ $technician->getAverageRatingAttribute() ?? '' }}★</div>
    </div>
    <a href="{{ route('client.technicians') }}" class="btn btn-outline-secondary">Back to listings</a>
  </div>

  <div class="row g-3">
    @forelse($items as $item)
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card">
        @php $url = $item->url ?? ( $item->media_path ? asset('storage/' . $item->media_path) : null ); @endphp
        @if($item->media_type === 'image')
        <img src="{{ $url }}" alt="{{ $item->title ?? 'Portfolio image' }}" class="card-img-top" style="height:160px;object-fit:cover;" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'" />
        @else
        <video class="w-100" controls preload="metadata" playsinline style="height:160px;object-fit:cover;">
          <source src="{{ $url }}" type="{{ in_array(strtolower(pathinfo($item->media_path, PATHINFO_EXTENSION)), ['mp4','webm','ogg']) ? 'video/'.strtolower(pathinfo($item->media_path, PATHINFO_EXTENSION)) : 'video/mp4' }}">
          Your browser does not support the video tag.
        </video>
        @endif
        <div class="card-body p-2">
          <div class="small fw-semibold">{{ $item->title ?? 'Untitled' }}</div>
          <div class="text-muted small">{{ Str::limit($item->description,60) }}</div>
          <div class="text-muted xsmall mt-1">{{ $item->completion_date?->format('M d, Y') }}</div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12">
      <div class="alert alert-info">This technician has no public portfolio items yet.</div>
    </div>
    @endforelse
  </div>

  <div class="mt-3">
    {{ $items->links() }}
  </div>
</div>
@endsection

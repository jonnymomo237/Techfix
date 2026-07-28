@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Your Portfolio</h4>
        <a href="{{ route('technician.portfolio.create') }}" class="btn btn-primary">Add Item</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3">
        @forelse($items as $item)
        <div class="col-md-4">
            <div class="card">
                                @php $url = $item->url ?? ( $item->media_path ? asset('storage/' . $item->media_path) : null ); @endphp
                                @if($item->media_type === 'image')
                                <img src="{{ $url }}" alt="{{ $item->title ?? 'Portfolio image' }}" class="card-img-top" style="height:200px;object-fit:cover;" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'" />
                                @else
                                <video class="w-100" controls preload="metadata" playsinline style="height:200px;object-fit:cover;">
                                    <source src="{{ $url }}" type="{{ in_array(strtolower(pathinfo($item->media_path, PATHINFO_EXTENSION)), ['mp4','webm','ogg']) ? 'video/'.strtolower(pathinfo($item->media_path, PATHINFO_EXTENSION)) : 'video/mp4' }}">
                                    Your browser does not support the video tag.
                                </video>
                                @endif
                <div class="card-body">
                    <h6 class="card-title">{{ $item->title ?? 'Untitled' }}</h6>
                    <p class="small text-muted">{{ $item->completion_date?->format('M d, Y') }}</p>
                    <p class="card-text">{{ Str::limit($item->description, 100) }}</p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('technician.portfolio.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('technician.portfolio.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this item?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No portfolio items yet. Add some to showcase your work.</div>
        </div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $items->links() }}
    </div>
</div>
@endsection

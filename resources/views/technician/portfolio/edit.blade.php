@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Portfolio Item</div>
                <div class="card-body">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('technician.portfolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $portfolio->title) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control">{{ old('description', $portfolio->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Replace Media (optional)</label>
                            <input type="file" name="media" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Completion Date</label>
                            <input type="date" name="completion_date" class="form-control" value="{{ old('completion_date', $portfolio->completion_date?->format('Y-m-d')) }}">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_visible" value="1" class="form-check-input" {{ $portfolio->is_visible ? 'checked' : '' }}>
                            <label class="form-check-label">Visible on profile</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">Save</button>
                            <a href="{{ route('technician.portfolio.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

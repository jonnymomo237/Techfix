@extends('layouts.app')
@section('title','My Services')
@section('page-title','My Services')
@section('content')
<div class="row g-3">
  {{-- Add Service --}}
  <div class="col-md-4">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Add New Service</h6></div>
      <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger py-2 small">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
        @endif
        <form action="{{ route('technician.services.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-semibold small">Category</label>
            <select name="category_id" class="form-select" required>
              <option value="">Select category</option>
              @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Service Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Pipe Repair"
                   value="{{ old('title') }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Description</label>
            <textarea name="description" class="form-control" rows="2"
                      placeholder="Brief description...">{{ old('description') }}</textarea>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label fw-semibold small">Price (XAF)</label>
              <input type="number" name="price" class="form-control" placeholder="5000"
                     value="{{ old('price') }}" min="0" required>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold small">Duration (min)</label>
              <input type="number" name="duration" class="form-control" placeholder="60"
                     value="{{ old('duration') }}" min="15" required>
            </div>
          </div>
          <button class="btn btn-primary w-100">
            <i class="bi bi-plus-circle me-1"></i> Add Service
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- Service List --}}
  <div class="col-md-8">
    @if($services->isEmpty())
    <div class="card p-5 text-center">
      <i class="bi bi-list-check" style="font-size:3rem;color:#06BBCC"></i>
      <h5 class="mt-3">No Services Yet</h5>
      <p class="text-muted">Add your first service to start receiving bookings.</p>
    </div>
    @else
    <div class="row g-3">
      @foreach($services as $s)
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <h6 class="fw-bold mb-0">{{ $s->title }}</h6>
                  @if(!$s->is_active)<span class="badge bg-secondary">Inactive</span>@endif
                </div>
                <div class="text-muted small mb-1">
                  <span class="badge bg-light text-dark me-1">{{ $s->category?->name }}</span>
                  <i class="bi bi-clock me-1"></i>{{ $s->duration }} min
                </div>
                @if($s->description)
                <p class="text-muted small mb-0">{{ Str::limit($s->description,80) }}</p>
                @endif
              </div>
              <div class="text-end ms-3">
                <div class="fw-bold text-primary fs-5">XAF {{ number_format($s->price) }}</div>
                <div class="d-flex gap-1 mt-2">
                  {{-- Edit Modal Trigger --}}
                  <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                          data-bs-target="#editService{{ $s->id }}">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <form action="{{ route('technician.services.delete', $s) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this service?')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Edit Modal --}}
        <div class="modal fade" id="editService{{ $s->id }}" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title fw-bold">Edit Service</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('technician.services.update', $s) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Category</label>
                    <select name="category_id" class="form-select" required>
                      @foreach($categories as $cat)
                      <option value="{{ $cat->id }}" {{ $s->category_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $s->title }}" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ $s->description }}</textarea>
                  </div>
                  <div class="row g-2 mb-3">
                    <div class="col-6">
                      <label class="form-label small fw-semibold">Price (XAF)</label>
                      <input type="number" name="price" class="form-control" value="{{ $s->price }}" min="0" required>
                    </div>
                    <div class="col-6">
                      <label class="form-label small fw-semibold">Duration (min)</label>
                      <input type="number" name="duration" class="form-control" value="{{ $s->duration }}" min="15" required>
                    </div>
                  </div>
                  <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active{{ $s->id }}"
                           value="1" {{ $s->is_active?'checked':'' }}>
                    <label class="form-check-label small" for="active{{ $s->id }}">Active (visible to clients)</label>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</div>
@endsection

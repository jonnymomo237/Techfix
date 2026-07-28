@extends('layouts.app')
@section('title','Pending Technicians')
@section('page-title','Pending Technician Approvals')
@section('content')

@if($technicians->isEmpty())
<div class="card p-5 text-center">
  <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
  <h5 class="mt-3">All caught up!</h5>
  <p class="text-muted">No pending technician applications.</p>
  <a href="{{ route('admin.technicians') }}" class="btn btn-outline-primary mx-auto" style="width:fit-content">View All Technicians</a>
</div>
@else
<div class="row g-3">
  @foreach($technicians as $t)
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start gap-3 mb-3">
          <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
               style="width:52px;height:52px;background:#06BBCC;font-size:1.2rem;flex-shrink:0">
            {{ strtoupper(substr($t->name,0,1)) }}
          </div>
          <div class="flex-1">
            <h6 class="fw-bold mb-0">{{ $t->name }}</h6>
            <div class="text-muted small">{{ $t->email }}</div>
            <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i>{{ $t->city ?? 'N/A' }}</div>
          </div>
          <span class="badge bg-warning text-dark">Pending</span>
        </div>

        @if($t->bio)
        <p class="text-muted small mb-2">{{ Str::limit($t->bio, 100) }}</p>
        @endif

        <div class="mb-3 d-flex flex-wrap gap-2">
          @if($t->phone)<span class="badge bg-light text-dark"><i class="bi bi-telephone me-1"></i>{{ $t->phone }}</span>@endif
          @if($t->experience)<span class="badge bg-light text-dark"><i class="bi bi-briefcase me-1"></i>{{ $t->experience }} yrs exp</span>@endif
        </div>

        @if($t->skills)
        <div class="mb-3">
          <div class="small text-muted fw-semibold mb-1">Skills:</div>
          <div class="small">{{ $t->skills }}</div>
        </div>
        @endif

        <div class="small text-muted mb-3">
          <i class="bi bi-calendar me-1"></i> Applied {{ $t->created_at->diffForHumans() }}
        </div>

        <div class="d-flex gap-2">
          <form action="{{ route('admin.technicians.verify', $t) }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="action" value="approve">
            <button class="btn btn-success btn-sm w-100"
                    onclick="return confirm('Approve {{ $t->name }} as a verified technician?')">
              <i class="bi bi-check-circle me-1"></i> Approve
            </button>
          </form>
          <form action="{{ route('admin.technicians.verify', $t) }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="action" value="reject">
            <button class="btn btn-danger btn-sm w-100"
                    onclick="return confirm('Reject and suspend {{ $t->name }}?')">
              <i class="bi bi-x-circle me-1"></i> Reject
            </button>
          </form>
          <a href="{{ route('admin.technicians.view', $t) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-eye"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection

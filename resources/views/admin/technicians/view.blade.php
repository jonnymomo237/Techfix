@extends('admin.layouts.master')
@section('title','Technician Profile')
@section('page-title','Technician Detail')
@section('content')
<div class="row g-3">
  {{-- Profile Card --}}
  <div class="col-md-4">
    <div class="card text-center p-4 mb-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
           style="width:80px;height:80px;background:#06BBCC;font-size:2rem">
        {{ strtoupper(substr($technician->name,0,1)) }}
      </div>
      <h5 class="fw-bold mb-0">{{ $technician->name }}</h5>
      <div class="text-muted small mb-2">{{ $technician->email }}</div>
      <div class="mb-3">
        @if($technician->is_suspended)
          <span class="badge bg-danger">Suspended</span>
        @elseif($technician->is_verified)
          <span class="badge bg-success">Verified</span>
        @else
          <span class="badge bg-warning text-dark">Pending Approval</span>
        @endif
      </div>

      <div class="d-flex flex-column gap-2">
        @if(!$technician->is_verified)
        <form action="{{ route('admin.technicians.approve', $technician->id) }}" method="POST">
          @csrf
          <button class="btn btn-success btn-sm w-100">
            <i class="bi bi-check-circle me-1"></i> Approve
          </button>
        </form>
        @endif
        @if($technician->is_suspended)
        <form action="{{ route('admin.technicians.activate', $technician->id) }}" method="POST">
          @csrf
          <button class="btn btn-success btn-sm w-100"><i class="bi bi-check-circle me-1"></i> Reactivate</button>
        </form>
        @else
        <form action="{{ route('admin.technicians.suspend', $technician->id) }}" method="POST">
          @csrf
          <button class="btn btn-warning btn-sm w-100" onclick="return confirm('Suspend this technician?')">
            <i class="bi bi-pause-circle me-1"></i> Suspend
          </button>
        </form>
        @endif
      </div>
    </div>

    <div class="card p-3">
      <h6 class="fw-bold mb-3">Details</h6>
      @foreach([
        ['bi-telephone-fill','Phone',$technician->phone ?? 'N/A'],
        ['bi-geo-alt-fill','City',$technician->city ?? 'N/A'],
        ['bi-briefcase-fill','Experience',($technician->experience ?? 0).' years'],
        ['bi-calendar-fill','Joined',$technician->created_at->format('d M Y')],
      ] as [$icon,$label,$val])
      <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi {{ $icon }} text-primary small"></i>
        <span class="text-muted small">{{ $label }}:</span>
        <span class="small fw-semibold">{{ $val }}</span>
      </div>
      @endforeach
    </div>
  </div>

  {{-- Info Tabs --}}
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-2">Bio</h6>
        <p class="text-muted mb-0">{{ $technician->bio ?: 'No bio provided.' }}</p>
        @if($technician->skills)
        <h6 class="fw-bold mt-3 mb-2">Skills</h6>
        <p class="text-muted mb-0">{{ $technician->skills }}</p>
        @endif
      </div>
    </div>

    {{-- Services --}}
    <div class="card mb-3">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Services Offered ({{ $technician->services->count() }})</h6></div>
      <div class="card-body p-0">
        @if($technician->services->isEmpty())
        <p class="text-muted text-center py-4 mb-0">No services added yet.</p>
        @else
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Duration</th></tr></thead>
            <tbody>
              @foreach($technician->services as $s)
              <tr>
                <td>{{ $s->title }}</td>
                <td>{{ $s->category?->name }}</td>
                <td>XAF {{ number_format($s->price) }}</td>
                <td>{{ $s->duration }} min</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
    </div>

    {{-- Reviews --}}
    <div class="card">
      <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Reviews ({{ $technician->reviewsReceived->count() }}) — Avg: ⭐ {{ number_format($technician->average_rating,1) }}</h6>
      </div>
      <ul class="list-group list-group-flush">
        @forelse($technician->reviewsReceived->take(5) as $r)
        <li class="list-group-item py-3">
          <div class="d-flex justify-content-between">
            <strong class="small">{{ $r->client?->name }}</strong>
            <span class="text-warning small">{{ $r->stars }}</span>
          </div>
          <p class="text-muted small mb-0 mt-1">{{ $r->comment }}</p>
        </li>
        @empty
        <li class="list-group-item text-center text-muted py-4">No reviews yet.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

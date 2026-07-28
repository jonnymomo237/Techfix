@extends('admin.layouts.master')
@section('title','Manage Technicians')
@section('page-title','Technicians')
@section('content')
<div class="card">
  <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 align-items-center justify-content-between">
    <h6 class="mb-0 fw-bold">All Technicians</h6>
    <a href="{{ route('admin.technicians.pending') }}" class="btn btn-warning btn-sm">
      <i class="bi bi-clock-history me-1"></i> Pending Approval
    </a>
  </div>
  <div class="card-body border-bottom">
    <form class="row g-2" method="GET">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ request('search') }}">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">All Statuses</option>
          <option value="verified"  {{ request('status')==='verified'  ? 'selected':'' }}>Verified</option>
          <option value="pending"   {{ request('status')==='pending'   ? 'selected':'' }}>Pending</option>
          <option value="suspended" {{ request('status')==='suspended' ? 'selected':'' }}>Suspended</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Filter</button>
        <a href="{{ route('admin.technicians') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Technician</th><th>City</th><th>Services</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
          @forelse($technicians as $t)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:36px;height:36px;background:#06BBCC;font-size:.8rem;flex-shrink:0">
                  {{ strtoupper(substr($t->name,0,1)) }}
                </div>
                <div>
                  <div class="fw-semibold">{{ $t->name }}</div>
                  <div class="text-muted small">{{ $t->email }}</div>
                </div>
              </div>
            </td>
            <td>{{ $t->city ?? '—' }}</td>
            <td><span class="badge bg-light text-dark">{{ $t->services_count }} services</span></td>
            <td>
              @if($t->is_suspended)
                <span class="badge bg-danger">Suspended</span>
              @elseif($t->is_verified)
                <span class="badge bg-success">Verified</span>
              @else
                <span class="badge bg-warning text-dark">Pending</span>
              @endif
            </td>
            <td class="small text-muted">{{ $t->created_at->format('d M Y') }}</td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-1">
                <a href="{{ route('admin.technicians.view', $t->id) }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-eye"></i>
                </a>
                @if(!$t->is_verified)
                <form action="{{ route('admin.technicians.approve', $t->id) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-success" title="Approve"><i class="bi bi-check-circle"></i></button>
                </form>
                @endif
                @if($t->is_suspended)
                <form action="{{ route('admin.technicians.activate', $t->id) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-success" title="Activate"><i class="bi bi-check-circle"></i></button>
                </form>
                @else
                <form action="{{ route('admin.technicians.suspend', $t->id) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-warning" onclick="return confirm('Suspend this technician?')" title="Suspend">
                    <i class="bi bi-pause-circle"></i>
                  </button>
                </form>
                @endif
                <form action="{{ route('admin.technicians.delete', $t->id) }}" method="POST">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete permanently?')">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted py-5">No technicians found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($technicians->hasPages())
  <div class="card-footer bg-white">{{ $technicians->links() }}</div>
  @endif
</div>
@endsection

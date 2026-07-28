@extends('admin.layouts.master')
@section('title','Manage Clients')
@section('page-title','Clients')
@section('content')
<div class="card">
  <div class="card-header bg-white py-3">
    <h6 class="mb-0 fw-bold">All Registered Clients</h6>
  </div>
  <div class="card-body border-bottom">
    <form class="row g-2" method="GET">
      <div class="col-md-8">
        <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Search</button>
        <a href="{{ route('admin.clients') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Client</th><th>Phone</th><th>City</th><th>Bookings</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
          @forelse($clients as $c)
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:34px;height:34px;background:#6610f2;font-size:.78rem;flex-shrink:0">
                  {{ strtoupper(substr($c->name,0,1)) }}
                </div>
                <div>
                  <div class="fw-semibold small">{{ $c->name }}</div>
                  <div class="text-muted" style="font-size:.75rem">{{ $c->email }}</div>
                </div>
              </div>
            </td>
            <td class="small">{{ $c->phone ?? '—' }}</td>
            <td class="small">{{ $c->city ?? '—' }}</td>
            <td><span class="badge bg-light text-dark">{{ $c->bookings_as_client_count ?? 0 }}</span></td>
            <td>
              @if($c->is_blocked)
                <span class="badge bg-danger">Blocked</span>
              @else
                <span class="badge bg-success">Active</span>
              @endif
            </td>
            <td class="small text-muted">{{ $c->created_at->format('d M Y') }}</td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-1">
                <a href="{{ route('admin.clients.view', $c->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                @if($c->is_blocked)
                <form action="{{ route('admin.clients.unblock', $c->id) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-success" title="Unblock"><i class="bi bi-unlock"></i></button>
                </form>
                @else
                <form action="{{ route('admin.clients.block', $c->id) }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-warning" onclick="return confirm('Block this client?')" title="Block">
                    <i class="bi bi-lock"></i>
                  </button>
                </form>
                @endif
                <form action="{{ route('admin.clients.delete', $c->id) }}" method="POST">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete permanently?')">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No clients found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($clients->hasPages())
  <div class="card-footer bg-white">{{ $clients->links() }}</div>
  @endif
</div>
@endsection

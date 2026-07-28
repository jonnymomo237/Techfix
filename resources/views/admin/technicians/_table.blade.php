<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">{{ $title ?? 'Technicians' }}</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>City</th><th>Status</th><th>Joined</th><th></th></tr></thead>
        <tbody>
          @forelse($technicians as $t)
          <tr>
            <td class="fw-semibold">{{ $t->name }}</td>
            <td class="small">{{ $t->email }}</td>
            <td>{{ $t->city ?? '—' }}</td>
            <td>
              @if($t->is_suspended)<span class="badge bg-danger">Suspended</span>
              @elseif($t->is_verified)<span class="badge bg-success">Verified</span>
              @else<span class="badge bg-warning text-dark">Pending</span>@endif
            </td>
            <td class="small text-muted">{{ $t->created_at->format('d M Y') }}</td>
            <td class="text-end">
              <a href="{{ route('admin.technicians.view', $t->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No technicians found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($technicians instanceof \Illuminate\Pagination\LengthAwarePaginator && $technicians->hasPages())
  <div class="card-footer bg-white">{{ $technicians->links() }}</div>
  @endif
</div>

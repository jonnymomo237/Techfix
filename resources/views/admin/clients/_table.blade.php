<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">{{ $title ?? 'Clients' }}</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse($clients as $c)
          <tr>
            <td class="fw-semibold">{{ $c->name }}</td>
            <td class="small">{{ $c->email }}</td>
            <td class="small">{{ $c->phone ?? '—' }}</td>
            <td>{{ $c->bookings_as_client_count ?? 0 }}</td>
            <td>@if($c->is_blocked)<span class="badge bg-danger">Blocked</span>@else<span class="badge bg-success">Active</span>@endif</td>
            <td class="text-end">
              <a href="{{ route('admin.clients.view', $c->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No clients found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($clients->hasPages())<div class="card-footer bg-white">{{ $clients->links() }}</div>@endif
</div>

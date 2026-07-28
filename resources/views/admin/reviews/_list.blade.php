<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr><th>Client</th><th>Technician</th><th>Rating</th><th>Comment</th><th>Date</th><th></th></tr></thead>
        <tbody>
          @forelse($reviews as $r)
          <tr>
            <td class="small">{{ $r->client?->name ?? '—' }}</td>
            <td class="small">{{ $r->technician?->name ?? '—' }}</td>
            <td>{{ $r->rating }}★</td>
            <td class="small">{{ Str::limit($r->comment, 50) }}</td>
            <td class="small text-muted">{{ $r->created_at->format('d M Y') }}</td>
            <td class="text-end">
              @if(!$r->is_approved)
              <form action="{{ route('admin.reviews.approve', $r->id) }}" method="POST" class="d-inline">@csrf
                <button class="btn btn-sm btn-success">Approve</button>
              </form>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No reviews.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($reviews->hasPages())<div class="card-footer">{{ $reviews->links() }}</div>@endif
</div>

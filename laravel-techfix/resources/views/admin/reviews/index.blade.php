@extends('layouts.app')
@section('title','Reviews')
@section('page-title','Manage Reviews')
@section('content')
<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">All Reviews</h6></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Client</th><th>Technician</th><th>Rating</th><th>Comment</th><th>Date</th><th>Approved</th><th class="text-end">Action</th>
        </tr></thead>
        <tbody>
          @forelse($reviews as $r)
          <tr>
            <td class="small fw-semibold">{{ $r->client?->name ?? '—' }}</td>
            <td class="small">{{ $r->technician?->name ?? '—' }}</td>
            <td><span class="text-warning fw-bold">{{ $r->rating }}</span><span class="text-warning">★</span></td>
            <td class="small" style="max-width:220px">{{ Str::limit($r->comment, 60) }}</td>
            <td class="small text-muted">{{ $r->created_at->format('d M Y') }}</td>
            <td>
              @if($r->is_approved)
                <span class="badge bg-success">Approved</span>
              @else
                <span class="badge bg-secondary">Hidden</span>
              @endif
            </td>
            <td class="text-end">
              <form action="{{ route('admin.reviews.toggle', $r) }}" method="POST">
                @csrf
                <button class="btn btn-sm {{ $r->is_approved ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                  {{ $r->is_approved ? 'Hide' : 'Approve' }}
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No reviews yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($reviews->hasPages())
  <div class="card-footer bg-white">{{ $reviews->links() }}</div>
  @endif
</div>
@endsection

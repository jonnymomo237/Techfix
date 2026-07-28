@extends('admin.layouts.master')
@section('title','Client Profile')
@section('page-title','Client Detail')
@section('content')
<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-center p-4">
      <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-3"
           style="width:72px;height:72px;background:#6610f2;font-size:1.8rem">
        {{ strtoupper(substr($client->name,0,1)) }}
      </div>
      <h5 class="fw-bold mb-0">{{ $client->name }}</h5>
      <div class="text-muted small mb-3">{{ $client->email }}</div>
      @if($client->is_blocked)
        <span class="badge bg-danger mb-3">Blocked</span>
      @else
        <span class="badge bg-success mb-3">Active</span>
      @endif
      <div class="d-flex flex-column gap-2">
        @if($client->is_blocked)
        <form action="{{ route('admin.clients.unblock', $client->id) }}" method="POST">
          @csrf
          <button class="btn btn-success btn-sm w-100"><i class="bi bi-unlock me-1"></i> Unblock</button>
        </form>
        @else
        <form action="{{ route('admin.clients.block', $client->id) }}" method="POST">
          @csrf
          <button class="btn btn-warning btn-sm w-100" onclick="return confirm('Block this client?')">
            <i class="bi bi-lock me-1"></i> Block
          </button>
        </form>
        @endif
      </div>
      <hr>
      <p class="small text-start mb-1"><strong>Phone:</strong> {{ $client->phone ?? 'N/A' }}</p>
      <p class="small text-start mb-0"><strong>Joined:</strong> {{ $client->created_at->format('d M Y') }}</p>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Booking History</h6></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Reference</th><th>Service</th><th>Technician</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
              @forelse($bookings as $b)
              <tr>
                <td class="small">{{ $b->reference }}</td>
                <td class="small">{{ Str::limit($b->service,20) }}</td>
                <td class="small">{{ $b->technician?->name ?? '—' }}</td>
                <td class="small">{{ $b->scheduled_date?->format('d M Y') }}</td>
                <td class="small">XAF {{ number_format($b->total_amount) }}</td>
                <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No bookings.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      @if($bookings->hasPages())<div class="card-footer">{{ $bookings->links() }}</div>@endif
    </div>
  </div>
</div>
@endsection

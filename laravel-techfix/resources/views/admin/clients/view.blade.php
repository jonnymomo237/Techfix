@extends('layouts.app')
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
        <form action="{{ route('admin.users.block', $client) }}" method="POST">
          @csrf
          <button class="btn {{ $client->is_blocked ? 'btn-success' : 'btn-warning' }} btn-sm w-100"
                  onclick="return confirm('Confirm action?')">
            <i class="bi bi-{{ $client->is_blocked ? 'unlock' : 'lock' }} me-1"></i>
            {{ $client->is_blocked ? 'Unblock User' : 'Block User' }}
          </button>
        </form>
      </div>
      <hr>
      @foreach([
        ['bi-telephone-fill','Phone',$client->phone ?? 'N/A'],
        ['bi-geo-alt-fill','City',$client->city ?? 'N/A'],
        ['bi-calendar-fill','Joined',$client->created_at->format('d M Y')],
      ] as [$icon,$label,$val])
      <div class="d-flex align-items-center gap-2 mb-2 text-start">
        <i class="bi {{ $icon }} small" style="color:#06BBCC"></i>
        <span class="text-muted small">{{ $label }}:</span>
        <span class="small fw-semibold">{{ $val }}</span>
      </div>
      @endforeach
    </div>
  </div>
  <div class="col-md-8">
    <div class="row g-2 mb-3">
      @foreach([
        ['Total Bookings',$client->bookingsAsClient->count(),'bi-calendar-check-fill','#06BBCC'],
        ['Completed',$client->bookingsAsClient->where('status','completed')->count(),'bi-check-circle-fill','#198754'],
        ['Reviews Given',$client->reviewsGiven->count(),'bi-star-fill','#ffc107'],
        ['Total Spent','XAF '.number_format($client->payments->where('status','paid')->sum('amount')),'bi-cash-coin','#0d6efd'],
      ] as [$label,$val,$icon,$color])
      <div class="col-6">
        <div class="card p-3 text-center">
          <i class="bi {{ $icon }} fs-4 mb-1" style="color:{{ $color }}"></i>
          <div class="fw-bold">{{ $val }}</div>
          <div class="text-muted small">{{ $label }}</div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="card">
      <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Booking History</h6></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table mb-0">
            <thead><tr><th>Reference</th><th>Service</th><th>Technician</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
              @forelse($client->bookingsAsClient->take(8) as $b)
              <tr>
                <td class="small">{{ $b->reference }}</td>
                <td class="small">{{ Str::limit($b->service,20) }}</td>
                <td class="small">{{ $b->technician?->name ?? '—' }}</td>
                <td class="small">{{ $b->scheduled_date?->format('d M Y') }}</td>
                <td class="small">XAF {{ number_format($b->total_amount) }}</td>
                <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span></td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">No bookings.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

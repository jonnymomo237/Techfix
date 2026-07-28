@extends('admin.layouts.master')
@section('title','Bookings')
@section('page-title', $pageTitle ?? 'All Bookings')
@section('content')
<div class="card">
  <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Manage Bookings</h6></div>
  <div class="card-body border-bottom">
    <form class="row g-2" method="GET">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by reference..." value="{{ request('search') }}">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">All Statuses</option>
          @foreach(\App\Models\Booking::STATUSES as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Filter</button>
        <a href="{{ route('admin.bookings') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Reference</th><th>Client</th><th>Technician</th><th>Service</th>
          <th>Date</th><th>Amount</th><th>Status</th>
        </tr></thead>
        <tbody>
          @forelse($bookings as $b)
          <tr>
            <td><span class="badge bg-light text-dark font-monospace">{{ $b->reference }}</span></td>
            <td class="small">{{ $b->client?->name ?? '—' }}</td>
            <td class="small">{{ $b->technician?->name ?? '—' }}</td>
            <td class="small">{{ Str::limit($b->service, 25) }}</td>
            <td class="small">{{ $b->scheduled_date?->format('d M Y H:i') }}</td>
            <td class="small fw-semibold">XAF {{ number_format($b->total_amount) }}</td>
            <td><span class="badge bg-{{ $b->status_badge }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No bookings found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($bookings->hasPages())
  <div class="card-footer bg-white">{{ $bookings->links() }}</div>
  @endif
</div>
@endsection

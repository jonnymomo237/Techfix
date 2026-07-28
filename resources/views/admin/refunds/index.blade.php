@extends('admin.layouts.master')
@section('title','Refunds')
@section('page-title','Manage Refunds')
@section('content')
<div class="card">
  <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-bold">All Refund Requests</h6>
    <div class="btn-group btn-group-sm">
      <a href="{{ route('admin.refunds') }}" class="btn btn-{{ !request('status') ? 'primary' : 'outline-secondary' }}">All</a>
      <a href="{{ route('admin.refunds', ['status' => 'pending']) }}" class="btn btn-{{ request('status') === 'pending' ? 'primary' : 'outline-secondary' }}">Pending</a>
      <a href="{{ route('admin.refunds', ['status' => 'approved']) }}" class="btn btn-{{ request('status') === 'approved' ? 'primary' : 'outline-secondary' }}">Approved</a>
      <a href="{{ route('admin.refunds', ['status' => 'completed']) }}" class="btn btn-{{ request('status') === 'completed' ? 'primary' : 'outline-secondary' }}">Completed</a>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead><tr>
          <th>Client</th><th>Booking</th><th>Amount</th><th>Reason</th><th>Status</th><th>Requested</th><th class="text-end">Action</th>
        </tr></thead>
        <tbody>
          @forelse($refunds as $r)
          <tr>
            <td class="small fw-semibold">{{ $r->client?->name ?? '—' }}</td>
            <td class="small text-monospace">{{ $r->booking?->reference ?? '—' }}</td>
            <td class="small">XAF {{ number_format($r->amount) }}</td>
            <td class="small">{{ $r->reason_label }}</td>
            <td><span class="badge bg-{{ $r->status_badge }}">{{ ucfirst($r->status) }}</span></td>
            <td class="small text-muted">{{ $r->requested_at->format('d M Y') }}</td>
            <td class="text-end">
              <a href="{{ route('admin.refunds.view', $r->id) }}" class="btn btn-sm btn-outline-primary btn-view">View</a>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No refund requests found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($refunds->hasPages())
  <div class="card-footer bg-white">{{ $refunds->links() }}</div>
  @endif
</div>
@endsection

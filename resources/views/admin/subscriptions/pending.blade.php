@extends('admin.layouts.master')
@section('title','Pending Subscriptions')
@section('page-title','Pending Subscriptions')
@section('content')

<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Pending Subscriptions <span class="badge bg-warning ms-2">{{ $subscriptions->total() }}</span></h5>
        <a href="{{ route('admin.subscriptions') }}" class="btn btn-sm btn-outline-secondary">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Technician</th>
                <th>Plan Type</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Transaction ID</th>
                <th>Requested</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($subscriptions as $sub)
              <tr>
                <td>
                  <strong>{{ $sub->technician?->name ?? '—' }}</strong>
                  <div class="small text-muted">{{ $sub->technician?->email }}</div>
                  <div class="small">{{ $sub->technician?->phone }}</div>
                </td>
                <td><span class="badge bg-info">{{ ucfirst($sub->plan_type) }}</span></td>
                <td><strong>XAF {{ number_format($sub->amount) }}</strong></td>
                <td>{{ ucfirst(str_replace('_', ' ', $sub->payment_method ?? 'N/A')) }}</td>
                <td>
                  @if($sub->transaction_id)
                    <code class="small">{{ Str::limit($sub->transaction_id, 16) }}</code>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td>{{ $sub->created_at->format('d M Y H:i') }}</td>
                <td>
                  <a href="{{ route('admin.subscriptions.view', $sub->id) }}" class="btn btn-sm btn-primary">Review</a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No pending subscriptions</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    {{ $subscriptions->render() }}
  </div>
</div>

@endsection

@extends('admin.layouts.master')
@section('title','Subscriptions')
@section('page-title','Subscriptions')
@section('content')

<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">All Subscriptions</h5>
        <div class="btn-group" role="group">
          <a href="{{ route('admin.subscriptions') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">All</a>
          <a href="{{ route('admin.subscriptions', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning' : 'btn-outline-secondary' }}">Pending</a>
          <a href="{{ route('admin.subscriptions', ['status' => 'active']) }}" class="btn btn-sm {{ request('status') === 'active' ? 'btn-success' : 'btn-outline-secondary' }}">Active</a>
          <a href="{{ route('admin.subscriptions', ['status' => 'expired']) }}" class="btn btn-sm {{ request('status') === 'expired' ? 'btn-danger' : 'btn-outline-secondary' }}">Expired</a>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Technician</th>
                <th>Plan Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment Method</th>
                <th>Started</th>
                <th>Expires</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($subscriptions as $sub)
              <tr>
                <td>
                  <strong>{{ $sub->technician?->name ?? '—' }}</strong>
                  <div class="small text-muted">{{ $sub->technician?->email }}</div>
                </td>
                <td>{{ ucfirst($sub->plan_type) }}</td>
                <td><strong>XAF {{ number_format($sub->amount) }}</strong></td>
                <td>
                  <span class="badge bg-{{ $sub->getStatusBadgeClass() }}">{{ $sub->getStatusLabel() }}</span>
                </td>
                <td>
                  <small>{{ ucfirst(str_replace('_', ' ', $sub->payment_method ?? 'N/A')) }}</small>
                </td>
                <td>{{ $sub->starts_at ? $sub->starts_at->format('d M Y') : '—' }}</td>
                <td>
                  @if($sub->ends_at)
                    <span class="{{ $sub->isExpired() ? 'text-danger fw-bold' : '' }}">
                      {{ $sub->ends_at->format('d M Y') }}
                    </span>
                  @else
                    —
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.subscriptions.view', $sub->id) }}" class="btn btn-sm btn-outline-primary btn-view">View</a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">No subscriptions found</td>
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

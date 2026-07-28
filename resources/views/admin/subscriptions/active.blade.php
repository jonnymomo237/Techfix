@extends('admin.layouts.master')
@section('title','Active Subscriptions')
@section('page-title','Active Subscriptions')
@section('content')

<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Active Subscriptions <span class="badge bg-success ms-2">{{ $subscriptions->total() }}</span></h5>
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
                <th>Active Since</th>
                <th>Expires</th>
                <th>Days Left</th>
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
                <td><span class="badge bg-info">{{ ucfirst($sub->plan_type) }}</span></td>
                <td><strong>XAF {{ number_format($sub->amount) }}</strong></td>
                <td>{{ ucfirst(str_replace('_', ' ', $sub->payment_method ?? 'N/A')) }}</td>
                <td>{{ $sub->starts_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ $sub->ends_at?->format('d M Y') ?? '—' }}</td>
                <td>
                  @php
                    $days = $sub->daysRemaining();
                    $badge_class = $days <= 7 ? 'danger' : ($days <= 30 ? 'warning' : 'success');
                  @endphp
                  <span class="badge bg-{{ $badge_class }}">{{ $days ?? 0 }} days</span>
                </td>
                <td>
                  <a href="{{ route('admin.subscriptions.view', $sub->id) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">No active subscriptions</td>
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

@extends('admin.layouts.master')
@section('title','Expired Subscriptions')
@section('page-title','Expired Subscriptions')
@section('content')

<div class="row mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Expired Subscriptions <span class="badge bg-danger ms-2">{{ $subscriptions->total() }}</span></h5>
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
                <th>Status</th>
                <th>Started</th>
                <th>Expired</th>
                <th>Days Since Expiry</th>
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
                <td><span class="badge bg-secondary">{{ ucfirst($sub->plan_type) }}</span></td>
                <td>XAF {{ number_format($sub->amount) }}</td>
                <td>
                  <span class="badge bg-{{ $sub->getStatusBadgeClass() }}">{{ $sub->getStatusLabel() }}</span>
                </td>
                <td>{{ $sub->starts_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ $sub->ends_at?->format('d M Y') ?? '—' }}</td>
                <td>
                  @if($sub->ends_at)
                    {{ abs(now()->diffInDays($sub->ends_at)) }} days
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
                <td colspan="8" class="text-center text-muted py-4">No expired subscriptions</td>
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

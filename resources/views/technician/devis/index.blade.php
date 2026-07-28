@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ __('My Quotes') }}</h4>
                    <a href="{{ route('technician.devis.create') }}" class="btn btn-light btn-sm">
                        {{ __('+ Submit New Quote') }}
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($devis->isEmpty())
                        <div class="alert alert-info">
                            {{ __('You have not submitted any quotes yet. ') }}
                            <a href="{{ route('technician.devis.create') }}">{{ __('Submit your first quote') }}</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('Client') }}</th>
                                        <th>{{ __('Job') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Duration') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($devis as $quote)
                                        <tr>
                                            <td>
                                                <strong>{{ $quote->client->name }}</strong><br>
                                                <small class="text-muted">{{ $quote->client->email }}</small>
                                            </td>
                                            <td>{{ $quote->jobRequest->title ?? 'N/A' }}</td>
                                            <td><strong>${{ number_format($quote->total_amount, 2) }}</strong></td>
                                            <td>{{ $quote->estimated_duration_hours }} hours</td>
                                            <td>
                                                <span class="badge bg-{{ $quote->status === 'pending' ? 'warning' : ($quote->status === 'accepted' ? 'success' : 'danger') }}">
                                                    {{ ucfirst($quote->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('technician.devis.show', $quote) }}" class="btn btn-sm btn-primary">
                                                    {{ __('View') }}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $devis->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

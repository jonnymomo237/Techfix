@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $jobRequest->title }}</h4>
                        <span class="badge bg-{{ $jobRequest->status === 'open' ? 'success' : ($jobRequest->status === 'cancelled' ? 'danger' : 'info') }}">
                            {{ ucfirst($jobRequest->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Category') }}:</strong> {{ $jobRequest->category->name }}
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Service Type') }}:</strong> {{ $jobRequest->service_type }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Location') }}:</strong> {{ $jobRequest->location }}, {{ $jobRequest->city ?? 'N/A' }}
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Preferred Date') }}:</strong> {{ $jobRequest->preferred_date->format('M d, Y') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ __('Budget Range') }}:</strong> ${{ number_format($jobRequest->budget_min, 2) }} - ${{ number_format($jobRequest->budget_max, 2) }}
                        </div>
                        <div class="col-md-6">
                            <strong>{{ __('Urgency') }}:</strong> 
                            <span class="badge bg-{{ $jobRequest->urgency === 'high' ? 'danger' : ($jobRequest->urgency === 'normal' ? 'warning' : 'info') }}">
                                {{ ucfirst($jobRequest->urgency) }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <strong>{{ __('Description') }}</strong>
                        <p class="mt-2">{{ $jobRequest->description }}</p>
                    </div>

                        @if(Auth::user()->isClient() && $jobRequest->status === 'open')
                        <div class="mt-4 d-flex gap-2">
                            <a href="{{ route('client.job-requests.edit', $jobRequest) }}" class="btn btn-primary">{{ __('Edit') }}</a>
                            <form action="{{ route('client.job-requests.cancel', $jobRequest) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('Cancel this job request?') }}')">
                                    {{ __('Cancel Request') }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quotes Section --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Received Quotes') }} ({{ $jobRequest->devis->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($jobRequest->devis->isEmpty())
                        <p class="text-muted">{{ __('No quotes received yet.') }}</p>
                    @else
                        @foreach($jobRequest->devis as $devis)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $devis->technician->name }}</h6>
                                        <small class="text-muted">{{ __('Rating') }}: ⭐ {{ $devis->technician->average_rating ?? 'N/A' }}</small>
                                    </div>
                                    <span class="badge bg-{{ $devis->status === 'pending' ? 'warning' : ($devis->status === 'accepted' ? 'success' : 'danger') }}">
                                        {{ ucfirst($devis->status) }}
                                    </span>
                                </div>

                                <p class="mb-2"><strong>{{ __('Total Amount') }}:</strong> ${{ number_format($devis->total_amount, 2) }}</p>
                                <p class="mb-2"><strong>{{ __('Duration') }}:</strong> {{ $devis->estimated_duration_hours }} hours</p>
                                <p class="mb-3"><small>{{ $devis->scope_of_work }}</small></p>

                                @if($devis->status === 'pending' && Auth::user()->isClient())
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('client.devis.accept', $devis) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                {{ __('Accept Quote') }}
                                            </button>
                                        </form>
                                        <form action="{{ route('client.devis.reject', $devis) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                {{ __('Reject') }}
                                            </button>
                                        </form>
                                        <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modifyModal-{{ $devis->id }}">
                                            {{ __('Request Modification') }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Job Info') }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>{{ __('Posted By') }}:</strong></p>
                    <p class="mb-3">
                        {{ $jobRequest->client->name }}<br>
                        <small class="text-muted">{{ $jobRequest->client->email }}</small>
                    </p>
                    @if(Auth::user()->isTechnician())
                        <div class="d-grid mb-3">
                            <a href="{{ route('messages.conversation', $jobRequest->client->id) }}" class="btn btn-primary btn-sm">
                                {{ __('Message Client') }}
                            </a>
                        </div>
                    @endif

                    <p><strong>{{ __('Posted') }}:</strong> {{ $jobRequest->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modify Quote Modals --}}
@foreach($jobRequest->devis as $devis)
    <div class="modal fade" id="modifyModal-{{ $devis->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('client.devis.modify', $devis) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Request Modification') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="client_feedback" class="form-label">{{ __('Your Feedback') }}</label>
                            <textarea class="form-control" name="client_feedback" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Send') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

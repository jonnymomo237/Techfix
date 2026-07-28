@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ __('Quote Details') }}</h4>
                        <span class="badge bg-{{ $devis->status === 'pending' ? 'warning' : ($devis->status === 'accepted' ? 'success' : 'danger') }}">
                            {{ ucfirst($devis->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>{{ __('From') }}</h6>
                            <strong>{{ $devis->technician->name }}</strong><br>
                            <small class="text-muted">{{ $devis->technician->email }}</small><br>
                            <small>⭐ Rating: {{ $devis->technician->average_rating ?? 'N/A' }}</small>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('To') }}</h6>
                            <strong>{{ $devis->client->name }}</strong><br>
                            <small class="text-muted">{{ $devis->client->email }}</small>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>{{ __('Job') }}</h6>
                            <p class="mb-0">{{ $devis->jobRequest->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('Submitted') }}</h6>
                            <p class="mb-0">{{ $devis->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h6>{{ __('Scope of Work') }}</h6>
                        <p>{{ $devis->scope_of_work }}</p>
                    </div>

                    @if($devis->special_conditions)
                        <div class="mb-4">
                            <h6>{{ __('Special Conditions') }}</h6>
                            <p>{{ $devis->special_conditions }}</p>
                        </div>
                    @endif

                    @if($devis->notes)
                        <div class="mb-4">
                            <h6>{{ __('Additional Notes') }}</h6>
                            <p>{{ $devis->notes }}</p>
                        </div>
                    @endif

                    <hr>

                    <div class="mb-4">
                        <h6>{{ __('Cost Breakdown') }}</h6>
                        <table class="table table-sm">
                            <tbody>
                                <tr>
                                    <td>{{ __('Labor') }}</td>
                                    <td class="text-end">${{ number_format($devis->cost_breakdown['labor'] ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('Materials') }}</td>
                                    <td class="text-end">${{ number_format($devis->cost_breakdown['materials'] ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('Other Costs') }}</td>
                                    <td class="text-end">${{ number_format($devis->cost_breakdown['other'] ?? 0, 2) }}</td>
                                </tr>
                                <tr class="table-light fw-bold">
                                    <td>{{ __('Total') }}</td>
                                    <td class="text-end">${{ number_format($devis->total_amount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-4">
                        <h6>{{ __('Estimated Duration') }}</h6>
                        <p>{{ $devis->estimated_duration_hours }} hours</p>
                    </div>

                    @if($devis->status === 'pending' && Auth::user()->isClient())
                        <div class="d-grid gap-2">
                            <form action="{{ route('client.devis.accept', $devis) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg">
                                    {{ __('Accept Quote') }}
                                </button>
                            </form>
                            <form action="{{ route('client.devis.reject', $devis) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('{{ __('Reject this quote?') }}')">
                                    {{ __('Reject Quote') }}
                                </button>
                            </form>
                        </div>
                    @endif

                    @if($devis->booking)
                        <div class="alert alert-success mt-3">
                            {{ __('This quote has been accepted and a booking has been created (Reference: ') }}<strong>{{ $devis->booking->reference }}</strong>)
                        </div>
                    @endif
                </div>
            </div>

            {{-- Messages --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Message Technician') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('messages.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ Auth::user()->isClient() ? $devis->technician_id : $devis->client_id }}">
                        <input type="hidden" name="job_request_id" value="{{ $devis->job_request_id }}">
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">{{ __('Send a Message') }}</label>
                            <textarea class="form-control" id="message" name="message" rows="3" placeholder="{{ __('Ask questions, negotiate, or clarify details...') }}" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('Send Message') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">{{ __('Job Completion Status') }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6 text-center">
                            <div class="p-3 rounded" style="background-color: {{ $jobCompletion->technician_confirmed ? '#d4edda' : '#f8f9fa' }};">
                                <h6>{{ __('Technician Confirmation') }}</h6>
                                @if($jobCompletion->technician_confirmed)
                                    <span class="badge bg-success">✓ {{ __('Confirmed') }}</span>
                                    <p class="small mt-2">{{ $jobCompletion->technician_confirmed_at?->format('M d, Y H:i') }}</p>
                                @else
                                    <span class="badge bg-warning">{{ __('Pending') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6 text-center">
                            <div class="p-3 rounded" style="background-color: {{ $jobCompletion->client_confirmed ? '#d4edda' : '#f8f9fa' }};">
                                <h6>{{ __('Client Confirmation') }}</h6>
                                @if($jobCompletion->client_confirmed)
                                    <span class="badge bg-success">✓ {{ __('Confirmed') }}</span>
                                    <p class="small mt-2">{{ $jobCompletion->client_confirmed_at?->format('M d, Y H:i') }}</p>
                                @else
                                    <span class="badge bg-warning">{{ __('Pending') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Booking Info --}}
                    <div class="alert alert-light border">
                        <h6>{{ __('Booking Information') }}</h6>
                        <p><strong>{{ __('Reference') }}:</strong> {{ $booking->reference }}</p>
                        <p><strong>{{ __('Service') }}:</strong> {{ $booking->service }}</p>
                        <p><strong>{{ __('Amount') }}:</strong> ${{ number_format($booking->total_amount, 2) }}</p>
                        <p class="mb-0"><strong>{{ __('Status') }}:</strong> <span class="badge bg-{{ $booking->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($booking->status) }}</span></p>
                    </div>
                </div>
            </div>

            {{-- Technician Confirmation Form --}}
            @if(Auth::user()->isTechnician() && $jobCompletion->technician_id === Auth::id() && !$jobCompletion->technician_confirmed)
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('Confirm Job Completion') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('job-completions.confirm-technician', $booking) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="technician_notes" class="form-label">{{ __('Work Completion Notes') }}</label>
                                <textarea class="form-control" id="technician_notes" name="technician_notes" rows="4" placeholder="{{ __('Describe what was completed, any issues encountered, etc.') }}"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="photo_url" class="form-label">{{ __('Before/After Photo URL (optional)') }}</label>
                                <input type="url" class="form-control" id="photo_url" name="photo_url" placeholder="https://...">
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                {{ __('Confirm Completion') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Client Confirmation Form --}}
            @if(Auth::user()->isClient() && $jobCompletion->client_id === Auth::id() && !$jobCompletion->client_confirmed && $jobCompletion->technician_confirmed)
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('Confirm Work Completion') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($jobCompletion->technician_notes)
                            <div class="alert alert-info mb-3">
                                <strong>{{ __('Technician Notes') }}:</strong>
                                <p>{{ $jobCompletion->technician_notes }}</p>
                            </div>
                        @endif

                        <form action="{{ route('job-completions.confirm-client', $booking) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="client_notes" class="form-label">{{ __('Your Comments') }}</label>
                                <textarea class="form-control" id="client_notes" name="client_notes" rows="4" placeholder="{{ __('Was the work completed as expected? Any issues?') }}"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="satisfaction" class="form-label">{{ __('Satisfaction Level') }}</label>
                                <select class="form-control" id="satisfaction" name="satisfaction" required>
                                    <option value="">{{ __('Select satisfaction level') }}</option>
                                    <option value="satisfied">{{ __('Satisfied') }}</option>
                                    <option value="partial">{{ __('Partially Satisfied') }}</option>
                                    <option value="unsatisfied">{{ __('Unsatisfied') }}</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                {{ __('Confirm Completion') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Already Completed --}}
            @if($jobCompletion->isFullyConfirmed())
                <div class="alert alert-success text-center">
                    <h5>✓ {{ __('Job Completed!') }}</h5>
                    <p>{{ __('Both parties have confirmed the job completion. You can now proceed with payment and review.') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

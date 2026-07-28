@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ __('Available Jobs') }}</h4>
                    <a href="{{ route('technician.devis.index') }}" class="btn btn-light btn-sm">
                        {{ __('My Quotes') }}
                    </a>
                </div>
                <div class="card-body">
                    @if($jobRequests->isEmpty())
                        <div class="alert alert-info">
                            {{ __('No job requests available at the moment. Check back soon!') }}
                        </div>
                    @else
                        <div class="row">
                            @foreach($jobRequests as $job)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="card-title">{{ $job->title }}</h5>
                                                <span class="badge bg-{{ $job->urgency === 'high' ? 'danger' : ($job->urgency === 'normal' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($job->urgency) }}
                                                </span>
                                            </div>

                                            <p class="text-muted mb-2">
                                                <strong>{{ $job->category->name }}</strong> • 
                                                {{ $job->location }}
                                            </p>

                                            <p class="card-text">{{ Str::limit($job->description, 100) }}</p>

                                            <div class="mb-3">
                                                <p class="mb-1">
                                                    <strong>{{ __('Budget') }}:</strong><br>
                                                    ${{ number_format($job->budget_min, 2) }} - ${{ number_format($job->budget_max, 2) }}
                                                </p>
                                                <p class="mb-1">
                                                    <strong>{{ __('Needed By') }}:</strong><br>
                                                    {{ $job->preferred_date->format('M d, Y') }}
                                                </p>
                                                <p class="mb-0">
                                                    <strong>{{ __('Quotes') }}:</strong><br>
                                                    {{ $job->devis->count() }} submitted
                                                </p>
                                            </div>

                                            <div class="d-grid gap-2">
                                                <a href="{{ route('client.job-requests.show', $job) }}" class="btn btn-primary btn-sm">
                                                    {{ __('View Details') }}
                                                </a>
                                                @if(!$job->devis->where('technician_id', Auth::id())->count())
                                                    <a href="{{ route('technician.devis.create') }}?job={{ $job->id }}" class="btn btn-success btn-sm">
                                                        {{ __('Submit Quote') }}
                                                    </a>
                                                @else
                                                    <button class="btn btn-outline-success btn-sm" disabled>
                                                        {{ __('Quote Already Submitted') }}
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{ $jobRequests->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ __('My Job Requests') }}</h4>
                    <a href="{{ route('client.job-requests.create') }}" class="btn btn-light btn-sm">
                        {{ __('+ Post New Job') }}
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($jobRequests->isEmpty())
                        <div class="alert alert-info">
                            {{ __('You have not posted any jobs yet. ') }}
                            <a href="{{ route('client.job-requests.create') }}">{{ __('Post your first job') }}</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('Title') }}</th>
                                        <th>{{ __('Category') }}</th>
                                        <th>{{ __('Budget') }}</th>
                                        <th>{{ __('Quotes') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobRequests as $job)
                                        <tr>
                                            <td><strong>{{ $job->title }}</strong></td>
                                            <td>{{ $job->category->name }}</td>
                                            <td>${{ number_format($job->budget_min, 2) }} - ${{ number_format($job->budget_max, 2) }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ $job->devis->count() }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $job->status === 'open' ? 'success' : ($job->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($job->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('client.job-requests.show', $job) }}" class="btn btn-sm btn-primary">
                                                    {{ __('View') }}
                                                </a>
                                                @if($job->status === 'open')
                                                    <a href="{{ route('client.job-requests.edit', $job) }}" class="btn btn-sm btn-outline-secondary">
                                                        {{ __('Edit') }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $jobRequests->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

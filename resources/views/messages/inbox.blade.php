@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('Conversations') }}</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($conversations as $conv)
                        <a href="{{ route('messages.conversation', $conv['user']->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $conv['user']->name }}</h6>
                                @if($conv['last_message'] && !$conv['last_message']->is_read && $conv['last_message']->receiver_id === Auth::id())
                                    <span class="badge bg-primary">1</span>
                                @endif
                            </div>
                            <small class="text-muted">
                                {{ $conv['last_message']?->message ? Str::limit($conv['last_message']->message, 40) : __('No messages') }}
                            </small>
                        </a>
                    @empty
                        <div class="p-3 text-muted text-center">
                            {{ __('No conversations yet') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted">
                    {{ __('Select a conversation to view messages') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

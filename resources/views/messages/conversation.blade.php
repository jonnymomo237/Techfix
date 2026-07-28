@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm mb-3">
                <div class="card-body text-center">
                    <h6>{{ __('Chatting with') }}</h6>
                    <p class="mb-0 fw-bold">{{ $otherUser->name }}</p>
                    <small class="text-muted">{{ $otherUser->email }}</small>
                </div>
            </div>
            <a href="{{ route('messages.inbox') }}" class="btn btn-outline-secondary btn-sm w-100">
                {{ __('Back to Inbox') }}
            </a>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm" style="height: 500px; display: flex; flex-direction: column;">
                <div class="card-body flex-grow-1 overflow-auto" id="messagesContainer">
                    @forelse($messages as $message)
                        <div class="mb-3 {{ $message->sender_id === Auth::id() ? 'text-end' : 'text-start' }}">
                            <div class="d-inline-block p-2 rounded" style="max-width: 70%; background-color: {{ $message->sender_id === Auth::id() ? '#007bff' : '#e9ecef' }}; color: {{ $message->sender_id === Auth::id() ? 'white' : 'black' }};">
                                <p class="mb-1">{{ $message->message }}</p>
                                <small class="text-muted">{{ $message->created_at->format('H:i') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted">
                            <p>{{ __('No messages yet. Start the conversation!') }}</p>
                        </div>
                    @endforelse
                </div>

                <div class="card-footer border-top">
                    <form action="{{ route('messages.store') }}" method="POST" id="messageForm">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                        
                        <div class="input-group">
                            <input type="text" class="form-control" name="message" placeholder="{{ __('Type a message...') }}" required>
                            <button type="submit" class="btn btn-primary">{{ __('Send') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-scroll to bottom on load
const messagesContainer = document.getElementById('messagesContainer');
messagesContainer.scrollTop = messagesContainer.scrollHeight;

// Handle form submission with AJAX
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("messages.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload the page to show new message
            location.reload();
        }
    });
});
</script>
@endsection

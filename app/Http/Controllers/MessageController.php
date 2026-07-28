<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Booking;
use App\Models\JobRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function inbox()
    {
        $conversations = Message::where('receiver_id', Auth::id())
            ->select('sender_id')
            ->distinct()
            ->with('sender')
            ->get()
            ->map(function ($msg) {
                return [
                    'user' => $msg->sender,
                    'last_message' => Message::where(function ($q) use ($msg) {
                        $q->where('sender_id', Auth::id())->where('receiver_id', $msg->sender_id);
                    })->orWhere(function ($q) use ($msg) {
                        $q->where('sender_id', $msg->sender_id)->where('receiver_id', Auth::id());
                    })->latest()->first(),
                ];
            });

        return view('messages.inbox', compact('conversations'));
    }

    public function conversation($userId)
    {
        $otherUser = User::where('id', $userId)->firstOrFail();

        $messages = Message::where(function ($q) use ($userId) {
            $q->where('sender_id', Auth::id())
              ->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->where('receiver_id', Auth::id());
        })->orderBy('created_at')->get();

        // Mark received messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('messages.conversation', compact('messages', 'otherUser'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_id'    => 'required|exists:users,id',
            'message'        => 'required|string|max:1000',
            'booking_id'     => 'nullable|exists:bookings,id',
            'job_request_id' => 'nullable|exists:job_requests,id',
        ]);

        $message = Message::create([
            'sender_id'      => Auth::id(),
            'receiver_id'    => $data['receiver_id'],
            'message'        => $data['message'],
            'booking_id'     => $data['booking_id'] ?? null,
            'job_request_id' => $data['job_request_id'] ?? null,
            'type'           => 'text',
            'is_read'        => false,
        ]);

        $message->load('sender', 'receiver', 'booking', 'jobRequest');

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'receiver_id' => $message->receiver_id,
                'message' => $message->message,
                'booking_id' => $message->booking_id,
                'job_request_id' => $message->job_request_id,
                'type' => $message->type,
                'is_read' => $message->is_read,
                'created_at' => $message->created_at,
                'updated_at' => $message->updated_at,
                'sender' => $message->sender ? ['id' => $message->sender->id, 'name' => $message->sender->name] : null,
                'receiver' => $message->receiver ? ['id' => $message->receiver->id, 'name' => $message->receiver->name] : null,
                'booking' => $message->booking ? ['id' => $message->booking->id, 'reference' => $message->booking->reference] : null,
                'job_request' => $message->jobRequest ? ['id' => $message->jobRequest->id, 'title' => $message->jobRequest->title] : null,
            ]
        ], 201);
    }

    public function markAsRead(Message $message)
    {
        abort_unless($message->receiver_id === Auth::id(), 403);
        $message->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function show(Message $message)
    {
        //
    }

    public function edit(Message $message)
    {
        //
    }

    public function update(Request $request, Message $message)
    {
        //
    }

    public function destroy(Message $message)
    {
        //
    }
}

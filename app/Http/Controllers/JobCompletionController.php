<?php

namespace App\Http\Controllers;

use App\Models\JobCompletion;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobCompletionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Booking $booking)
    {
        $jobCompletion = JobCompletion::where('booking_id', $booking->id)->firstOrFail();

        if (Auth::user()->isTechnician()) {
            abort_unless($jobCompletion->technician_id === Auth::id(), 403);
        } elseif (Auth::user()->isClient()) {
            abort_unless($jobCompletion->client_id === Auth::id(), 403);
        }

        return view('job-completions.show', compact('jobCompletion', 'booking'));
    }

    public function confirmTechnician(Request $request, Booking $booking)
    {
        abort_unless(Auth::user()->isTechnician() && $booking->technician_id === Auth::id(), 403);

        $data = $request->validate([
            'technician_notes' => 'nullable|string|max:1000',
            'photo_url'        => 'nullable|url',
        ]);

        $jobCompletion = JobCompletion::where('booking_id', $booking->id)->firstOrFail();

            $jobCompletion->update([
                'technician_confirmed'    => true,
                'technician_confirmed_at' => now(),
                'technician_notes'        => $data['technician_notes'] ?? null,
            ]);

            // Mark awaiting client confirmation first
            $booking->update(['status' => 'awaiting_client_confirmation']);

            // Notify client that technician marked the job complete and ask them to confirm
            if ($booking->client) {
                $booking->client->notify(new BookingStatusNotification($booking, 'awaiting_confirmation'));
            }

            if ($jobCompletion->isFullyConfirmed()) {
                $jobCompletion->update([
                    'completion_finalized_at' => now(),
                ]);
                $booking->update(['status' => 'completed']);

                // Notify client that booking is completed and prompt review
                if ($booking->client) {
                    $booking->client->notify(new BookingStatusNotification($booking, 'completed'));
                }

                // If the user who performed the action was the client, redirect them to the review form
                if (Auth::user()->isClient()) {
                    return redirect()->route('client.review.form', $booking)->with('success', 'Job marked completed — please rate your technician.');
                }
            }

        return back()->with('success', 'Completion confirmed! Awaiting client confirmation.');
    }

    public function confirmClient(Request $request, Booking $booking)
    {
        abort_unless(Auth::user()->isClient() && $booking->client_id === Auth::id(), 403);

        $data = $request->validate([
            'client_notes' => 'nullable|string|max:1000',
            'satisfaction'  => 'required|in:satisfied,partial,unsatisfied',
        ]);

        $jobCompletion = JobCompletion::where('booking_id', $booking->id)->firstOrFail();

        $jobCompletion->update([
            'client_confirmed'    => true,
            'client_confirmed_at' => now(),
            'client_notes'        => $data['client_notes'] ?? null,
        ]);

        if ($jobCompletion->isFullyConfirmed()) {
            $jobCompletion->update([
                'completion_finalized_at' => now(),
            ]);
            $booking->update(['status' => 'completed']);
            // If client confirmed and booking is now completed, redirect client to leave a review.
            if (Auth::user()->isClient()) {
                return redirect()->route('client.review.form', $booking)->with('success', 'Job marked completed — please rate your technician.');
            }
        } else {
            $booking->update(['status' => 'pending_payment']);
        }

        return back()->with('success', 'Completion confirmed! Ready for payment.');
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(JobCompletion $jobCompletion)
    {
        //
    }

    public function update(Request $request, JobCompletion $jobCompletion)
    {
        //
    }

    public function destroy(JobCompletion $jobCompletion)
    {
        //
    }
}

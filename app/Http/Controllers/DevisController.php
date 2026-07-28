<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\JobRequest;
use App\Models\Booking;
use App\Notifications\QuoteReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevisController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->isTechnician()) {
            $devis = Devis::where('technician_id', Auth::id())
                ->with('jobRequest', 'client')
                ->latest()
                ->paginate(15);
            return view('technician.devis.index', compact('devis'));
        } else {
            $devis = Devis::where('client_id', Auth::id())
                ->with('jobRequest', 'technician')
                ->latest()
                ->paginate(15);
            return view('client.devis.index', compact('devis'));
        }
    }

    public function indexAsClient()
    {
        $devis = Devis::where('client_id', Auth::id())
            ->with('jobRequest', 'technician')
            ->latest()
            ->paginate(15);
        return view('client.devis.index', compact('devis'));
    }

    public function create()
    {
        abort_unless(Auth::user()->isTechnician(), 403);
        $jobRequests = JobRequest::where('status', 'open')
            ->doesntHave('acceptedDevis')
            ->orderByDesc('urgency')
            ->get();

        return view('technician.devis.create', compact('jobRequests'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->isTechnician(), 403);

        $data = $request->validate([
            'job_request_id'           => 'nullable|exists:job_requests,id',
            'booking_id'               => 'nullable|exists:bookings,id',
            'scope_of_work'            => 'required|string|max:1000',
            'estimated_duration_hours' => 'required|numeric|min:0',
            'cost_breakdown'           => 'required|json',
            'total_amount'             => 'required|numeric|min:0',
            'special_conditions'       => 'nullable|string|max:500',
            'notes'                    => 'nullable|string|max:1000',
        ]);

        $booking = null;
        $jobRequest = null;
        $clientId = null;

        if (!empty($data['booking_id'])) {
            $booking = Booking::findOrFail($data['booking_id']);
            $clientId = $booking->client_id;
        } elseif (!empty($data['job_request_id'])) {
            $jobRequest = JobRequest::findOrFail($data['job_request_id']);
            $clientId = $jobRequest->client_id;
        } else {
            abort(422, 'Either booking_id or job_request_id is required.');
        }

        $devis = Devis::create([
            'job_request_id'           => $jobRequest->id ?? null,
            'booking_id'               => $booking->id ?? null,
            'technician_id'            => Auth::id(),
            'client_id'                => $clientId,
            'scope_of_work'            => $data['scope_of_work'],
            'estimated_duration_hours' => $data['estimated_duration_hours'],
            'cost_breakdown'           => json_decode($data['cost_breakdown'], true),
            'total_amount'             => $data['total_amount'],
            'special_conditions'       => $data['special_conditions'],
            'notes'                    => $data['notes'],
            'status'                   => 'pending',
        ]);

        // Update statuses and notify client
        try {
            if ($jobRequest) {
                if ($jobRequest->status === 'open') {
                    $jobRequest->update(['status' => 'in_negotiation']);
                }
            }

            if ($booking) {
                $booking->update(['status' => 'in_negotiation']);
            }

            // Notify client that a quote has been submitted
            $client = \App\Models\User::find($clientId);
            if ($client) {
                $client->notify(new \App\Notifications\QuoteReceived($devis));
            }
        } catch (\Exception $e) {
            logger()->error('Devis store notification failed: '.$e->getMessage());
        }

        return redirect()->route('devis.show', $devis)
            ->with('success', 'Quote submitted successfully!');
    }

    public function show(Devis $devis)
    {
        if (Auth::user()->isClient()) {
            abort_unless($devis->client_id === Auth::id(), 403);
        } elseif (Auth::user()->isTechnician()) {
            abort_unless($devis->technician_id === Auth::id(), 403);
        }

        $devis->load('jobRequest', 'technician', 'client', 'booking');

        return view('devis.show', compact('devis'));
    }

    public function accept(Request $request, Devis $devis)
    {
        abort_unless($devis->client_id === Auth::id() && $devis->status === 'pending', 403);

        $devis->update([
            'status'      => 'accepted',
            'accepted_at' => now(),
        ]);

        $jobRequest = $devis->jobRequest;
        $jobRequest->update(['status' => 'accepted']);

        // Create booking from devis
        $booking = Booking::create([
            'reference'      => Booking::generateReference(),
            'client_id'      => $devis->client_id,
            'technician_id'  => $devis->technician_id,
            'job_request_id' => $jobRequest->id,
            'service_id'     => null,
            'service'        => $jobRequest->title,
            'scheduled_date' => $jobRequest->preferred_date,
            'address'        => $jobRequest->location,
            'notes'          => $devis->scope_of_work,
            'total_amount'   => $devis->total_amount,
            'status'         => 'confirmed',
        ]);

        $devis->update(['booking_id' => $booking->id]);

        return back()->with('success', 'Quote accepted! Booking created.');
    }

    public function reject(Devis $devis)
    {
        abort_unless($devis->client_id === Auth::id() && $devis->status === 'pending', 403);

        $devis->update([
            'status'      => 'rejected',
            'rejected_at' => now(),
        ]);

        return back()->with('success', 'Quote rejected.');
    }

    public function modify(Request $request, Devis $devis)
    {
        abort_unless($devis->client_id === Auth::id() && $devis->status === 'pending', 403);

        $data = $request->validate([
            'client_feedback' => 'required|string|max:500',
        ]);

        $devis->increment('modification_count');
        $devis->update([
            'client_feedback' => $data['client_feedback'],
            'status'          => 'pending',
        ]);

        return back()->with('success', 'Modification request sent to technician.');
    }

    public function edit(Devis $devis)
    {
        //
    }

    public function update(Request $request, Devis $devis)
    {
        //
    }

    public function destroy(Devis $devis)
    {
        //
    }
}

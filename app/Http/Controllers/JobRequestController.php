<?php

namespace App\Http\Controllers;

use App\Models\JobRequest;
use App\Models\Category;
use App\Models\User;
use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->isClient()) {
            $jobRequests = JobRequest::where('client_id', Auth::id())
                ->with('category', 'devis', 'booking')
                ->latest()
                ->paginate(10);
            return view('client.job_requests.index', compact('jobRequests'));
        } elseif (Auth::user()->isTechnician()) {
            // Show all open job requests and ones where technician already submitted a quote
            $jobRequests = JobRequest::where('status', 'open')
                ->orWhere(function ($q) {
                    $q->whereHas('devis', function ($q2) {
                        $q2->where('technician_id', Auth::id());
                    });
                })
                ->with('category', 'client', 'devis')
                ->latest()
                ->paginate(10);
            return view('technician.job_requests.index', compact('jobRequests'));
        }
    }

    public function create()
    {
        abort_unless(Auth::user()->isClient(), 403);
        $categories = Category::homeConstruction()->orderBy('name')->get();
        return view('client.job_requests.create', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->isClient(), 403);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string|max:2000',
            'category_id'    => 'required|exists:categories,id',
            'service_type'   => 'required|string|max:100',
            'location'       => 'required|string|max:255',
            'city'           => 'nullable|string|max:100',
            'budget_min'     => 'required|numeric|min:0',
            'budget_max'     => 'required|numeric|gte:budget_min',
            'preferred_date' => 'required|date|after:now',
            'urgency'        => 'required|in:low,normal,high',
        ]);

        $jobRequest = JobRequest::create([
            'client_id'      => Auth::id(),
            'title'          => $data['title'],
            'description'    => $data['description'],
            'category_id'    => $data['category_id'],
            'service_type'   => $data['service_type'],
            'location'       => $data['location'],
            'city'           => $data['city'],
            'budget_min'     => $data['budget_min'],
            'budget_max'     => $data['budget_max'],
            'preferred_date' => $data['preferred_date'],
            'urgency'        => $data['urgency'],
            'status'         => 'open',
        ]);

        // Notify relevant technicians about the new job request
        try {
            $technicians = User::where('role','technician')
                ->where('is_verified', true)
                ->where('is_suspended', false)
                ->where('is_blocked', false)
                ->whereHas('services', function ($q) use ($jobRequest) {
                    $q->where('category_id', $jobRequest->category_id)->where('is_active', true);
                })->get();

            if ($technicians->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($technicians, new \App\Notifications\JobRequestPosted($jobRequest));
            }
        } catch (\Exception $e) {
            logger()->error('JobRequest notification failed: ' . $e->getMessage());
        }

        return redirect()->route('client.job-requests.show', $jobRequest)
            ->with('success', "Job request #{$jobRequest->id} posted successfully!");
    }

    public function show(JobRequest $jobRequest)
    {
        if (Auth::user()->isClient()) {
            abort_unless($jobRequest->client_id === Auth::id(), 403);
        }
        $jobRequest->load('category', 'devis.technician', 'booking', 'messages');

        return view('job_requests.show', compact('jobRequest'));
    }

    public function edit(JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id() && $jobRequest->status === 'open', 403);
        $categories = Category::homeConstruction()->orderBy('name')->get();

        return view('job_requests.edit', compact('jobRequest', 'categories'));
    }

    public function update(Request $request, JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id() && $jobRequest->status === 'open', 403);

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string|max:2000',
            'category_id'    => 'required|exists:categories,id',
            'service_type'   => 'required|string|max:100',
            'location'       => 'required|string|max:255',
            'city'           => 'nullable|string|max:100',
            'budget_min'     => 'required|numeric|min:0',
            'budget_max'     => 'required|numeric|gte:budget_min',
            'preferred_date' => 'required|date|after:now',
            'urgency'        => 'required|in:low,normal,high',
        ]);

        $jobRequest->update($data);

        return redirect()->route('client.job-requests.show', $jobRequest)
            ->with('success', 'Job request updated successfully!');
    }

    public function cancel(JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id() && $jobRequest->status === 'open', 403);
        $jobRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Job request cancelled.');
    }

    public function destroy(JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id(), 403);
        abort_unless($jobRequest->status === 'open' || $jobRequest->status === 'cancelled', 403);
        
        $jobRequest->delete();
        return back()->with('success', 'Job request deleted.');
    }
}

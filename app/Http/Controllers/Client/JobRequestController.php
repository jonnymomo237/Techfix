<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\JobRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            abort_unless(Auth::user()->isClient(), 403);
            return $next($request);
        });
    }

    public function index()
    {
        $jobRequests = JobRequest::where('client_id', Auth::id())
            ->with('category', 'devis', 'booking')
            ->latest()
            ->paginate(10);

        return view('client.job_requests.index', compact('jobRequests'));
    }

    public function create()
    {
        $categories = Category::homeConstruction()->orderBy('name')->get();
        return view('client.job_requests.create', compact('categories'));
    }

    public function store(Request $request)
    {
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

        return redirect()->route('client.job-requests.show', $jobRequest)
            ->with('success', "Job request #{$jobRequest->id} posted successfully!");
    }

    public function show(JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id(), 403);
        $jobRequest->load('category', 'devis.technician', 'booking', 'messages');

        return view('client.job_requests.show', compact('jobRequest'));
    }

    public function edit(JobRequest $jobRequest)
    {
        abort_unless($jobRequest->client_id === Auth::id() && $jobRequest->status === 'open', 403);
        $categories = Category::homeConstruction()->orderBy('name')->get();

        return view('client.job_requests.edit', compact('jobRequest', 'categories'));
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

    public function browse(Request $request)
    {
        $query = User::where('role', 'technician')
            ->where('is_verified', true)
            ->where('is_suspended', false)
            ->where('is_blocked', false)
            ->with('services.category', 'reviewsReceived');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('skills', 'like', "%{$request->search}%");
            });
        }

        if ($request->city) {
            $query->where('city', $request->city);
        }

        $technicians = $query->paginate(12)->withQueryString();
        $cities = User::where('role', 'technician')->whereNotNull('city')->distinct()->pluck('city');

        return view('client.job_requests.browse', compact('technicians', 'cities'));
    }
}

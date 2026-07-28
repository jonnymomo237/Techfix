<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Booking, Payment, Review, Category, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /* ── Dashboard ────────────────────────────────────────── */
    public function dashboard()
    {
        $stats = [
            'total_clients'      => User::where('role','client')->count(),
            'total_technicians'  => User::where('role','technician')->count(),
            'pending_techs'      => User::where('role','technician')->where('is_verified',false)->count(),
            'total_bookings'     => Booking::count(),
            'completed_bookings' => Booking::where('status','completed')->count(),
            'total_revenue'      => Payment::where('status','paid')->sum('amount'),
            'platform_earnings'  => Payment::where('status','paid')->sum('commission'),
        ];
        $recent_bookings   = Booking::with(['client','technician'])->latest()->take(8)->get();
        $recent_payments   = Payment::with(['booking','client'])->latest()->take(5)->get();
        $monthly_revenue   = Payment::where('status','paid')
                                ->selectRaw("strftime('%m', paid_at) as month, SUM(amount) as total")
                                ->groupBy('month')->orderBy('month')->get();

        return view('admin.dashboard', compact('stats','recent_bookings','recent_payments','monthly_revenue'));
    }

    /* ── Technicians ──────────────────────────────────────── */
    public function technicians(Request $request)
    {
        $query = User::where('role','technician')->with('services');
        if ($request->search) $query->where('name','like',"%{$request->search}%");
        if ($request->status === 'verified')   $query->where('is_verified',true);
        if ($request->status === 'pending')    $query->where('is_verified',false)->where('is_suspended',false);
        if ($request->status === 'suspended')  $query->where('is_suspended',true);
        $technicians = $query->latest()->paginate(15);
        return view('admin.technicians.index', compact('technicians'));
    }

    public function pendingTechnicians()
    {
        $technicians = User::where('role','technician')->where('is_verified',false)
                           ->where('is_suspended',false)->latest()->get();
        return view('admin.technicians.pending', compact('technicians'));
    }

    public function viewTechnician(User $technician)
    {
        $technician->load('services.category','reviewsReceived.client','bookingsAsTechnician');
        return view('admin.technicians.view', compact('technician'));
    }

    public function verifyTechnician(Request $request, User $technician)
    {
        $request->validate(['action' => 'required|in:approve,reject']);
        if ($request->action === 'approve') {
            $technician->update(['is_verified' => true]);
            return back()->with('success', "{$technician->name} has been approved.");
        } else {
            $technician->update(['is_verified' => false, 'is_suspended' => true]);
            return back()->with('warning', "{$technician->name} has been rejected.");
        }
    }

    public function suspendTechnician(User $technician)
    {
        $technician->update(['is_suspended' => !$technician->is_suspended]);
        $msg = $technician->is_suspended ? 'suspended' : 'reactivated';
        return back()->with('success', "Technician {$msg} successfully.");
    }

    /* ── Clients ──────────────────────────────────────────── */
    public function clients(Request $request)
    {
        $query = User::where('role','client');
        if ($request->search) $query->where('name','like',"%{$request->search}%");
        $clients = $query->latest()->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function viewClient(User $client)
    {
        $client->load('bookingsAsClient.technician','reviewsGiven','payments');
        return view('admin.clients.view', compact('client'));
    }

    public function blockUser(User $user)
    {
        $user->update(['is_blocked' => !$user->is_blocked]);
        $msg = $user->is_blocked ? 'blocked' : 'unblocked';
        return back()->with('success', "User {$msg} successfully.");
    }

    /* ── Bookings ─────────────────────────────────────────── */
    public function bookings(Request $request)
    {
        $query = Booking::with(['client','technician']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) $query->where('reference','like',"%{$request->search}%");
        $bookings = $query->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    /* ── Payments ─────────────────────────────────────────── */
    public function payments(Request $request)
    {
        $payments = Payment::with(['booking','client'])->latest()->paginate(15);
        $totalRevenue  = Payment::where('status','paid')->sum('amount');
        $totalCommission = Payment::where('status','paid')->sum('commission');
        return view('admin.payments.index', compact('payments','totalRevenue','totalCommission'));
    }

    /* ── Reviews ──────────────────────────────────────────── */
    public function reviews(Request $request)
    {
        $reviews = Review::with(['client','technician','booking'])->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReview(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', 'Review status updated.');
    }

    /* ── Settings ─────────────────────────────────────────── */
    public function settings()
    {
        return view('admin.settings');
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) return back()->with('error', 'Cannot delete the admin account.');
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}

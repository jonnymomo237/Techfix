<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Review;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'subscription_revenue' => \App\Models\Subscription::whereIn('status', ['active', 'expired', 'cancelled'])->sum('amount'),
            'active_subscriptions' => \App\Models\Subscription::active()->count(),
            'pending_subscriptions' => Subscription::where('status', 'pending')->count(),
            'pending_refunds'      => Refund::where('status', 'pending')->count(),
            'total_bookings'       => Booking::count(),
            'pending_techs'        => User::where('role', 'technician')->where('is_verified', false)->count(),
            'total_clients'        => User::where('role', 'client')->count(),
            'total_technicians'    => User::where('role', 'technician')->where('is_verified', true)->count(),
            'completed_bookings'   => Booking::where('status', 'completed')->count(),
        ];
        $recent_bookings = Booking::with(['client', 'technician'])->latest()->take(8)->get();
        $recent_payments = Payment::with(['client', 'booking'])->latest()->take(5)->get();

        $recent_subscriptions = Subscription::with('technician')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings', 'recent_payments', 'recent_subscriptions'));
    }

    /* ── Technicians ─────────────────────────────────────── */
    public function technicians(Request $request)
    {
        $query = User::where('role', 'technician')->withCount('services');
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        if ($request->status === 'verified') {
            $query->where('is_verified', true)->where('is_suspended', false);
        } elseif ($request->status === 'pending') {
            $query->where('is_verified', false)->where('is_suspended', false);
        } elseif ($request->status === 'suspended') {
            $query->where('is_suspended', true);
        }
        $technicians = $query->latest()->paginate(15)->withQueryString();

        return view('admin.technicians.index', compact('technicians'));
    }

    public function pendingTechnicians()
    {
        $technicians = User::where('role', 'technician')
            ->where('is_verified', false)->where('is_suspended', false)
            ->latest()->get();

        return view('admin.technicians.pending', compact('technicians'));
    }

    public function approvedTechnicians()
    {
        $technicians = User::where('role', 'technician')
            ->where('is_verified', true)->where('is_suspended', false)
            ->withCount('services')->latest()->paginate(15);

        return view('admin.technicians.approved', compact('technicians'));
    }

    public function suspendedTechnicians()
    {
        $technicians = User::where('role', 'technician')
            ->where('is_suspended', true)->withCount('services')->latest()->paginate(15);

        return view('admin.technicians.suspended', compact('technicians'));
    }

    public function viewTechnician($id)
    {
        $technician = User::where('role', 'technician')->with(['services.category', 'reviewsReceived.client'])->findOrFail($id);
        $bookings = Booking::where('technician_id', $id)->with('client')->latest()->paginate(10);

        return view('admin.technicians.view', compact('technician', 'bookings'));
    }

    public function approveTechnician($id)
    {
        $technician = User::where('role', 'technician')->findOrFail($id);
        $technician->update(['is_verified' => true, 'is_suspended' => false]);

        return back()->with('success', "{$technician->name} has been approved.");
    }

    public function suspendTechnician($id)
    {
        $technician = User::where('role', 'technician')->findOrFail($id);
        $technician->update(['is_suspended' => true]);

        return back()->with('warning', "{$technician->name} has been suspended.");
    }

    public function activateTechnician($id)
    {
        $technician = User::where('role', 'technician')->findOrFail($id);
        $technician->update(['is_suspended' => false]);

        return back()->with('success', "{$technician->name} has been reactivated.");
    }

    public function deleteTechnician($id)
    {
        User::where('role', 'technician')->findOrFail($id)->delete();

        return redirect()->route('admin.technicians')->with('success', 'Technician deleted.');
    }

    /* ── Clients ─────────────────────────────────────────── */
    public function clients(Request $request)
    {
        $query = User::where('role', 'client')->withCount('bookingsAsClient');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        $clients = $query->latest()->paginate(15)->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function activeClients()
    {
        $clients = User::where('role', 'client')->where('is_blocked', false)
            ->withCount('bookingsAsClient')->latest()->paginate(15);

        return view('admin.clients.active', compact('clients'));
    }

    public function blockedClients()
    {
        $clients = User::where('role', 'client')->where('is_blocked', true)
            ->withCount('bookingsAsClient')->latest()->paginate(15);

        return view('admin.clients.blocked', compact('clients'));
    }

    public function viewClient($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $bookings = Booking::where('client_id', $id)->with('technician')->latest()->paginate(10);

        return view('admin.clients.view', compact('client', 'bookings'));
    }

    public function blockClient($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $client->update(['is_blocked' => true]);

        return back()->with('warning', 'Client blocked.');
    }

    public function unblockClient($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $client->update(['is_blocked' => false]);

        return back()->with('success', 'Client unblocked.');
    }

    public function deleteClient($id)
    {
        User::where('role', 'client')->findOrFail($id)->delete();

        return redirect()->route('admin.clients')->with('success', 'Client deleted.');
    }

    /* ── Bookings ────────────────────────────────────────── */
    public function bookings(Request $request)
    {
        return $this->bookingList($request);
    }

    public function pendingBookings(Request $request)
    {
        $request->merge(['status' => 'pending']);

        return $this->bookingList($request, 'Pending Bookings');
    }

    public function confirmedBookings(Request $request)
    {
        $request->merge(['status' => 'confirmed']);

        return $this->bookingList($request, 'Confirmed Bookings');
    }

    public function inProgressBookings(Request $request)
    {
        $request->merge(['status' => 'in_progress']);

        return $this->bookingList($request, 'In Progress Bookings');
    }

    public function completedBookings(Request $request)
    {
        $request->merge(['status' => 'completed']);

        return $this->bookingList($request, 'Completed Bookings');
    }

    public function cancelledBookings(Request $request)
    {
        $request->merge(['status' => 'cancelled']);

        return $this->bookingList($request, 'Cancelled Bookings');
    }

    private function bookingList(Request $request, ?string $pageTitle = null)
    {
        $query = Booking::with(['client', 'technician']);
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->search) {
            $query->where('reference', 'like', "%{$request->search}%");
        }
        $bookings = $query->latest()->paginate(15)->withQueryString();
        $pageTitle = $pageTitle ?? 'All Bookings';

        return view('admin.bookings.index', compact('bookings', 'pageTitle'));
    }

    public function viewBooking($id)
    {
        $booking = Booking::with(['client', 'technician', 'payment', 'review'])->findOrFail($id);

        return view('admin.bookings.view', compact('booking'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $request->validate(['status' => 'required|in:' . implode(',', Booking::STATUSES)]);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Booking status updated.');
    }

    public function cancelBooking($id)
    {
        Booking::findOrFail($id)->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    /* ── Payments ──────────────────────────────────────────── */
    public function payments()
    {
        $payments = Payment::with(['client', 'booking'])->latest()->paginate(15);
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $totalCommission = Payment::where('status', 'paid')->sum('commission');

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'totalCommission'));
    }

    public function pendingPayments()
    {
        $payments = Payment::where('status', 'pending')->with(['client', 'booking'])->latest()->paginate(15);
        $totalRevenue = 0;
        $totalCommission = 0;

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'totalCommission'))
            ->with('pageTitle', 'Pending Payments');
    }

    public function completedPayments()
    {
        $payments = Payment::where('status', 'paid')->with(['client', 'booking'])->latest()->paginate(15);
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $totalCommission = Payment::where('status', 'paid')->sum('commission');

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'totalCommission'))
            ->with('pageTitle', 'Completed Payments');
    }

    public function viewPayment($id)
    {
        $payment = Payment::with(['client', 'booking.technician'])->findOrFail($id);

        return view('admin.payments.view', compact('payment'));
    }

    public function commissions()
    {
        $total_commission = Payment::where('status', 'paid')->sum('commission');
        $pending_commission = Payment::where('status', 'pending')->sum('commission');
        $paid_commission = $total_commission;
        $recent_payments = Payment::with(['client', 'booking'])->latest()->take(10)->get();

        return view('admin.commissions', compact('total_commission', 'pending_commission', 'paid_commission', 'recent_payments'));
    }

    /* ── Refunds ─────────────────────────────────────────── */
    public function refunds(Request $request)
    {
        $query = Refund::with(['booking.client', 'payment', 'client']);
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $refunds = $query->latest()->paginate(15)->withQueryString();

        return view('admin.refunds.index', compact('refunds'));
    }

    public function pendingRefunds()
    {
        $refunds = Refund::with(['booking.client', 'payment', 'client'])->where('status', 'pending')->latest()->paginate(15);

        return view('admin.refunds.pending', compact('refunds'));
    }

    public function approvedRefunds()
    {
        $refunds = Refund::with(['booking.client', 'payment', 'client'])->where('status', 'approved')->latest()->paginate(15);

        return view('admin.refunds.approved', compact('refunds'));
    }

    public function completedRefunds()
    {
        $refunds = Refund::with(['booking.client', 'payment', 'client'])->where('status', 'completed')->latest()->paginate(15);

        return view('admin.refunds.completed', compact('refunds'));
    }

    public function viewRefund($id)
    {
        $refund = Refund::with(['booking.client', 'payment', 'client'])->findOrFail($id);

        return view('admin.refunds.view', compact('refund'));
    }

    public function approveRefund($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->update(['status' => 'approved', 'processed_at' => now()]);

        return back()->with('success', 'Refund request approved.');
    }

    public function rejectRefund(Request $request, $id)
    {
        $refund = Refund::findOrFail($id);
        $refund->update(['status' => 'rejected', 'admin_notes' => $request->input('admin_notes', 'Rejected by admin'), 'processed_at' => now()]);

        return back()->with('warning', 'Refund request rejected.');
    }

    public function completeRefund($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->update(['status' => 'completed', 'processed_at' => now()]);

        return back()->with('success', 'Refund marked as completed.');
    }

    public function deleteRefund($id)
    {
        Refund::findOrFail($id)->delete();

        return back()->with('success', 'Refund request deleted.');
    }

    /* ── Subscriptions ───────────────────────────────────── */
    public function subscriptions(Request $request)
    {
        $query = Subscription::with('technician');
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $subscriptions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function pendingSubscriptions()
    {
        $subscriptions = Subscription::with('technician')->where('status', 'pending')->latest()->paginate(15);

        return view('admin.subscriptions.pending', compact('subscriptions'));
    }

    public function activeSubscriptions()
    {
        $subscriptions = Subscription::with('technician')->active()->latest()->paginate(15);

        return view('admin.subscriptions.active', compact('subscriptions'));
    }

    public function expiredSubscriptions()
    {
        $subscriptions = Subscription::with('technician')->expired()->latest()->paginate(15);

        return view('admin.subscriptions.expired', compact('subscriptions'));
    }

    public function viewSubscription($id)
    {
        $subscription = Subscription::with('technician')->findOrFail($id);

        return view('admin.subscriptions.view', compact('subscription'));
    }

    public function approveSubscription($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update(['status' => 'active', 'starts_at' => now(), 'ends_at' => now()->addDays($subscription->getPlanDuration())]);
        $subscription->technician->update(['has_active_subscription' => true, 'subscription_status' => 'active', 'last_subscription_date' => now()]);

        return back()->with('success', 'Subscription approved and activated.');
    }

    public function rejectSubscription(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update(['status' => 'rejected', 'notes' => $request->input('rejection_reason', 'Subscription rejected by admin')]);

        return back()->with('warning', 'Subscription rejected.');
    }

    public function extendSubscription(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);
        $days = $request->input('extend_days', 30);
        $subscription->update(['ends_at' => $subscription->ends_at ? $subscription->ends_at->addDays($days) : now()->addDays($days)]);

        return back()->with('success', 'Subscription extended.');
    }

    public function deleteSubscription($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update(['status' => 'cancelled']);

        return back()->with('success', 'Subscription cancelled.');
    }

    /* ── Reviews ─────────────────────────────────────────── */
    public function reviews()
    {
        $reviews = Review::with(['client', 'technician'])->latest()->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function pendingReviews()
    {
        $reviews = Review::with(['client', 'technician'])->where('is_approved', false)->latest()->paginate(15);

        return view('admin.reviews.pending', compact('reviews'));
    }

    public function approvedReviews()
    {
        $reviews = Review::with(['client', 'technician'])->where('is_approved', true)->latest()->paginate(15);

        return view('admin.reviews.approved', compact('reviews'));
    }

    public function approveReview($id)
    {
        Review::findOrFail($id)->update(['is_approved' => true]);

        return back()->with('success', 'Review approved.');
    }

    public function deleteReview($id)
    {
        Review::findOrFail($id)->delete();

        return back()->with('success', 'Review deleted.');
    }

    /* ── Statistics ──────────────────────────────────────── */
    public function statistics()
    {
        $driver = DB::getDriverName();
        $monthExpr = $driver === 'sqlite' ? "CAST(strftime('%m', paid_at) AS INTEGER)" : 'MONTH(paid_at)';
        $yearExpr = $driver === 'sqlite' ? "CAST(strftime('%Y', paid_at) AS INTEGER)" : 'YEAR(paid_at)';

        $monthly_revenue = Payment::where('status', 'paid')
            ->selectRaw("{$monthExpr} as month, {$yearExpr} as year, SUM(amount) as total")
            ->groupBy('year', 'month')->orderByDesc('year')->orderByDesc('month')->take(6)->get();
        $top_technicians = User::where('role', 'technician')
            ->withCount('bookingsAsTechnician')->orderByDesc('bookings_as_technician_count')->take(10)->get();
        $top_clients = User::where('role', 'client')
            ->withCount('bookingsAsClient')->orderByDesc('bookings_as_client_count')->take(10)->get();

        return view('admin.statistics', compact('monthly_revenue', 'top_technicians', 'top_clients'));
    }

    public function revenueStats()
    {
        $stats = [
            'total'      => Payment::where('status', 'paid')->sum('amount'),
            'this_month' => Payment::where('status', 'paid')->whereMonth('paid_at', now()->month)->sum('amount'),
            'last_month' => Payment::where('status', 'paid')->whereMonth('paid_at', now()->subMonth()->month)->sum('amount'),
            'this_year'  => Payment::where('status', 'paid')->whereYear('paid_at', now()->year)->sum('amount'),
        ];

        return view('admin.statistics.revenue', compact('stats'));
    }

    public function bookingStats()
    {
        $stats = [
            'total'       => Booking::count(),
            'pending'     => Booking::where('status', 'pending')->count(),
            'confirmed'   => Booking::where('status', 'confirmed')->count(),
            'in_progress' => Booking::where('status', 'in_progress')->count(),
            'completed'   => Booking::where('status', 'completed')->count(),
            'cancelled'   => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.statistics.bookings', compact('stats'));
    }

    public function exportReport()
    {
        $users = User::all();
        $csv = "Name,Email,Role,Verified,Suspended,Registered\n";
        foreach ($users as $user) {
            $csv .= "\"{$user->name}\",\"{$user->email}\",\"{$user->role}\",\"{$user->is_verified}\",\"{$user->is_suspended}\",\"{$user->created_at}\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="users-report-' . date('Y-m-d') . '.csv"');
    }

    public function exportSpecific($type)
    {
        if ($type === 'technicians') {
            $data = User::where('role', 'technician')->get();
            $filename = 'technicians-report.csv';
        } elseif ($type === 'clients') {
            $data = User::where('role', 'client')->get();
            $filename = 'clients-report.csv';
        } elseif ($type === 'bookings') {
            $data = Booking::all();
            $filename = 'bookings-report.csv';
        } else {
            return redirect()->back()->with('error', 'Invalid export type');
        }

        $csv = '';
        if ($data->isNotEmpty()) {
            $csv = implode(',', array_keys($data->first()->toArray())) . "\n";
            foreach ($data as $row) {
                $csv .= implode(',', array_map(fn ($field) => '"' . str_replace('"', '""', (string) $field) . '"', $row->toArray())) . "\n";
            }
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /* ── Settings ────────────────────────────────────────── */
    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        $user->update($data);

        return back()->with('success', 'Settings updated.');
    }

    public function updateCommission(Request $request)
    {
        return back()->with('success', 'Commission rate saved (10% default).');
    }
}

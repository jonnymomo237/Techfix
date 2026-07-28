<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TechnicianController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $stats = [
            'total_bookings' => Booking::where('technician_id', $user->id)->count(),
            'pending'        => Booking::where('technician_id', $user->id)->where('status', 'pending')->count(),
            'completed'      => Booking::where('technician_id', $user->id)->where('status', 'completed')->count(),
            'total_earned'   => Payment::whereHas('booking', fn ($q) => $q->where('technician_id', $user->id))
                ->where('status', 'paid')->sum('technician_payout'),
            'avg_rating'     => round(Review::where('technician_id', $user->id)->avg('rating') ?? 0, 1),
            'total_reviews'  => Review::where('technician_id', $user->id)->count(),
        ];
        $pending_bookings = Booking::where('technician_id', $user->id)
            ->where('status', 'pending')
            ->with('client', 'serviceModel')->latest()->take(5)->get();
        $recent_bookings = Booking::where('technician_id', $user->id)
            ->with('client', 'serviceModel')->latest()->take(5)->get();

        return view('technician.dashboard', compact('stats', 'pending_bookings', 'recent_bookings'));
    }

    public function editProfile()
    {
        return view('technician.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'phone'      => 'required|string|max:20',
            'city'       => 'required|string|max:100',
            'bio'        => 'nullable|string|max:1000',
            'skills'     => 'nullable|string|max:500',
            'experience' => 'nullable|integer|min:0|max:50',
            'avatar'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $data['name'] = $data['first_name'] . ' ' . $data['last_name'];
        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function services()
    {
        $services = Service::where('technician_id', Auth::id())->with('category')->get();
        $categories = Category::all();

        return view('technician.services', compact('services', 'categories'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price'       => 'required|numeric|min:0',
            'duration'    => 'required|integer|min:15',
        ]);
        $data['technician_id'] = Auth::id();
        Service::create($data);

        return back()->with('success', 'Service added successfully.');
    }

    public function updateService(Request $request, Service $service)
    {
        abort_unless($service->technician_id === Auth::id(), 403);
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price'       => 'required|numeric|min:0',
            'duration'    => 'required|integer|min:15',
            'is_active'   => 'boolean',
        ]);
        $service->update($data);

        return back()->with('success', 'Service updated.');
    }

    public function deleteService(Service $service)
    {
        abort_unless($service->technician_id === Auth::id(), 403);
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }

    public function bookings(Request $request)
    {
        $query = Booking::where('technician_id', Auth::id())->with('client', 'serviceModel');
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $bookings = $query->latest()->paginate(10);

        return view('technician.bookings', compact('bookings'));
    }

    public function openJobs()
    {
        $bookings = Booking::where('technician_id', Auth::id())
            ->where('status', 'pending')
            ->with('client', 'serviceModel')
            ->latest()
            ->paginate(10);

        return view('technician.open_jobs', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        abort_unless($booking->technician_id === Auth::id(), 403);
        $request->validate([
            'status'           => 'required|in:confirmed,rejected,in_progress,completed',
            'rejection_reason' => 'nullable|string|max:255',
        ]);
        $booking->update([
            'status'           => $request->status,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "Booking status updated to {$request->status}.");
    }

    public function earnings()
    {
        $user = Auth::user();
        $driver = DB::getDriverName();
        $monthExpr = $driver === 'sqlite' ? "CAST(strftime('%m', paid_at) AS INTEGER)" : 'MONTH(paid_at)';
        $yearExpr = $driver === 'sqlite' ? "CAST(strftime('%Y', paid_at) AS INTEGER)" : 'YEAR(paid_at)';

        $payments = Payment::whereHas('booking', fn ($q) => $q->where('technician_id', $user->id))
            ->where('status', 'paid')->with('booking.client')->latest()->paginate(10);
        $monthly = Payment::whereHas('booking', fn ($q) => $q->where('technician_id', $user->id))
            ->where('status', 'paid')
            ->selectRaw("{$monthExpr} as month, {$yearExpr} as year, SUM(technician_payout) as total")
            ->groupBy('year', 'month')->orderByDesc('year')->orderByDesc('month')->get();
        $total = Payment::whereHas('booking', fn ($q) => $q->where('technician_id', $user->id))
            ->where('status', 'paid')->sum('technician_payout');

        return view('technician.earnings', compact('payments', 'monthly', 'total'));
    }
}

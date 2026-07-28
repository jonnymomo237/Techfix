<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BookingRequested;

class ClientController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $bookings = Booking::where('client_id', $user->id)
            ->with('technician', 'serviceModel')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_bookings' => Booking::where('client_id', $user->id)->count(),
            'completed'      => Booking::where('client_id', $user->id)->where('status', 'completed')->count(),
            'pending'        => Booking::where('client_id', $user->id)->where('status', 'pending')->count(),
            'total_spent'    => Payment::where('client_id', $user->id)->where('status', 'paid')->sum('amount'),
        ];

        return view('client.dashboard', compact('bookings', 'stats'));
    }

    public function technicians(Request $request)
    {
        $categories = Category::homeConstruction()->orderBy('name')->get();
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

        if ($request->category) {
            $query->whereHas('services.category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->min_rating) {
            $query->withAvg('reviewsReceived', 'rating')
                ->having('reviews_received_avg_rating', '>=', $request->min_rating);
        }

        $technicians = $query->paginate(12)->withQueryString();
        $cities = User::where('role', 'technician')->whereNotNull('city')->distinct()->pluck('city');

        return view('client.technicians', compact('technicians', 'categories', 'cities'));
    }

    public function viewTechnician(User $technician)
    {
        abort_unless($technician->isTechnician() && $technician->is_verified, 404);
        $technician->load('services.category', 'reviewsReceived.client');

        return view('client.technician_profile', compact('technician'));
    }

    public function bookingForm(User $technician, Service $service)
    {
        abort_unless($technician->isTechnician() && $technician->is_verified, 404);
        abort_unless($service->technician_id === $technician->id, 404);

        return view('client.booking_form', compact('technician', 'service'));
    }

    public function storeBooking(Request $request)
    {
        $data = $request->validate([
            'technician_id'  => 'required|exists:users,id',
            'service_id'     => 'required|exists:services,id',
            'scheduled_date' => 'required|date|after:now',
            'address'        => 'required|string|max:255',
            'notes'          => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($data['service_id']);

        $booking = Booking::create([
            'reference'      => Booking::generateReference(),
            'client_id'      => Auth::id(),
            'technician_id'  => $data['technician_id'],
            'service_id'     => $data['service_id'],
            'service'        => $service->title,
            'scheduled_date' => $data['scheduled_date'],
            'address'        => $data['address'],
            'notes'          => $data['notes'] ?? null,
            'total_amount'   => $service->price,
            'status'         => 'pending',
        ]);

        // Notify the chosen technician about the new booking
        try {
            $technician = $booking->technician;
            if ($technician) {
                $technician->notify(new BookingRequested($booking));
            }

            // If client asked to notify all available technicians (open job), notify others with the same service title
            if ($request->has('notify_all') && $request->boolean('notify_all')) {
                $service = $booking->serviceModel;
                if ($service) {
                    $others = \App\Models\User::where('role','technician')
                        ->where('is_verified', true)
                        ->where('is_suspended', false)
                        ->where('is_blocked', false)
                        ->whereHas('services', function ($q) use ($service) {
                            $q->where('title', $service->title)->where('is_active', true);
                        })->get();

                    Notification::send($others, new BookingRequested($booking));
                }
            }
        } catch (\Exception $e) {
            // swallow notification errors but log them
            logger()->error('Booking notification failed: ' . $e->getMessage());
        }

        return redirect()->route('client.bookings')
            ->with('success', "Booking #{$booking->reference} submitted successfully!");
    }

    public function bookings(Request $request)
    {
        $query = Booking::where('client_id', Auth::id())->with('technician', 'serviceModel', 'payment');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('client.bookings', compact('bookings'));
    }

    public function cancelBooking(Booking $booking)
    {
        abort_unless($booking->client_id === Auth::id() && $booking->canBeCancelled(), 403);
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled successfully.');
    }

    public function reviewForm(Booking $booking)
    {
        abort_unless($booking->client_id === Auth::id() && $booking->canBeReviewed(), 403);
        $booking->load('technician');

        return view('client.review_form', compact('booking'));
    }

    public function storeReview(Request $request, Booking $booking)
    {
        abort_unless($booking->client_id === Auth::id() && $booking->canBeReviewed(), 403);

        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'booking_id'    => $booking->id,
            'client_id'     => Auth::id(),
            'technician_id' => $booking->technician_id,
            'rating'        => $data['rating'],
            'comment'       => $data['comment'],
        ]);

        return redirect()->route('client.bookings')->with('success', 'Thank you for your review!');
    }

    public function paymentPage(Booking $booking)
    {
        abort_unless($booking->client_id === Auth::id(), 403);
        $breakdown = Payment::calculateCommission($booking->total_amount);

        return view('client.payment', compact('booking', 'breakdown'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        abort_unless($booking->client_id === Auth::id(), 403);

        $request->validate(['payment_method' => 'required|in:card,mobile_money,cash']);

        $breakdown = Payment::calculateCommission($booking->total_amount);

        // If mobile money selected, accept simulated amount and PIN (do not store PIN)
        if ($request->payment_method === 'mobile_money') {
            $request->validate([
                'sim_amount' => 'required|numeric|min:0',
                'sim_pin'    => 'required|string|min:3|max:6'
            ]);
            // mask pin when logging
            logger()->info('Simulated mobile-money payment for booking ' . $booking->id . ' amount: ' . $request->sim_amount . ' pin_mask: ' . str_repeat('*', max(0, min(6, strlen($request->sim_pin)))));
            // For simulation, we treat it like a successful Stripe-free transaction
            $amount = $request->sim_amount;
        } else {
            $amount = $breakdown['amount'];
        }

        Payment::create([
            'booking_id'        => $booking->id,
            'client_id'         => Auth::id(),
            'amount'            => $amount,
            'commission'        => $breakdown['commission'],
            'technician_payout' => $breakdown['technician_payout'],
            'status'            => 'paid',
            'payment_method'    => $request->payment_method,
            'transaction_id'    => 'SIM-' . strtoupper(uniqid()),
            'paid_at'           => now(),
        ]);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('client.bookings')
            ->with('success', 'Payment successful (simulated). Your booking is confirmed.');
    }
}

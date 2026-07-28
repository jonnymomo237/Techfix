<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Booking;

class HomeController extends Controller
{
    public function index()
    {
        $categories     = Category::withCount('services')->get();
        $technicians    = User::where('role', 'technician')
                              ->where('is_verified', true)
                              ->where('is_suspended', false)
                              ->withCount('bookingsAsTechnician')
                              ->latest()
                              ->take(6)
                              ->get();
        $totalTechs     = User::where('role', 'technician')->where('is_verified', true)->count();
        $totalBookings  = Booking::where('status', 'completed')->count();

        return view('welcome', compact('categories', 'technicians', 'totalTechs', 'totalBookings'));
    }
}

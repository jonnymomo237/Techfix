<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PortfolioController extends Controller
{
    public function show(User $technician)
    {
        $items = $technician->portfolios()->where('is_visible', true)->latest()->paginate(12);
        return view('client.technician_portfolio', compact('technician','items'));
    }
}

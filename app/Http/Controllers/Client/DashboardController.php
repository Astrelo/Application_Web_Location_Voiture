<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $rentals       = $user->rentals()->with('car')->latest()->get();
        $recentRentals = $rentals->take(5);
        $totalRentals  = $rentals->count();
        $totalSpent    = $rentals->whereIn('status', ['confirmed','completed'])->sum('total_price');
        $pendingRentals= $rentals->where('status', 'pending')->count();
        $activeRentals = $rentals->whereIn('status', ['active','confirmed']);
        $currentRental = $activeRentals->first();
        $nextRental    = $rentals->where('status', 'pending')->first();
        $availableCars = Car::available()->orderByDesc('price_per_day')->take(5)->get();

        return view('client.dashboard', compact(
            'recentRentals', 'totalRentals', 'totalSpent',
            'pendingRentals', 'activeRentals', 'currentRental',
            'nextRental', 'availableCars'
        ));
    }
}
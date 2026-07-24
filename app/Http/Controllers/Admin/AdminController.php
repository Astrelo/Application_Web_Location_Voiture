<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars'      => Car::count(),
            'available_cars'  => Car::where('available', true)->count(),
            'total_rentals'   => Rental::count(),
            'pending_rentals' => Rental::where('status', 'pending')->count(),
            'total_users'     => User::where('role', 'client')->count(),
            'total_revenue'   => Rental::whereIn('status', ['confirmed','completed'])->sum('total_price'),
        ];

        $recentRentals = Rental::with(['user', 'car'])
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRentals'));
    }
}
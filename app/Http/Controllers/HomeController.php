<?php

namespace App\Http\Controllers;

use App\Models\Car;  // ← cette ligne manquait
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars = Car::available()
            ->featured()
            ->orderBy('price_per_day', 'desc')
            ->take(3)
            ->get();

        $showcaseCars = Car::available()
            ->showcase()
            ->take(5)
            ->get();

        $trendCars = Car::available()
            ->orderBy('price_per_day', 'desc')
            ->get();

        return view('welcome', compact('featuredCars', 'showcaseCars', 'trendCars'));
    }
}
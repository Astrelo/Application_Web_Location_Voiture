<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::where('available', true);

        if ($request->filled('brand'))        $query->where('brand', 'like', '%'.$request->brand.'%');
        if ($request->filled('transmission')) $query->where('transmission', $request->transmission);
        if ($request->filled('fuel'))         $query->where('fuel', $request->fuel);
        if ($request->filled('min_price'))    $query->where('price_per_day', '>=', $request->min_price);
        if ($request->filled('max_price'))    $query->where('price_per_day', '<=', $request->max_price);
        if ($request->filled('category'))     $query->where('category', $request->category);

        $cars = $query->orderBy('price_per_day', 'desc')->paginate(12);

        return view('client.cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        return view('client.cars.show', compact('car'));
    }
}
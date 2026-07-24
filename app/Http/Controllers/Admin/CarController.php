<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand'        => 'required|string|max:100',
            'model'        => 'required|string|max:100',
            'year'         => 'required|integer|min:2000|max:2030',
            'transmission' => 'required|in:manual,automatic',
            'fuel'         => 'required|in:petrol,diesel,electric,hybrid',
            'seats'        => 'required|integer|min:1|max:9',
            'price_per_day'=> 'required|numeric|min:1',
            'deposit'      => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
            'image'        => 'nullable|url',
            'horsepower'   => 'nullable|integer',
            'category'     => 'required|in:sport,luxury,suv,sedan',
            'acceleration' => 'nullable|numeric',
            'drive_type'   => 'nullable|in:RWD,AWD,FWD',
            'available'    => 'boolean',
            'featured'     => 'boolean',
        ]);

        $data['available'] = $request->boolean('available');
        $data['featured']  = $request->boolean('featured');

        Car::create($data);

        return redirect()->route('admin.cars.index')
                         ->with('success', 'Car added successfully.');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'brand'        => 'required|string|max:100',
            'model'        => 'required|string|max:100',
            'year'         => 'required|integer|min:2000|max:2030',
            'transmission' => 'required|in:manual,automatic',
            'fuel'         => 'required|in:petrol,diesel,electric,hybrid',
            'seats'        => 'required|integer|min:1|max:9',
            'price_per_day'=> 'required|numeric|min:1',
            'deposit'      => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
            'image'        => 'nullable|url',
            'horsepower'   => 'nullable|integer',
            'category'     => 'required|in:sport,luxury,suv,sedan',
            'acceleration' => 'nullable|numeric',
            'drive_type'   => 'nullable|in:RWD,AWD,FWD',
            'available'    => 'boolean',
            'featured'     => 'boolean',
        ]);

        $data['available'] = $request->boolean('available');
        $data['featured']  = $request->boolean('featured');

        $car->update($data);

        return redirect()->route('admin.cars.index')
                         ->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return back()->with('success', 'Car deleted.');
    }
}
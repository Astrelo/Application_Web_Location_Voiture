<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Car $car)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Vérifier que l'utilisateur a loué cette voiture
        $rental = auth()->user()->rentals()
            ->where('car_id', $car->id)
            ->where('status', 'completed')
            ->first();

        if (!$rental) {
            return back()->with('error', 'You can only review cars you have rented.');
        }

        // Un seul avis par location
        $exists = Review::where('user_id', auth()->id())
            ->where('rental_id', $rental->id)->exists();

        if ($exists) {
            return back()->with('error', 'You have already reviewed this rental.');
        }

        Review::create([
            'user_id'   => auth()->id(),
            'car_id'    => $car->id,
            'rental_id' => $rental->id,
            'rating'    => $request->rating,
            'comment'   => $request->comment,
            'approved'  => false,
        ]);

        return back()->with('success', 'Review submitted! It will be visible after approval.');
    }
}
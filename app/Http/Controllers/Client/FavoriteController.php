<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function toggle(Car $car)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->where('car_id', $car->id)->first();

        if ($favorite) {
            $favorite->delete();
            $favorited = false;
        } else {
            Favorite::create(['user_id' => auth()->id(), 'car_id' => $car->id]);
            $favorited = true;
        }

        if (request()->wantsJson()) {
            return response()->json(['favorited' => $favorited]);
        }

        return back()->with('success', $favorited ? 'Added to favorites!' : 'Removed from favorites.');
    }

    public function index()
    {
        $favorites = auth()->user()->favorites()->with('car')->latest()->get();
        return view('client.favorites.index', compact('favorites'));
    }
}
<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Car;        // ← ajouter
use App\Models\Rental;     // ← ajouter si pas déjà là
use Illuminate\Http\Request;

class RentalController extends Controller
{


    public function create(Car $car)
    {
        return view('client.rentals.create', compact('car'));
    }

    public function store(Request $request, Car $car)
    {
        $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date'   => ['required', 'date', 'after:start_date'],
        ]);

        $days = \Carbon\Carbon::parse($request->start_date)
                    ->diffInDays($request->end_date);

       $rental = Rental::create([
    'user_id'         => auth()->id(),
    'car_id'          => $car->id,
    'start_date'      => $request->start_date,
    'end_date'        => $request->end_date,
    'total_price'     => $days * $car->price_per_day,
    'status'          => 'pending',
    'pickup_location' => $request->pickup_location,
    'return_location' => $request->return_location,
]);

        // Dans store() après Rental::create()
// Envoyer email de confirmation (après paiement Stripe, pas ici)
// Rediriger vers le checkout Stripe
return redirect()->route('client.payment.checkout', $rental)
                 ->with('info', 'Please complete payment to confirm your reservation.');
    }

    public function index()
    {
        $rentals = auth()->user()->rentals()->with('car')->latest()->get();
        return view('client.rentals.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);
        return view('client.rentals.show', compact('rental'));
    }

    public function cancel(Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);
        $rental->update(['status' => 'cancelled']);
        return back()->with('success', 'Rental cancelled.');
    }

   public function downloadInvoice(Rental $rental)
{
    abort_if($rental->user_id !== auth()->id(), 403);
    $rental->load(['car', 'user']);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.rental-receipt', compact('rental'));
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download('receipt-renc-' . str_pad($rental->id, 5, '0', STR_PAD_LEFT) . '.pdf');
}

    
}
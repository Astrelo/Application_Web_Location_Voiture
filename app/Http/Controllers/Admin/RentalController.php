<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use App\Mail\StatusChanged;
use Illuminate\Support\Facades\Mail;
use App\Models\ActivityLog;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['user', 'car'])
            ->latest()
            ->paginate(15);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        $rental->load(['user', 'car']);

        return view('admin.rentals.show', compact('rental'));
    }

    public function updateStatus(Rental $rental, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,active,completed,cancelled'
        ]);

        $oldStatus = $rental->status;

        $rental->update([
            'status' => $request->status
        ]);

        // 🔔 Email au client
        Mail::to($rental->user->email)
            ->send(new StatusChanged($rental->load(['car', 'user']), $oldStatus));

        // 🧾 Log activité
        ActivityLog::log(
            'rental_status_changed',
            $rental,
            ['status' => $oldStatus],
            ['status' => $request->status]
        );

        return back()->with('success', 'Status updated and client notified.');
    }
}
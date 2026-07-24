<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\LoyaltyPoint;
use App\Mail\ReservationConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Refund;

class PaymentController extends Controller
{
    public function checkout(Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);
        abort_if($rental->payment_status === 'paid', 400, 'Already paid');

        Stripe::setApiKey(config('services.stripe.secret'));

        $total = ($rental->total_price + $rental->deposit_amount) * 100; // en centimes

        $intent = PaymentIntent::create([
            'amount'   => (int) $total,
            'currency' => 'usd',
            'metadata' => [
                'rental_id' => $rental->id,
                'user_id'   => auth()->id(),
            ],
        ]);

        return view('client.payment.checkout', [
            'rental'        => $rental,
            'clientSecret'  => $intent->client_secret,
            'stripeKey'     => config('services.stripe.key'),
        ]);
    }

    public function processPayment(Request $request, Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);

        $request->validate(['payment_intent_id' => 'required|string']);

        Stripe::setApiKey(config('services.stripe.secret'));
        $intent = PaymentIntent::retrieve($request->payment_intent_id);

        if ($intent->status === 'succeeded') {
            $rental->update([
                'stripe_payment_intent_id' => $intent->id,
                'payment_status'           => 'paid',
                'deposit_status'           => 'held',
                'status'                   => 'confirmed',
            ]);

            // Points de fidélité : 1 point par dollar dépensé
            $points = (int) $rental->total_price;
            LoyaltyPoint::create([
                'user_id'   => auth()->id(),
                'points'    => $points,
                'reason'    => "Rental #{$rental->id} payment",
                'rental_id' => $rental->id,
            ]);
            $user = auth()->user();
            $user->increment('total_points', $points);
            $user->updateLoyaltyLevel();

            // Email de confirmation
            Mail::to(auth()->user()->email)
                ->send(new ReservationConfirmed($rental->load(['car','user'])));

            return redirect()->route('client.payment.success', $rental)
                             ->with('success', 'Payment successful! Your rental is confirmed.');
        }

        return back()->with('error', 'Payment failed. Please try again.');
    }

    public function success(Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);
        return view('client.payment.success', compact('rental'));
    }

    public function refund(Rental $rental)
    {
        abort_if($rental->user_id !== auth()->id(), 403);
        abort_if($rental->payment_status !== 'paid', 400);

        Stripe::setApiKey(config('services.stripe.secret'));

        $refund = Refund::create([
            'payment_intent' => $rental->stripe_payment_intent_id,
        ]);

        $rental->update([
            'stripe_refund_id' => $refund->id,
            'payment_status'   => 'refunded',
            'deposit_status'   => 'released',
            'status'           => 'cancelled',
        ]);

        return back()->with('success', 'Refund processed successfully.');
    }

    public function webhook(Request $request)
    {
        // Gérer les webhooks Stripe si nécessaire
        return response()->json(['status' => 'ok']);
    }
}
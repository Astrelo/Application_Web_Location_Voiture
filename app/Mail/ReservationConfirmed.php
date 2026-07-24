<?php
namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Rental $rental) {}

    public function build()
    {
        return $this->subject('✅ Reservation Confirmed — Renc #' . $this->rental->id)
                    ->view('emails.reservation-confirmed');
    }
}
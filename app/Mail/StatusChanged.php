<?php
namespace App\Mail;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Rental $rental, public string $oldStatus) {}

    public function build()
    {
        return $this->subject('Your Rental Status Changed — Renc')
                    ->view('emails.status-changed');
    }
}
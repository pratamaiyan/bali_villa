<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Pemberitahuan ke tamu bahwa pesanannya sudah disetujui admin dan diproses.
 */
class BookingConfirmed extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), 'Bali Villa'),
            subject: "Pesanan Anda sudah diproses ({$this->booking->code})",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-confirmed');
    }
}

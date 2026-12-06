<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReceipt extends Mailable
{
    use Queueable, SerializesModels;
    public function __construct(public string $customerName, public int $reference) {}
    public function envelope(): Envelope { return new Envelope(subject:'استلمنا طلبك | Kiwi4art'); }
    public function content(): Content { return new Content(view:'mail.contact-receipt'); }
}

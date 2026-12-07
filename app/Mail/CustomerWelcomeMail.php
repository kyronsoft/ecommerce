<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerWelcomeMail extends Mailable implements ShouldQueue
{
    /** Reintentos del worker si el proveedor de correo falla. */
    public int $tries = 5;

    /** @var array<int, int> segundos entre reintentos */
    public array $backoff = [60, 300, 900, 3600];

    use Queueable;
    use SerializesModels;

    public function __construct(public User $user)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu registro en La Tienda de Mi Abue fue confirmado',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customers.welcome',
            with: [
                'user' => $this->user,
            ],
        );
    }
}

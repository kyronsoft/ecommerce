<?php

namespace App\Mail;

use App\Models\Store;
use App\Models\User;
use App\Support\PasswordSetupLink;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StoreOwnerInvitationMail extends Mailable implements ShouldQueue
{
    /** Reintentos del worker si el proveedor de correo falla. */
    public int $tries = 5;

    /** @var array<int, int> segundos entre reintentos */
    public array $backoff = [60, 300, 900, 3600];

    use Queueable;
    use SerializesModels;

    public function __construct(
        public Store $store,
        public User $user,
        public string $setupPasswordUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tu acceso al backoffice de '.$this->store->name);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.stores.owner-invitation',
            with: [
                'store' => $this->store,
                'user' => $this->user,
                'setupPasswordUrl' => $this->setupPasswordUrl,
                'setupPasswordHours' => PasswordSetupLink::EXPIRATION_HOURS,
            ],
        );
    }
}

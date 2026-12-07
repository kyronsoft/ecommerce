<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Avisa al cliente que cambió el estado de su pedido o el despacho de alguno de sus productos.
 */
class OrderStatusUpdatedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /** @var array<int> */
    public array $changedItemIds;

    public function __construct(public Order $order, Collection $changedItems)
    {
        $this->changedItemIds = $changedItems->pluck('id')->map(fn ($id) => (int) $id)->all();
        $this->order->loadMissing('customer', 'items');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu pedido '.$this->order->number.': '.mb_strtolower($this->order->status_label),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.status-updated',
            with: [
                'order' => $this->order,
                'customer' => $this->order->customer,
                'changedItemIds' => $this->changedItemIds,
                'ordersUrl' => route('store.account.orders.show', $this->order->number),
            ],
        );
    }
}

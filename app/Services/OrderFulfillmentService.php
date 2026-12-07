<?php

namespace App\Services;

use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Despacho por ítem: cada tienda actualiza el estado de sus productos dentro del pedido y el
 * estado general del pedido se calcula a partir de todos sus ítems.
 */
class OrderFulfillmentService
{
    /** Estados de pedido en los que se puede gestionar el despacho. */
    public const FULFILLABLE_ORDER_STATUSES = ['paid', 'processing', 'shipped'];

    public function __construct(private readonly SaleCommissionService $saleCommissions)
    {
    }

    /**
     * @param  array<int|string, string>  $statuses  order_item_id => fulfillment_status
     * @return Collection<int, OrderItem> ítems que cambiaron
     */
    public function updateItems(Order $order, array $statuses, ?Store $scopeStore, ?string $trackingNote = null): Collection
    {
        if (! in_array($order->status, self::FULFILLABLE_ORDER_STATUSES, true)) {
            throw ValidationException::withMessages([
                'fulfillment' => 'Solo se puede gestionar el despacho de pedidos pagados que no estén cancelados ni entregados.',
            ]);
        }

        $changed = DB::transaction(function () use ($order, $statuses, $scopeStore, $trackingNote) {
            $items = $order->items()
                ->with('product')
                ->whereIn('id', array_keys($statuses))
                ->lockForUpdate()
                ->get();

            $changed = collect();

            foreach ($items as $item) {
                if ($scopeStore && (int) $item->product?->store_id !== (int) $scopeStore->id) {
                    continue;
                }

                $newStatus = (string) $statuses[$item->id];

                if (! array_key_exists($newStatus, OrderItem::FULFILLMENT_STATUSES) || $newStatus === $item->fulfillment_status) {
                    continue;
                }

                $item->forceFill([
                    'fulfillment_status' => $newStatus,
                    'tracking_note' => filled($trackingNote) ? $trackingNote : $item->tracking_note,
                    'fulfillment_updated_at' => now(),
                ])->save();

                $changed->push($item);
            }

            if ($changed->isNotEmpty()) {
                $order->forceFill(['status' => $this->deriveOrderStatus($order->items()->get())])->save();
            }

            return $changed;
        });

        if ($changed->isNotEmpty()) {
            $this->saleCommissions->syncForOrder($order->fresh());
            $this->notifyCustomer($order->fresh(['customer', 'items']), $changed);
        }

        return $changed;
    }

    /**
     * Estado general a partir de los ítems: todos entregados = entregado; todos enviados = enviado;
     * alguno en camino = en preparación; ninguno = pagado.
     */
    public function deriveOrderStatus(Collection $items): string
    {
        $statuses = $items->pluck('fulfillment_status');

        if ($statuses->isNotEmpty() && $statuses->every(fn ($status) => $status === 'delivered')) {
            return 'completed';
        }

        if ($statuses->isNotEmpty() && $statuses->every(fn ($status) => in_array($status, ['shipped', 'delivered'], true))) {
            return 'shipped';
        }

        if ($statuses->contains(fn ($status) => $status !== 'pending')) {
            return 'processing';
        }

        return 'paid';
    }

    public function notifyCustomer(Order $order, ?Collection $changedItems = null): void
    {
        $email = $order->customer?->email;

        if (! $email) {
            return;
        }

        try {
            Mail::to($email)->send(new OrderStatusUpdatedMail($order, $changedItems ?? collect()));
        } catch (\Throwable $exception) {
            Log::error('Order status email could not be sent.', [
                'order' => $order->number,
                'status' => $order->status,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}

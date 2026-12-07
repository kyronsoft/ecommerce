<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Descuenta y devuelve inventario por pedido de forma idempotente.
 * El campo orders.stock_deducted_at indica si el stock del pedido ya fue descontado.
 */
class InventoryService
{
    /** Estados de pedido en los que el inventario debe estar descontado. */
    public const DEDUCTED_STATUSES = ['paid', 'processing', 'shipped', 'completed'];

    public function syncForOrder(Order $order): void
    {
        if (in_array($order->status, self::DEDUCTED_STATUSES, true)) {
            $this->deductForOrder($order);
        } elseif ($order->status === 'cancelled') {
            $this->restoreForOrder($order);
        }
    }

    public function deductForOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->first();

            if (! $locked || $locked->stock_deducted_at !== null) {
                return;
            }

            foreach ($this->quantitiesByProduct($locked) as $productId => $quantity) {
                $product = Product::query()->whereKey($productId)->lockForUpdate()->first();

                if (! $product) {
                    continue;
                }

                if ($product->stock < $quantity) {
                    // El pago ya fue aprobado: no se puede rechazar la venta, se deja en 0 y se alerta.
                    Log::warning('Stock insuficiente al confirmar un pedido pagado (sobreventa).', [
                        'order' => $locked->number,
                        'product_id' => $productId,
                        'stock' => $product->stock,
                        'requested' => $quantity,
                    ]);
                }

                $product->forceFill(['stock' => max(0, $product->stock - $quantity)])->save();
            }

            $locked->forceFill(['stock_deducted_at' => now()])->save();
        });

        $order->refresh();
    }

    public function restoreForOrder(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->first();

            if (! $locked || $locked->stock_deducted_at === null) {
                return;
            }

            foreach ($this->quantitiesByProduct($locked) as $productId => $quantity) {
                Product::query()->whereKey($productId)->increment('stock', $quantity);
            }

            $locked->forceFill(['stock_deducted_at' => null])->save();
        });

        $order->refresh();
    }

    /**
     * @return array<int, int> product_id => cantidad total en el pedido
     */
    private function quantitiesByProduct(Order $order): array
    {
        return $order->items()
            ->whereNotNull('product_id')
            ->get()
            ->groupBy('product_id')
            ->map(fn ($items) => (int) $items->sum('quantity'))
            ->all();
    }
}

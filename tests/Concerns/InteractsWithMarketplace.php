<?php

namespace Tests\Concerns;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Testing\TestResponse;

/**
 * Atajos para recorrer los flujos del marketplace como lo haría un usuario,
 * usando el emulador de pagos (EPAYCO_DEMO_MODE=true en phpunit.xml).
 */
trait InteractsWithMarketplace
{
    protected function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Carla',
            'last_name' => 'Cliente',
            'email' => 'carla@example.com',
            'phone' => '3000000000',
            'department' => '11',
            'city' => '11001',
            'address' => 'Calle 1 # 2-3',
            'payment_method' => 'epayco',
        ], $overrides);
    }

    /**
     * Agrega productos al carrito y crea el pedido. Devuelve el pedido pendiente de pago.
     *
     * @param  array<int, array{0: Product, 1: int}>  $lines
     */
    protected function placeOrder(array $lines, array $checkout = []): Order
    {
        foreach ($lines as [$product, $quantity]) {
            $this->post(route('store.cart.add', $product), ['quantity' => $quantity]);
        }

        $this->post(route('store.checkout.store'), $this->checkoutData($checkout))
            ->assertRedirectContains('/payments/epayco/checkout');

        return Order::query()->latest('id')->firstOrFail();
    }

    protected function payWithEmulator(Order $order, string $decision = 'approve'): TestResponse
    {
        return $this->post(route('epayco.demo.process'), [
            'order_ref' => $order->number,
            'decision' => $decision,
        ]);
    }

    protected function signedGatewayPayload(Order $order, array $overrides = []): array
    {
        $payload = array_merge([
            'x_cust_id_cliente' => '12345',
            'x_ref_payco' => 'REF-'.$order->id,
            'x_transaction_id' => '998877',
            'x_amount' => number_format((float) $order->total, 2, '.', ''),
            'x_currency_code' => 'COP',
            'x_extra1' => $order->number,
            'x_cod_transaction_state' => 1,
        ], $overrides);

        $payload['x_signature'] = $overrides['x_signature'] ?? hash('sha256', implode('^', [
            $payload['x_cust_id_cliente'],
            (string) config('epayco.private_key'),
            $payload['x_ref_payco'],
            $payload['x_transaction_id'],
            $payload['x_amount'],
            $payload['x_currency_code'],
        ]));

        return $payload;
    }

    protected function actingAsBackoffice(User $user): static
    {
        return $this->withSession(['admin_user_id' => $user->id]);
    }

    protected function actingAsCustomer(User $user): static
    {
        return $this->withSession(['store_user_id' => $user->id]);
    }
}

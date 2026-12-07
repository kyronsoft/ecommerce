<?php

namespace Tests\Feature;

use App\Mail\PaymentTransactionStatusMail;
use App\Models\Product;
use App\Models\SaleCommission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\InteractsWithMarketplace;
use Tests\TestCase;

class CheckoutPaymentTest extends TestCase
{
    use InteractsWithMarketplace;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    public function test_approved_payment_marks_order_paid_deducts_stock_creates_commissions_and_queues_email(): void
    {
        $product = Product::factory()->create(['price' => 100000, 'stock' => 5]);

        $order = $this->placeOrder([[$product, 2]]);
        $this->assertSame('pending', $order->status);

        $this->payWithEmulator($order)
            ->assertRedirect(route('epayco.response', ['order_ref' => $order->number]));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->stock_deducted_at);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(1, SaleCommission::query()->where('order_id', $order->id)->count());
        Mail::assertQueued(PaymentTransactionStatusMail::class, 1);

        $this->get(route('epayco.response', ['order_ref' => $order->number]))
            ->assertOk()
            ->assertSee('Tu pago ha sido aprobado')
            // Al volver del emulador solo llega order_ref: el detalle sale de lo que quedó guardado.
            ->assertSee('DEMO-')
            ->assertSee('Transacción aprobada (emulador de pagos)');
    }

    public function test_rejected_payment_cancels_order_without_touching_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->placeOrder([[$product, 1]]);

        $this->payWithEmulator($order, 'reject');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(0, SaleCommission::query()->count());
    }

    public function test_repeated_approval_does_not_deduct_stock_twice_nor_send_a_second_email(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->placeOrder([[$product, 2]]);

        $this->payWithEmulator($order);
        $this->payWithEmulator($order);

        $this->assertSame(3, $product->fresh()->stock);
        Mail::assertQueued(PaymentTransactionStatusMail::class, 1);
    }

    public function test_unsigned_response_parameters_cannot_mark_an_order_as_paid(): void
    {
        $product = Product::factory()->create();
        $order = $this->placeOrder([[$product, 1]]);

        // Todo correcto (referencia, monto, moneda, estado) salvo la firma.
        $this->get(route('epayco.response', [
            'x_extra1' => $order->number,
            'x_ref_payco' => 'FALSO-1',
            'x_transaction_id' => '1',
            'x_cust_id_cliente' => '1',
            'x_amount' => number_format((float) $order->total, 2, '.', ''),
            'x_currency_code' => 'COP',
            'x_cod_transaction_state' => 1,
            'x_test_request' => 'TRUE',
        ]))->assertOk()->assertDontSee('Tu pago ha sido aprobado');

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertNull($order->fresh()->stock_deducted_at);
    }

    public function test_confirmation_with_valid_signature_approves_the_order(): void
    {
        config(['epayco.private_key' => 'llave-privada-de-prueba']);
        $product = Product::factory()->create(['stock' => 4]);
        $order = $this->placeOrder([[$product, 1]]);

        $this->post(route('epayco.confirmation'), $this->signedGatewayPayload($order))->assertOk();

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_confirmation_with_tampered_amount_or_signature_is_ignored(): void
    {
        config(['epayco.private_key' => 'llave-privada-de-prueba']);
        $product = Product::factory()->create();
        $order = $this->placeOrder([[$product, 1]]);

        $this->post(route('epayco.confirmation'), $this->signedGatewayPayload($order, ['x_amount' => '1.00']))->assertOk();
        $this->post(route('epayco.confirmation'), $this->signedGatewayPayload($order, ['x_signature' => str_repeat('a', 64)]))->assertOk();

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_checkout_and_emulator_are_only_available_to_the_session_that_created_the_order(): void
    {
        $product = Product::factory()->create();
        $order = $this->placeOrder([[$product, 1]]);

        $this->flushSession();

        $this->get(route('epayco.checkout', ['order_ref' => $order->number]))->assertNotFound();
        $this->payWithEmulator($order)->assertNotFound();
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_emulator_is_disabled_in_production(): void
    {
        $product = Product::factory()->create();
        $order = $this->placeOrder([[$product, 1]]);

        $this->app['env'] = 'production';

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->payWithEmulator($order)
            ->assertNotFound();
        $this->assertSame('pending', $order->fresh()->status);
    }
}

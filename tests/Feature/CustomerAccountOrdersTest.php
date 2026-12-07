<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\InteractsWithMarketplace;
use Tests\TestCase;

class CustomerAccountOrdersTest extends TestCase
{
    use InteractsWithMarketplace;
    use RefreshDatabase;

    public function test_orders_placed_with_a_customer_session_appear_in_my_orders(): void
    {
        Mail::fake();
        $customer = User::factory()->create(['email' => 'carla@example.com']);
        $product = Product::factory()->create(['name' => 'Bufanda tejida']);

        $this->actingAsCustomer($customer);
        $order = $this->placeOrder([[$product, 1]]);
        $this->payWithEmulator($order);

        $this->assertSame($customer->id, $order->fresh()->user_id);

        $this->get(route('store.account.orders.index'))->assertOk()->assertSee($order->number)->assertSee('Pagado');
        $this->get(route('store.account.orders.show', $order->number))->assertOk()->assertSee('Bufanda tejida')->assertSee('Pendiente');
    }

    public function test_customers_cannot_see_orders_of_other_people(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAsCustomer($owner);
        $order = $this->placeOrder([[$product, 1]]);
        $this->flushSession();

        $this->actingAsCustomer($intruder)
            ->get(route('store.account.orders.show', $order->number))
            ->assertNotFound();
    }

    public function test_my_orders_requires_login(): void
    {
        $this->get(route('store.account.orders.index'))->assertRedirect(route('store.login'));
    }
}

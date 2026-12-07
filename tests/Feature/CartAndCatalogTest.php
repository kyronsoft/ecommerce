<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithMarketplace;
use Tests\TestCase;

class CartAndCatalogTest extends TestCase
{
    use InteractsWithMarketplace;
    use RefreshDatabase;

    public function test_cart_never_holds_more_units_than_available_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);

        $this->post(route('store.cart.add', $product), ['quantity' => 50])
            ->assertSessionHas('error');
        $this->post(route('store.cart.add', $product), ['quantity' => 1])
            ->assertSessionHas('error');

        $this->get(route('store.cart.index'))->assertSee('value="5"', false);
    }

    public function test_checkout_sends_customer_back_to_cart_when_stock_ran_out(): void
    {
        $product = Product::factory()->create(['stock' => 3]);
        $this->post(route('store.cart.add', $product), ['quantity' => 3]);

        $product->update(['stock' => 1]);

        $this->get(route('store.checkout.index'))->assertRedirect(route('store.cart.index'));
        $this->post(route('store.checkout.store'), $this->checkoutData())->assertRedirect(route('store.cart.index'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cart_uses_current_catalog_price(): void
    {
        $product = Product::factory()->create(['price' => 10000]);
        $this->post(route('store.cart.add', $product), ['quantity' => 1]);

        $product->update(['price' => 25000]);
        $order = $this->placeOrder([]);

        $this->assertEquals(25000, (float) $order->subtotal);
    }

    public function test_inactive_products_and_products_of_inactive_stores_are_hidden_and_not_purchasable(): void
    {
        $inactive = Product::factory()->inactive()->create(['name' => 'Producto Oculto Uno']);
        $closedStoreProduct = Product::factory()->for(Store::factory()->inactive())->create(['name' => 'Producto Oculto Dos']);
        $visible = Product::factory()->create(['name' => 'Producto Visible']);

        foreach ([$inactive, $closedStoreProduct] as $product) {
            $this->get(route('store.product.show', $product))->assertNotFound();
            $this->post(route('store.cart.add', $product))->assertNotFound();
        }

        $this->get(route('store.shop'))
            ->assertSee('Producto Visible')
            ->assertDontSee('Producto Oculto Uno')
            ->assertDontSee('Producto Oculto Dos');
        $this->get(route('store.product.show', $visible))->assertOk();
        $this->get(route('store.store.show', $closedStoreProduct->store->slug))->assertNotFound();
    }
}

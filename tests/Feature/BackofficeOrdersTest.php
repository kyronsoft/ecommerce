<?php

namespace Tests\Feature;

use App\Mail\OrderStatusUpdatedMail;
use App\Mail\StoreOwnerInvitationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\SaleCommission;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\InteractsWithMarketplace;
use Tests\TestCase;

class BackofficeOrdersTest extends TestCase
{
    use InteractsWithMarketplace;
    use RefreshDatabase;

    private Store $storeA;
    private Store $storeB;
    private Product $productA;
    private Product $productB;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $this->storeA = Store::factory()->create();
        $this->storeB = Store::factory()->create();
        $this->productA = Product::factory()->for($this->storeA)->create(['stock' => 10]);
        $this->productB = Product::factory()->for($this->storeB)->create(['stock' => 10]);

        // Pedido con productos de dos tiendas, pagado con el emulador.
        $this->order = $this->placeOrder([[$this->productA, 2], [$this->productB, 1]]);
        $this->payWithEmulator($this->order);
        $this->order->refresh();
        $this->flushSession();
    }

    public function test_entrepreneur_only_sees_and_updates_items_of_their_own_store(): void
    {
        $owner = User::factory()->ownerOf($this->storeA)->create();
        $itemA = $this->order->items->firstWhere('product_id', $this->productA->id);
        $itemB = $this->order->items->firstWhere('product_id', $this->productB->id);

        $this->actingAsBackoffice($owner)
            ->get(route('admin.orders.show', $this->order))
            ->assertOk()
            ->assertSee($this->productA->name)
            ->assertDontSee($this->productB->name);

        $this->post(route('admin.orders.fulfillment', $this->order), [
            'items' => [$itemA->id => 'shipped', $itemB->id => 'delivered'],
            'tracking_note' => 'Guía 123',
        ])->assertRedirect(route('admin.orders.show', $this->order));

        $this->assertSame('shipped', $itemA->fresh()->fulfillment_status);
        $this->assertSame('pending', $itemB->fresh()->fulfillment_status);
        $this->assertSame('processing', $this->order->fresh()->status);
        Mail::assertQueued(OrderStatusUpdatedMail::class);
    }

    public function test_entrepreneur_cannot_edit_delete_or_view_orders_of_other_stores(): void
    {
        $owner = User::factory()->ownerOf($this->storeA)->create();
        $otherStoreOrder = $this->placeOrder([[$this->productB, 1]], ['email' => 'otro@example.com']);
        $this->flushSession();

        $this->actingAsBackoffice($owner);
        $this->get(route('admin.orders.edit', $this->order))->assertForbidden();
        $this->put(route('admin.orders.update', $this->order), ['status_only' => 1, 'status' => 'cancelled'])->assertForbidden();
        $this->delete(route('admin.orders.destroy', $this->order))->assertForbidden();
        $this->get(route('admin.orders.show', $otherStoreOrder))->assertForbidden();
    }

    public function test_paid_orders_cannot_be_edited_or_deleted_by_the_superadmin(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAsBackoffice($admin)
            ->get(route('admin.orders.edit', $this->order))
            ->assertRedirect(route('admin.orders.show', $this->order));

        $this->delete(route('admin.orders.destroy', $this->order))->assertRedirect(route('admin.orders.show', $this->order));
        $this->assertDatabaseHas('orders', ['id' => $this->order->id]);
    }

    public function test_cancelling_a_paid_order_restores_stock_removes_commissions_and_notifies_customer(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $this->assertSame(8, $this->productA->fresh()->stock);
        $this->assertSame(2, SaleCommission::query()->where('order_id', $this->order->id)->count());

        $this->actingAsBackoffice($admin)
            ->put(route('admin.orders.update', $this->order), ['status_only' => 1, 'status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.show', $this->order));

        $this->assertSame('cancelled', $this->order->fresh()->status);
        $this->assertSame(10, $this->productA->fresh()->stock);
        $this->assertSame(10, $this->productB->fresh()->stock);
        $this->assertSame(0, SaleCommission::query()->where('order_id', $this->order->id)->count());
        Mail::assertQueued(OrderStatusUpdatedMail::class);
    }

    public function test_completing_an_order_marks_every_item_as_delivered(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAsBackoffice($admin)
            ->put(route('admin.orders.update', $this->order), ['status_only' => 1, 'status' => 'completed']);

        $this->assertSame(['delivered'], $this->order->items()->pluck('fulfillment_status')->unique()->values()->all());
    }

    public function test_superadmin_can_invite_a_store_owner(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAsBackoffice($admin)
            ->post(route('admin.stores.invite-owner', $this->storeB))
            ->assertRedirect(route('admin.stores.show', $this->storeB));

        $this->assertDatabaseHas('users', ['email' => $this->storeB->email, 'is_admin' => true]);
        Mail::assertQueued(StoreOwnerInvitationMail::class, fn ($mail) => $mail->hasTo($this->storeB->email));
    }

    public function test_entrepreneur_cannot_invite_owners(): void
    {
        $owner = User::factory()->ownerOf($this->storeA)->create();

        $this->actingAsBackoffice($owner)
            ->post(route('admin.stores.invite-owner', $this->storeA))
            ->assertForbidden();
    }
}

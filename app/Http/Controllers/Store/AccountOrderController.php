<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * "Mis pedidos": historial y detalle de los pedidos que el cliente hizo con su cuenta.
 */
class AccountOrderController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->attributes->get('storeUser');

        return view('store.account.orders', [
            'orders' => Order::query()
                ->where('user_id', $user->id)
                ->withCount('items')
                ->latest()
                ->paginate(10),
            'cartCount' => $this->cart->count(),
        ]);
    }

    public function show(Request $request, string $number): View
    {
        $user = $request->attributes->get('storeUser');

        $order = Order::query()
            ->where('user_id', $user->id)
            ->where('number', $number)
            ->with(['items.product.store', 'paymentTransactions'])
            ->firstOrFail();

        return view('store.account.order-show', [
            'order' => $order,
            'cartCount' => $this->cart->count(),
        ]);
    }
}

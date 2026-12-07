<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(): View
    {
        return view('store.cart', [
            'items' => $this->cart->items(),
            'cartCount' => $this->cart->count(),
            'subtotal' => $this->cart->subtotal(),
            'tax' => $this->cart->tax(),
            'shipping' => $this->cart->shipping(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->isPurchasable(), 404);

        $quantity = max(1, (int) $request->integer('quantity', 1));
        $available = (int) $product->stock - $this->cart->quantityOf($product);

        if ($available <= 0) {
            return redirect()->back()->with('error', $product->stock > 0
                ? 'Ya tienes en el carrito todas las unidades disponibles de '.$product->name.'.'
                : $product->name.' está agotado.');
        }

        if ($quantity > $available) {
            $this->cart->add($product, $available);

            return redirect()->back()->with('error', 'Solo había '.$available.' unidad(es) más disponibles de '.$product->name.'; las agregamos al carrito.');
        }

        $this->cart->add($product, $quantity);

        return redirect()->back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->integer('quantity', 1);

        if ($quantity > $product->stock) {
            $this->cart->update($product, (int) $product->stock);

            return redirect()->route('store.cart.index')->with('error', 'Solo hay '.$product->stock.' unidad(es) disponibles de '.$product->name.'.');
        }

        $this->cart->update($product, $quantity);

        return redirect()->route('store.cart.index')->with('status', 'Carrito actualizado.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);
        return redirect()->route('store.cart.index')->with('status', 'Producto eliminado del carrito.');
    }
}

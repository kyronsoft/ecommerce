<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use App\Support\ColombiaDivipola;
use App\Support\OrderNumber;
use App\Support\PaymentSession;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(): View|RedirectResponse
    {
        if ($this->cart->count() === 0) {
            return redirect()->route('store.shop')->with('status', 'Agrega productos antes de ir al checkout.');
        }

        if ($redirect = $this->redirectIfStockIsInsufficient()) {
            return $redirect;
        }

        return view('store.checkout', [
            'items' => $this->cart->items(),
            'cartCount' => $this->cart->count(),
            'subtotal' => $this->cart->subtotal(),
            'tax' => $this->cart->tax(),
            'shipping' => $this->cart->shipping(),
            'total' => $this->cart->total(),
            'departments' => ColombiaDivipola::departments(),
            'citiesByDepartment' => ColombiaDivipola::citiesByDepartment(),
            'customerDefaults' => $this->customerDefaults(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'department' => ['required', 'string', 'size:2'],
            'city' => ['required', 'string', 'max:10'],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', 'max:50'],
        ]);

        $department = ColombiaDivipola::findDepartment($validated['department']);
        $city = ColombiaDivipola::findCity($validated['department'], $validated['city']);

        if (! $department) {
            throw ValidationException::withMessages([
                'department' => 'Selecciona un departamento válido según el listado oficial del DANE.',
            ]);
        }

        if (! $city) {
            throw ValidationException::withMessages([
                'city' => 'Selecciona una ciudad válida para el departamento elegido.',
            ]);
        }

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('store.shop')->with('status', 'Agrega productos antes de ir al checkout.');
        }

        $accountUser = $this->currentCustomerUser();

        $order = DB::transaction(function () use ($validated, $items, $department, $city, $accountUser) {
            // Revalida stock con bloqueo para que dos compras simultáneas no se lleven las mismas unidades.
            $stock = Product::query()->whereIn('id', $items->pluck('product_id'))->lockForUpdate()->pluck('stock', 'id');

            foreach ($items as $item) {
                if ($item['quantity'] > (int) ($stock[$item['product_id']] ?? 0)) {
                    return null;
                }
            }

            $customer = Customer::query()->updateOrCreate(
                ['email' => $validated['email']],
                [
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'phone' => $validated['phone'] ?? null,
                    'department' => $department['name'],
                    'city' => $city['name'],
                    'address' => $validated['address'],
                ]
            );

            $order = Order::query()->create([
                'customer_id' => $customer->id,
                'user_id' => $accountUser?->id,
                'number' => 'TMP-'.Str::upper((string) Str::uuid()),
                'status' => 'pending',
                'subtotal' => $this->cart->subtotal(),
                'shipping' => $this->cart->shipping(),
                'tax' => $this->cart->tax(),
                'total' => $this->cart->total(),
                'payment_method' => $validated['payment_method'],
                'shipping_address' => $validated['address'].', '.$city['name'].', '.$department['name'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->update(['number' => OrderNumber::format($order->id)]);

            $order->refresh();

            foreach ($items as $item) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['line_total'],
                ]);
            }

            PaymentTransaction::query()->create([
                'order_id' => $order->id,
                'order_ref' => $order->number,
                'gateway' => 'epayco',
                'status' => 'pending',
                'amount' => $order->total,
                'currency' => config('epayco.currency', 'COP'),
                'request_payload' => [
                    'customer' => [
                        'email' => $customer->email,
                        'first_name' => $customer->first_name,
                        'last_name' => $customer->last_name,
                        'phone' => $customer->phone,
                        'department' => $customer->department,
                        'city' => $customer->city,
                        'address' => $customer->address,
                    ],
                    'items' => $items->values()->all(),
                    'payment_method' => $validated['payment_method'],
                ],
            ]);

            return $order;
        });

        if (! $order) {
            return $this->redirectIfStockIsInsufficient()
                ?? redirect()->route('store.cart.index')->with('error', 'El stock de algún producto cambió. Revisa tu carrito.');
        }

        PaymentSession::remember($order->number);

        return redirect()
            ->route('epayco.checkout', ['order_ref' => $order->number])
            ->with('status', 'Tu pedido fue creado. Continúa con el pago en ePayco.');
    }

    private function redirectIfStockIsInsufficient(): ?RedirectResponse
    {
        $exceeding = $this->cart->itemsExceedingStock();

        if ($exceeding->isEmpty()) {
            return null;
        }

        $detail = $exceeding
            ->map(fn (array $item) => $item['name'].' (disponibles: '.$item['stock'].')')
            ->implode(', ');

        return redirect()
            ->route('store.cart.index')
            ->with('error', 'No hay stock suficiente para: '.$detail.'. Ajusta las cantidades para continuar.');
    }

    /**
     * Cliente con sesión iniciada en la tienda (no aplica a usuarios del backoffice).
     */
    private function currentCustomerUser(): ?User
    {
        $userId = session('store_user_id');

        return $userId ? User::query()->whereKey($userId)->where('is_admin', false)->first() : null;
    }

    /**
     * Datos para prellenar el checkout con la cuenta del cliente.
     */
    private function customerDefaults(): array
    {
        $user = $this->currentCustomerUser();

        if (! $user) {
            return [];
        }

        $lastCustomer = Customer::query()->where('email', $user->email)->first();

        return array_filter([
            'first_name' => $user->first_name ?: $lastCustomer?->first_name,
            'last_name' => $user->last_name ?: $lastCustomer?->last_name,
            'email' => $user->email,
            'phone' => $user->phone ?: $lastCustomer?->phone,
            'address' => $lastCustomer?->address,
        ]);
    }
}

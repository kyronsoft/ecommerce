<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Services\InventoryService;
use App\Services\OrderFulfillmentService;
use App\Services\SaleCommissionService;
use App\Support\AdminPanelScope;
use App\Support\OrderNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventory,
        private readonly OrderFulfillmentService $fulfillment,
        private readonly SaleCommissionService $saleCommissions,
    ) {
    }

    /**
     * Crear, editar y eliminar pedidos es solo del superadmin. El emprendedor gestiona el despacho
     * de sus propios productos desde el detalle del pedido.
     */
    private function ensureSuperAdmin(): void
    {
        abort_unless((bool) request()->attributes->get('adminIsSuperAdmin'), 403);
    }

    public function index(): View
    {
        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest(request());

        $orders = AdminPanelScope::scopeOrders(Order::query(), $adminStore, $isSuperAdmin)
            ->with(['customer', 'paymentTransactions'])
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusLabels' => $this->statusOptions(),
            'stats' => [
                'total' => AdminPanelScope::scopeOrders(Order::query(), $adminStore, $isSuperAdmin)->count(),
                'pending' => AdminPanelScope::scopeOrders(Order::query(), $adminStore, $isSuperAdmin)->where('status', 'pending')->count(),
                'paid' => AdminPanelScope::scopeOrders(Order::query(), $adminStore, $isSuperAdmin)->where('status', 'paid')->count(),
                'sales' => (float) AdminPanelScope::scopeOrders(Order::query(), $adminStore, $isSuperAdmin)->sum('total'),
            ],
        ]);
    }

    public function create(): View
    {
        $this->ensureSuperAdmin();
        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest(request());
        return view('admin.orders.form', $this->formData(
            new Order([
                'customer_id' => request()->integer('customer') ?: null,
                'status' => 'pending',
                'payment_method' => 'epayco',
                'shipping' => 0,
                'tax' => 0,
            ]),
            $adminStore,
            $isSuperAdmin
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();
        $data = $this->validated($request);

        $order = DB::transaction(function () use ($data) {
            $customer = Customer::query()->findOrFail($data['customer_id']);

            $order = Order::query()->create([
                'customer_id' => $customer->id,
                'number' => 'TMP-'.Str::uuid(),
                'status' => $data['status'],
                'subtotal' => $data['subtotal'],
                'shipping' => $data['shipping'],
                'tax' => 0,
                'total' => $data['total'],
                'payment_method' => $data['payment_method'],
                'shipping_address' => $data['shipping_address'] ?: $this->customerAddress($customer),
                'notes' => $data['notes'],
            ]);

            $order->update(['number' => OrderNumber::format($order->id)]);
            $this->syncItems($order, $data['items']);

            return $order;
        });

        $this->inventory->syncForOrder($order->fresh());

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Pedido creado correctamente.');
    }

    public function show(Order $order): View
    {
        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest(request());
        AdminPanelScope::ensureOrderAccess($order, $adminStore, $isSuperAdmin);
        $order->load(['customer', 'items.product.store', 'paymentTransactions']);

        // El emprendedor solo ve los productos de su tienda dentro del pedido.
        $visibleItems = $isSuperAdmin
            ? $order->items
            : $order->items->filter(fn (OrderItem $item) => (int) $item->product?->store_id === (int) $adminStore?->id)->values();

        return view('admin.orders.show', [
            'order' => $order,
            'visibleItems' => $visibleItems,
            'isSuperAdmin' => $isSuperAdmin,
            'isLocked' => $order->isFinanciallyLocked(),
            'canFulfill' => in_array($order->status, OrderFulfillmentService::FULFILLABLE_ORDER_STATUSES, true),
            'fulfillmentOptions' => OrderItem::FULFILLMENT_STATUSES,
            'statusLabels' => $this->statusOptions(),
            'paymentLabels' => $this->paymentMethodOptions(),
        ]);
    }

    public function edit(Order $order): View|RedirectResponse
    {
        $this->ensureSuperAdmin();

        if ($order->isFinanciallyLocked()) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('status', 'Este pedido ya fue pagado: sus productos y montos no se pueden editar. Puedes cambiar su estado desde aquí.');
        }

        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest(request());

        return view('admin.orders.form', $this->formData($order->load('items'), $adminStore, $isSuperAdmin));
    }

    /**
     * El emprendedor (o el superadmin) actualiza el estado de despacho de los productos del pedido.
     */
    public function updateFulfillment(Request $request, Order $order): RedirectResponse
    {
        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest($request);
        AdminPanelScope::ensureOrderAccess($order, $adminStore, $isSuperAdmin);

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['required', Rule::in(array_keys(OrderItem::FULFILLMENT_STATUSES))],
            'tracking_note' => ['nullable', 'string', 'max:255'],
        ]);

        $changed = $this->fulfillment->updateItems(
            $order,
            $validated['items'],
            $isSuperAdmin ? null : $adminStore,
            $validated['tracking_note'] ?? null,
        );

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', $changed->isEmpty()
                ? 'No hubo cambios en el despacho.'
                : 'Despacho actualizado. Le avisamos al cliente por correo.');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->ensureSuperAdmin();

        if ($order->isFinanciallyLocked() || $request->boolean('status_only')) {
            return $this->updateStatusOnly($request, $order);
        }

        $previousStatus = (string) $order->status;
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $order) {
            $customer = Customer::query()->findOrFail($data['customer_id']);

            $order->update([
                'customer_id' => $customer->id,
                'status' => $data['status'],
                'subtotal' => $data['subtotal'],
                'shipping' => $data['shipping'],
                'tax' => 0,
                'total' => $data['total'],
                'payment_method' => $data['payment_method'],
                'shipping_address' => $data['shipping_address'] ?: $this->customerAddress($customer),
                'notes' => $data['notes'],
            ]);

            $this->syncItems($order, $data['items']);

            $order->paymentTransactions()->update([
                'order_ref' => $order->number,
                'amount' => $order->total,
            ]);
        });

        $this->afterStatusChange($order->fresh(), $previousStatus);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Pedido actualizado correctamente.');
    }

    /**
     * Cambio de estado sin tocar productos ni montos (obligatorio para pedidos ya pagados).
     */
    protected function updateStatusOnly(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->statusOptions()))],
            'notes' => ['nullable', 'string'],
        ]);

        $previousStatus = (string) $order->status;

        DB::transaction(function () use ($order, $validated): void {
            $order->update(array_filter([
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ], fn ($value) => $value !== null));

            // Mantiene el despacho de los ítems coherente con el estado general.
            $itemStatus = match ($validated['status']) {
                'shipped' => 'shipped',
                'completed' => 'delivered',
                default => null,
            };

            if ($itemStatus) {
                $order->items()
                    ->where('fulfillment_status', '!=', $itemStatus)
                    ->when($itemStatus === 'shipped', fn ($query) => $query->whereIn('fulfillment_status', ['pending', 'preparing']))
                    ->update(['fulfillment_status' => $itemStatus, 'fulfillment_updated_at' => now()]);
            }
        });

        $this->afterStatusChange($order->fresh(), $previousStatus);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Estado del pedido actualizado.');
    }

    /**
     * Efectos de un cambio de estado: inventario (descontar/devolver), comisiones y aviso al cliente.
     */
    protected function afterStatusChange(Order $order, string $previousStatus): void
    {
        $this->inventory->syncForOrder($order);
        $this->saleCommissions->syncForOrder($order);

        if ($order->status !== $previousStatus) {
            $this->fulfillment->notifyCustomer($order->fresh(['customer', 'items']));
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->ensureSuperAdmin();

        if ($order->isFinanciallyLocked()) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('status', 'No puedes eliminar un pedido pagado. Si no se va a entregar, cámbialo a "Cancelado".');
        }

        DB::transaction(function () use ($order) {
            $order->paymentTransactions()->delete();
            $order->delete();
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('status', 'Pedido eliminado.');
    }

    protected function formData(Order $order, $adminStore = null, bool $isSuperAdmin = true): array
    {
        return [
            'order' => $order,
            'customers' => AdminPanelScope::scopeCustomers(Customer::query(), $adminStore, $isSuperAdmin)->orderBy('first_name')->orderBy('last_name')->get(),
            'products' => AdminPanelScope::scopeProducts(Product::query(), $adminStore, $isSuperAdmin)->with('category')->orderBy('name')->get(),
            'statusOptions' => $this->statusOptions(),
            'paymentMethodOptions' => $this->paymentMethodOptions(),
        ];
    }

    protected function validated(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'status' => ['required', Rule::in(array_keys($this->statusOptions()))],
            'payment_method' => ['nullable', Rule::in(array_keys($this->paymentMethodOptions()))],
            'shipping' => ['nullable', 'numeric', 'min:0'],
            'shipping_address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array'],
        ]);

        $items = $this->normalizeItems($request->input('items', []));

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Debes agregar al menos un producto al pedido.',
            ]);
        }

        $itemValidator = Validator::make(
            ['items' => $items->all()],
            [
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
                'items.*.name' => ['required', 'string', 'max:150'],
                'items.*.sku' => ['required', 'string', 'max:80'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
                'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            ]
        );

        $validatedItems = collect($itemValidator->validate()['items'])
            ->map(function (array $item): array {
                $quantity = (int) $item['quantity'];
                $unitPrice = round((float) $item['unit_price'], 2);

                return [
                    'product_id' => $item['product_id'] ?: null,
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total' => round($quantity * $unitPrice, 2),
                ];
            });

        $subtotal = round((float) $validatedItems->sum('total'), 2);
        $shipping = round((float) ($validated['shipping'] ?? 0), 2);

        return [
            'customer_id' => (int) $validated['customer_id'],
            'status' => $validated['status'],
            'payment_method' => $validated['payment_method'] ?: null,
            'shipping' => $shipping,
            'tax' => 0,
            'subtotal' => $subtotal,
            'total' => round($subtotal + $shipping, 2),
            'shipping_address' => $validated['shipping_address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'items' => $validatedItems->all(),
        ];
    }

    protected function normalizeItems(array $items): Collection
    {
        [, $adminStore, $isSuperAdmin] = AdminPanelScope::fromRequest(request());
        $productIds = collect($items)
            ->pluck('product_id')
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values();

        $products = AdminPanelScope::scopeProducts(Product::query(), $adminStore, $isSuperAdmin)
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        return collect($items)
            ->map(function ($item) use ($products): array {
                $productId = filled($item['product_id'] ?? null) ? (int) $item['product_id'] : null;
                $product = $productId ? $products->get($productId) : null;

                return [
                    'product_id' => $productId,
                    'name' => trim((string) ($item['name'] ?? ($product?->name ?? ''))),
                    'sku' => trim((string) ($item['sku'] ?? ($product?->sku ?? ''))),
                    'quantity' => (int) ($item['quantity'] ?? 1),
                    'unit_price' => $item['unit_price'] !== null && $item['unit_price'] !== ''
                        ? (float) $item['unit_price']
                        : (float) ($product?->price ?? 0),
                ];
            })
            ->filter(function (array $item): bool {
                return $item['product_id']
                    || $item['name'] !== ''
                    || $item['sku'] !== ''
                    || $item['quantity'] > 0
                    || $item['unit_price'] > 0;
            })
            ->values();
    }

    protected function syncItems(Order $order, array $items): void
    {
        $order->items()->delete();

        foreach ($items as $item) {
            $order->items()->create($item);
        }
    }

    protected function customerAddress(Customer $customer): string
    {
        return collect([
            $customer->address,
            $customer->city,
            $customer->department,
        ])->filter()->implode(', ');
    }

    protected function statusOptions(): array
    {
        return [
            'pending' => 'Pendiente',
            'paid' => 'Pagado',
            'processing' => 'En preparación',
            'shipped' => 'Enviado',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado',
        ];
    }

    protected function paymentMethodOptions(): array
    {
        return [
            'epayco' => 'ePayco',
            'bank_transfer' => 'Transferencia bancaria',
            'cash' => 'Efectivo',
            'contraentrega' => 'Contraentrega',
            'manual' => 'Registro manual',
        ];
    }
}

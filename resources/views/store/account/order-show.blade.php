@extends('layouts.store')
@section('content')
@php
    $transaction = $order->paymentTransactions->sortByDesc('created_at')->first();
@endphp
<main class="main account-order-page">
    <div class="page-header">
        <div class="container">
            <h1 class="page-title mb-0">Pedido {{ $order->number }}</h1>
        </div>
    </div>

    <nav class="breadcrumb-nav mb-10" aria-label="Ruta de navegación">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="{{ route('store.home') }}">Inicio</a></li>
                <li><a href="{{ route('store.account.orders.index') }}">Mis pedidos</a></li>
                <li>{{ $order->number }}</li>
            </ul>
        </div>
    </nav>

    <div class="page-content mb-10">
        <div class="container">
            <div class="row gutter-lg">
                <div class="col-lg-8 mb-6">
                    <h2 class="h4 mb-4">Productos y despacho</h2>
                    <div class="table-responsive">
                        <table class="shop-table cart-table">
                            <caption class="sr-only">Productos del pedido y su estado de despacho</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Producto</th>
                                    <th scope="col">Tienda</th>
                                    <th scope="col">Cantidad</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Despacho</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->product?->store?->name ?? 'Marketplace' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="account-order-status account-order-status--item-{{ $item->fulfillment_status }}">{{ $item->fulfillment_label }}</span>
                                            @if($item->tracking_note)
                                                <div class="account-order-note">{{ $item->tracking_note }}</div>
                                            @endif
                                            @if($item->fulfillment_updated_at)
                                                <div class="account-order-note">Actualizado {{ $item->fulfillment_updated_at->format('d/m/Y H:i') }}</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="col-lg-4 mb-6">
                    <div class="account-order-summary">
                        <h2 class="h4">Resumen</h2>
                        <dl>
                            <dt>Estado</dt>
                            <dd><span class="account-order-status account-order-status--{{ $order->status }}">{{ $order->status_label }}</span></dd>
                            <dt>Fecha</dt>
                            <dd>{{ $order->created_at->format('d/m/Y H:i') }}</dd>
                            <dt>Pago</dt>
                            <dd>{{ ['approved' => 'Aprobado', 'rejected' => 'Rechazado', 'pending' => 'Pendiente'][$transaction?->status] ?? 'Pendiente' }}</dd>
                            <dt>Envío a</dt>
                            <dd>{{ $order->shipping_address ?: 'No registrado' }}</dd>
                            <dt>Subtotal</dt>
                            <dd>${{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                            <dt>Envío</dt>
                            <dd>${{ number_format($order->shipping, 0, ',', '.') }}</dd>
                            <dt>Total</dt>
                            <dd><strong>${{ number_format($order->total, 0, ',', '.') }}</strong></dd>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>

<style>
    .account-order-status { display:inline-block; padding:.35rem .9rem; border-radius:999px; font-size:1.3rem; font-weight:600; background:#F3E7DB; color:#572B1A; }
    .account-order-status--paid, .account-order-status--processing, .account-order-status--item-preparing { background:#FBEBD5; color:#8A4A12; }
    .account-order-status--shipped, .account-order-status--item-shipped { background:#E3EEF9; color:#1D4E89; }
    .account-order-status--completed, .account-order-status--item-delivered { background:#E4F3E6; color:#1E6B2E; }
    .account-order-status--cancelled { background:#F9E0DE; color:#9B2C22; }
    .account-order-note { font-size:1.2rem; color:#7B665C; margin-top:.3rem; }
    .account-order-summary { border:1px solid #E7D4C3; border-radius:16px; padding:2rem; background:#FFF8F3; }
    .account-order-summary dl { display:grid; grid-template-columns:auto 1fr; gap:.8rem 1.6rem; margin:1.6rem 0 0; }
    .account-order-summary dt { color:#7B665C; font-weight:600; }
    .account-order-summary dd { margin:0; text-align:right; }
</style>
@endsection

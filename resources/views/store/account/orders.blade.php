@extends('layouts.store')
@section('content')
<main class="main account-orders-page">
    <div class="page-header">
        <div class="container">
            <h1 class="page-title mb-0">Mis pedidos</h1>
        </div>
    </div>

    <nav class="breadcrumb-nav mb-10" aria-label="Ruta de navegación">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="{{ route('store.home') }}">Inicio</a></li>
                <li>Mis pedidos</li>
            </ul>
        </div>
    </nav>

    <div class="page-content mb-10">
        <div class="container">
            @if($orders->isEmpty())
                <div class="wishlist-empty">
                    <div class="wishlist-empty-icon"><i class="w-icon-cart" aria-hidden="true"></i></div>
                    <h2 class="h4">Aún no tienes pedidos</h2>
                    <p>Los pedidos que hagas con tu cuenta iniciada aparecerán aquí con su estado.</p>
                    <a href="{{ route('store.shop') }}" class="btn btn-primary btn-rounded">Explorar catálogo</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="shop-table cart-table">
                        <caption class="sr-only">Historial de pedidos</caption>
                        <thead>
                            <tr>
                                <th scope="col">Pedido</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Productos</th>
                                <th scope="col">Total</th>
                                <th scope="col">Estado</th>
                                <th scope="col"><span class="sr-only">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><strong>{{ $order->number }}</strong></td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $order->items_count }}</td>
                                    <td>${{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td><span class="account-order-status account-order-status--{{ $order->status }}">{{ $order->status_label }}</span></td>
                                    <td><a href="{{ route('store.account.orders.show', $order->number) }}" class="btn btn-link">Ver detalle</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $orders->links() }}
            @endif
        </div>
    </div>
</main>

<style>
    .account-order-status { display:inline-block; padding:.35rem .9rem; border-radius:999px; font-size:1.3rem; font-weight:600; background:#F3E7DB; color:#572B1A; }
    .account-order-status--paid, .account-order-status--processing { background:#FBEBD5; color:#8A4A12; }
    .account-order-status--shipped { background:#E3EEF9; color:#1D4E89; }
    .account-order-status--completed { background:#E4F3E6; color:#1E6B2E; }
    .account-order-status--cancelled { background:#F9E0DE; color:#9B2C22; }
</style>
@endsection

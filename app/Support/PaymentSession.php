<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;

/**
 * Recuerda qué referencias de pago creó el visitante en su sesión, para que solo él
 * pueda abrir el checkout de ese pedido o usar el emulador de pagos sobre él.
 */
class PaymentSession
{
    private const KEY = 'payment_order_refs';

    public static function remember(string $orderRef): void
    {
        $refs = collect(Session::get(self::KEY, []))
            ->push($orderRef)
            ->unique()
            ->take(-20)
            ->values()
            ->all();

        Session::put(self::KEY, $refs);
    }

    public static function owns(string $orderRef): bool
    {
        return $orderRef !== '' && in_array($orderRef, Session::get(self::KEY, []), true);
    }
}

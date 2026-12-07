@php
    $status = $transaction->status;
    $isApproved = $status === 'approved';
    $currency = strtoupper((string) ($transaction->currency ?: 'COP'));
    $usesZeroDecimals = in_array($currency, ['COP'], true);
    $formatMoney = static function ($value) use ($currency, $usesZeroDecimals): string {
        $amount = (float) $value;

        return '$'.number_format($amount, $usesZeroDecimals ? 0 : 2, ',', '.').' '.$currency;
    };

    $palette = $isApproved
        ? [
            'accent' => '#0F5FB0',
            'accentSoft' => '#E6F1FC',
            'badge' => 'Pago aprobado',
            'title' => 'Tu compra fue confirmada',
            'message' => 'Recibimos la confirmacion de tu pago y tu pedido ya quedo registrado correctamente.',
            'ctaLabel' => 'Seguir comprando',
            'ctaUrl' => route('store.shop'),
            'highlight' => 'Ahora podemos continuar con la preparacion de tu pedido con total confianza.',
        ]
        : [
            'accent' => '#A4161A',
            'accentSoft' => '#FDEBEE',
            'badge' => 'Pago rechazado',
            'title' => 'No pudimos confirmar tu pago',
            'message' => 'Recibimos una respuesta rechazada para tu transaccion. Puedes revisar el detalle e intentar nuevamente.',
            'ctaLabel' => 'Intentar nuevamente',
            'ctaUrl' => route('store.checkout.index'),
            'highlight' => 'Tu pedido sigue disponible para que completes la compra con otro medio de pago.',
        ];

    $reason = $transaction->confirmation_payload['x_response_reason_text']
        ?? $transaction->response_payload['x_response_reason_text']
        ?? ($isApproved ? 'Aprobacion confirmada por la pasarela de pago.' : 'La pasarela reporto que la transaccion no fue aprobada.');

    $reference = $transaction->confirmation_payload['x_ref_payco']
        ?? $transaction->confirmation_payload['ref_payco']
        ?? $transaction->response_payload['x_ref_payco']
        ?? $transaction->response_payload['ref_payco']
        ?? 'Sin referencia';

    $paymentMethod = $transaction->confirmation_payload['x_franchise']
        ?? $transaction->response_payload['x_franchise']
        ?? ($order?->payment_method ?: 'ePayco');

    $transactionDate = $transaction->confirmation_payload['x_transaction_date']
        ?? $transaction->response_payload['x_transaction_date']
        ?? optional($transaction->updated_at)->format('d/m/Y H:i');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $palette['title'] }}</title>
    <style>
        @font-face { font-family: 'Space Grotesk'; font-weight: 300 700; src: url('{{ asset('fonts/space-grotesk-latin-wght-normal.woff2') }}') format('woff2'); }
        @font-face { font-family: 'Inter'; font-weight: 100 900; src: url('{{ asset('fonts/inter-latin-wght-normal.woff2') }}') format('woff2'); }
    </style>
</head>
<body style="margin:0;padding:0;background:#E6F1FC;font-family:Inter,Arial,Helvetica,sans-serif;color:#0E1A2B;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:linear-gradient(180deg,#F5F9FD 0%,#E6F1FC 100%);margin:0;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:680px;background:#F5F9FD;border-radius:18px;overflow:hidden;box-shadow:0 24px 60px rgba(22,115,209,0.16);">
                    @include('emails.partials.logo-row')
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#0E1A2B" style="background-color:#0E1A2B;background-image:linear-gradient(90deg,#0E1A2B 0%,#11355D 48%,#154F8D 100%);">
                                <tr>
                                    <td style="padding:24px 32px 32px 32px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td valign="top" align="left" style="padding:0 0 14px 0;">
                                                    <span style="display:inline-block;padding:8px 14px;border-radius:999px;background:rgba(230,241,252,0.16);color:#F5F9FD;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">
                                                        {{ $palette['badge'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                        <h1 style="margin:4px 0 12px 0;font-size:34px;line-height:1.1;color:#F5F9FD;font-family:'Space Grotesk',Arial,Helvetica,sans-serif;">
                                            {{ $palette['title'] }}
                                        </h1>
                                        <p style="margin:0;max-width:520px;font-size:16px;line-height:1.7;color:#E6F1FC;">
                                            {{ $palette['message'] }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{{ $palette['accentSoft'] }};border:1px solid rgba(63,169,245,0.28);border-radius:18px;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <p style="margin:0 0 8px 0;font-size:13px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:{{ $palette['accent'] }};">
                                            Pedido {{ $order?->number ?? $transaction->order_ref }}
                                        </p>
                                        <p style="margin:0;font-size:18px;line-height:1.7;color:#0E1A2B;">
                                            {{ $palette['highlight'] }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 12px 32px;">
                            <h2 style="margin:0 0 18px 0;font-size:18px;color:#0E1A2B;">Resumen de la transaccion</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 32px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="50%" valign="top" style="padding:0 8px 16px 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#E6F1FC;border:1px solid #DCE4EE;border-radius:18px;">
                                            <tr><td style="padding:20px 22px;"><strong style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#0E1A2B;margin-bottom:8px;">Cliente</strong><span style="font-size:16px;line-height:1.7;color:#0E1A2B;">{{ $customer?->full_name ?: 'Cliente' }}<br>{{ $customer?->email ?: 'Sin correo' }}</span></td></tr>
                                        </table>
                                    </td>
                                    <td width="50%" valign="top" style="padding:0 0 16px 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#E6F1FC;border:1px solid #DCE4EE;border-radius:18px;">
                                            <tr><td style="padding:20px 22px;"><strong style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#0E1A2B;margin-bottom:8px;">Total pagado</strong><span style="font-size:24px;font-weight:700;line-height:1.4;color:#0F5FB0;">{{ $formatMoney($transaction->amount) }}</span></td></tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F9FD;border:1px solid #DCE4EE;border-radius:18px;">
                                <tr>
                                    <td style="padding:24px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:0 0 14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Estado</span><br>
                                                    <strong style="font-size:16px;color:{{ $palette['accent'] }};">{{ $palette['badge'] }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Referencia ePayco</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $reference }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Medio de pago</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $paymentMethod }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Fecha de confirmacion</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $transactionDate ?: 'Sin dato' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0 0 0;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Detalle reportado</span><br>
                                                    <strong style="font-size:16px;line-height:1.7;color:#0E1A2B;">{{ $reason }}</strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 14px 32px;">
                            <h2 style="margin:0;font-size:18px;color:#0E1A2B;">Detalle del pedido</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 16px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#E6F1FC;border:1px solid #DCE4EE;border-radius:18px;overflow:hidden;">
                                @forelse($items as $item)
                                    <tr>
                                        <td style="padding:18px 20px;border-bottom:1px solid #DCE4EE;">
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td valign="top">
                                                        <strong style="display:block;font-size:16px;line-height:1.5;color:#0E1A2B;">{{ $item->name }}</strong>
                                                        <span style="display:block;font-size:13px;color:#0E1A2B;">SKU: {{ $item->sku ?: 'N/D' }}</span>
                                                    </td>
                                                    <td valign="top" align="right">
                                                        <strong style="display:block;font-size:15px;color:#0E1A2B;">{{ $item->quantity }} x {{ $formatMoney($item->unit_price) }}</strong>
                                                        <span style="display:block;font-size:14px;color:#0F5FB0;">{{ $formatMoney($item->total) }}</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td style="padding:18px 20px;font-size:15px;color:#0E1A2B;">No encontramos items asociados a este pedido.</td>
                                    </tr>
                                @endforelse
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 32px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="50%" valign="top" style="padding:0 8px 0 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F9FD;border:1px solid #DCE4EE;border-radius:18px;">
                                            <tr>
                                                <td style="padding:20px 22px;">
                                                    <strong style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#0E1A2B;margin-bottom:10px;">Entrega</strong>
                                                    <span style="font-size:15px;line-height:1.8;color:#0E1A2B;">{{ $order?->shipping_address ?: 'Sin direccion registrada' }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" valign="top" style="padding:0 0 0 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F9FD;border:1px solid #DCE4EE;border-radius:18px;">
                                            <tr>
                                                <td style="padding:20px 22px;">
                                                    <strong style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#0E1A2B;margin-bottom:10px;">Totales</strong>
                                                    <span style="display:block;font-size:14px;line-height:1.8;color:#0E1A2B;">Subtotal: {{ $formatMoney($order?->subtotal ?? 0) }}</span>
                                                    <span style="display:block;font-size:14px;line-height:1.8;color:#0E1A2B;">Envio: {{ $formatMoney($order?->shipping ?? 0) }}</span>
                                                    <strong style="display:block;font-size:18px;line-height:1.8;color:#0F5FB0;">Total: {{ $formatMoney($order?->total ?? $transaction->amount) }}</strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:0 32px 16px 32px;">
                            <a href="{{ $palette['ctaUrl'] }}" style="display:inline-block;padding:15px 28px;border-radius:10px;background:#1673D1;color:#F5F9FD;font-size:15px;font-weight:700;text-decoration:none;">
                                {{ $palette['ctaLabel'] }}
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 32px 32px;">
                            <p style="margin:0;font-size:13px;line-height:1.8;text-align:center;color:#0E1A2B;">
                                Este correo fue enviado por La Tienda de Mi Abue para informarte el estado de tu compra.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

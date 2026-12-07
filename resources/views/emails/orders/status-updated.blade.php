<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización de tu pedido {{ $order->number }}</title>
</head>
<body style="margin:0;padding:0;background:#F8F1E8;font-family:Arial,sans-serif;color:#3A241C;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F8F1E8;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="680" cellspacing="0" cellpadding="0" style="max-width:680px;width:100%;background:#FFFFFF;border:1px solid #E7D4C3;border-radius:24px;overflow:hidden;">
                    <tr>
                        <td style="padding:32px;background:linear-gradient(135deg,#572B1A,#D05F32);color:#FFFFFF;">
                            <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;opacity:.9;">Pedido {{ $order->number }}</div>
                            <h1 style="margin:10px 0 8px;font-size:30px;line-height:1.15;font-family:Georgia,serif;">{{ $order->status_label }}</h1>
                            <p style="margin:0;font-size:16px;line-height:1.7;color:rgba(255,255,255,.92);">Hay novedades en el estado de tu pedido.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Hola {{ $customer?->first_name ?: 'cliente' }},</p>
                            <p style="margin:0 0 18px;font-size:16px;line-height:1.7;">Este es el estado actual de cada producto de tu pedido:</p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin:0 0 20px;">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td style="padding:12px 0;border-bottom:1px solid #EFE2D6;font-size:15px;line-height:1.5;">
                                            <strong>{{ $item->name }}</strong> × {{ $item->quantity }}
                                            @if($item->tracking_note)
                                                <div style="font-size:13px;color:#8A6A5D;">{{ $item->tracking_note }}</div>
                                            @endif
                                        </td>
                                        <td align="right" style="padding:12px 0;border-bottom:1px solid #EFE2D6;font-size:14px;font-weight:700;color:{{ in_array($item->id, $changedItemIds, true) ? '#D05F32' : '#3A241C' }};">
                                            {{ $item->fulfillment_label }}{{ in_array($item->id, $changedItemIds, true) ? ' (nuevo)' : '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            @if($order->user_id)
                                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:8px 0 20px;">
                                    <tr>
                                        <td>
                                            <a href="{{ $ordersUrl }}" style="display:inline-block;padding:14px 24px;border-radius:999px;background:#D05F32;color:#FFFFFF;text-decoration:none;font-size:15px;font-weight:700;">Ver mi pedido</a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="margin:0;font-size:15px;line-height:1.7;">Si tienes preguntas sobre tu pedido, responde a este correo.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

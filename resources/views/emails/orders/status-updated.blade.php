<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización de tu pedido {{ $order->number }}</title>
    <style>
        @font-face { font-family: 'Space Grotesk'; font-weight: 300 700; src: url('{{ asset('fonts/space-grotesk-latin-wght-normal.woff2') }}') format('woff2'); }
        @font-face { font-family: 'Inter'; font-weight: 100 900; src: url('{{ asset('fonts/inter-latin-wght-normal.woff2') }}') format('woff2'); }
    </style>
</head>
<body style="margin:0;padding:0;background:#F5F9FD;font-family:Inter,Arial,Helvetica,sans-serif;color:#0E1A2B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F5F9FD;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="680" cellspacing="0" cellpadding="0" style="max-width:680px;width:100%;background:#FFFFFF;border:1px solid #DCE4EE;border-radius:18px;overflow:hidden;">
                    @include('emails.partials.logo-row')
                    <tr>
                        <td bgcolor="#0E1A2B" style="padding:32px;background-color:#0E1A2B;background-image:linear-gradient(90deg,#0E1A2B 0%,#11355D 48%,#154F8D 100%);color:#FFFFFF;">
                            <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;opacity:.9;">Pedido {{ $order->number }}</div>
                            <h1 style="margin:10px 0 8px;font-size:30px;line-height:1.15;font-family:'Space Grotesk',Arial,Helvetica,sans-serif;">{{ $order->status_label }}</h1>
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
                                        <td style="padding:12px 0;border-bottom:1px solid #D6E2EF;font-size:15px;line-height:1.5;">
                                            <strong>{{ $item->name }}</strong> × {{ $item->quantity }}
                                            @if($item->tracking_note)
                                                <div style="font-size:13px;color:#4A5A6D;">{{ $item->tracking_note }}</div>
                                            @endif
                                        </td>
                                        <td align="right" style="padding:12px 0;border-bottom:1px solid #D6E2EF;font-size:14px;font-weight:700;color:{{ in_array($item->id, $changedItemIds, true) ? '#1673D1' : '#0E1A2B' }};">
                                            {{ $item->fulfillment_label }}{{ in_array($item->id, $changedItemIds, true) ? ' (nuevo)' : '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                            @if($order->user_id)
                                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:8px 0 20px;">
                                    <tr>
                                        <td>
                                            <a href="{{ $ordersUrl }}" style="display:inline-block;padding:14px 24px;border-radius:10px;background:#1673D1;color:#FFFFFF;text-decoration:none;font-size:15px;font-weight:700;">Ver mi pedido</a>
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

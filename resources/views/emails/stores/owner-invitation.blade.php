<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso al backoffice de {{ $store->name }}</title>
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
                            <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;font-weight:700;opacity:.9;">Backoffice emprendedores</div>
                            <h1 style="margin:10px 0 8px;font-size:30px;line-height:1.15;font-family:'Space Grotesk',Arial,Helvetica,sans-serif;">Gestiona {{ $store->name }}</h1>
                            <p style="margin:0;font-size:16px;line-height:1.7;color:rgba(255,255,255,.92);">Tu tienda ya está en el marketplace. Desde el backoffice podrás publicar productos y despachar tus pedidos.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;">
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.7;">Hola {{ $user->name }},</p>
                            <p style="margin:0 0 18px;font-size:16px;line-height:1.7;">Tu usuario es <strong>{{ $user->email }}</strong>. Define tu contraseña con este botón:</p>
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:8px 0 20px;">
                                <tr>
                                    <td>
                                        <a href="{{ $setupPasswordUrl }}" style="display:inline-block;padding:14px 24px;border-radius:10px;background:#1673D1;color:#FFFFFF;text-decoration:none;font-size:15px;font-weight:700;">Definir mi contraseña</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0;font-size:14px;line-height:1.7;color:#4A5A6D;">El enlace vence en {{ $setupPasswordHours }} horas y solo se puede usar una vez.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

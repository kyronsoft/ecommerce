@php
    $firstName = $user->first_name ?: $user->name;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro confirmado</title>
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
                                                        Registro confirmado
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                        <h1 style="margin:4px 0 12px 0;font-size:34px;line-height:1.1;color:#F5F9FD;font-family:'Space Grotesk',Arial,Helvetica,sans-serif;">
                                            Bienvenido a La Tienda de Mi Abue
                                        </h1>
                                        <p style="margin:0;max-width:520px;font-size:16px;line-height:1.7;color:#E6F1FC;">
                                            Hola {{ $firstName }}, tu cuenta ya fue creada correctamente y desde este momento puedes ingresar y comprar dentro del marketplace.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#E6F1FC;border:1px solid #DCE4EE;border-radius:18px;">
                                <tr>
                                    <td style="padding:22px 24px;">
                                        <p style="margin:0 0 8px 0;font-size:13px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#0F5FB0;">
                                            Cuenta de cliente activa
                                        </p>
                                        <p style="margin:0;font-size:18px;line-height:1.7;color:#0E1A2B;">
                                            Tus datos quedaron registrados para comprar con una experiencia más ágil y clara dentro de la plataforma.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 18px 32px;">
                            <h2 style="margin:0;font-size:18px;color:#0E1A2B;">Resumen de tu registro</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 32px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F9FD;border:1px solid #DCE4EE;border-radius:18px;">
                                <tr>
                                    <td style="padding:24px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:0 0 14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Nombre</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $user->name }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Correo</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $user->email }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0;border-bottom:1px solid #DCE4EE;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Telefono</span><br>
                                                    <strong style="font-size:16px;color:#0E1A2B;">{{ $user->phone ?: 'No registrado' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:14px 0 0 0;">
                                                    <span style="font-size:13px;color:#0E1A2B;">Ubicación</span><br>
                                                    <strong style="font-size:16px;line-height:1.7;color:#0E1A2B;">{{ collect([$user->city, $user->department])->filter()->implode(', ') ?: 'Sin ubicación registrada' }}</strong>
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
                            <a href="{{ route('store.login') }}" style="display:inline-block;padding:15px 28px;border-radius:10px;background:#1673D1;color:#F5F9FD;font-size:15px;font-weight:700;text-decoration:none;">
                                Ingresar a mi cuenta
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 32px 32px;">
                            <p style="margin:0;font-size:13px;line-height:1.8;text-align:center;color:#0E1A2B;">
                                Este correo confirma tu registro como cliente en La Tienda de Mi Abue.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

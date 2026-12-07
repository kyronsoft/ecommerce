<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $paymentContext['flow'] === 'entrepreneur_plan' ? 'Pagar plan emprendedor' : 'Pagar pedido '.$localOrder->number }} con ePayco</title>
    @include('partials.favicons')
    <link rel="preload" href="{{ asset('fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/space-grotesk-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" type="text/css" href="{{ asset('brand/accelera-tokens.css') }}">
    <style>
        body {
            margin: 0;
            font-family: var(--ac-font-body);
            color: #0E1A2B;
            background: linear-gradient(180deg, #F5F9FD 0%, #E6F1FC 100%);
        }
        .page {
            max-width: 860px;
            margin: 0 auto;
            padding: 48px 24px 56px;
        }
        .card {
            padding: 32px;
            border: 1px solid rgba(63, 169, 245, 0.34);
            border-radius: 28px;
            background: rgba(245, 249, 253, 0.96);
            box-shadow: 0 18px 42px rgba(22, 115, 209, 0.16);
        }
        h1 {
            margin: 0 0 12px;
            font-family: var(--ac-font-display);
            font-size: 42px;
            line-height: 1.05;
        }
        p {
            margin: 0 0 18px;
            font-size: 18px;
            line-height: 1.6;
        }
        .summary {
            margin: 24px 0;
            padding: 20px 22px;
            border-radius: 22px;
            background: #E6F1FC;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            font-size: 18px;
        }
        .summary-row strong {
            color: #1673D1;
        }
        .help {
            margin-top: 24px;
            font-size: 15px;
            color: #0E1A2B;
        }
        .warning {
            margin: 18px 0 0;
            padding: 16px 18px;
            border-radius: 18px;
            font-size: 16px;
            line-height: 1.55;
            color: #0E1A2B;
            background: rgba(127, 182, 241, 0.22);
            border: 1px solid rgba(63, 169, 245, 0.38);
        }
        .fallback-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 240px;
            min-height: 56px;
            margin-top: 8px;
            padding: 0 24px;
            border: 0;
            border-radius: 18px;
            font-size: 18px;
            font-weight: 700;
            color: #F5F9FD;
            background: #1673D1;
            cursor: pointer;
        }
        .fallback-btn:hover {
            background: #1673D1;
        }
        .btn-return {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 56px;
            margin-top: 8px;
            padding: 0 24px;
            border: 1px solid #1673D1;
            border-radius: 18px;
            font-size: 18px;
            font-weight: 700;
            color: #1673D1;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-return:hover {
            background: #E6F1FC;
            color: #1673D1;
            border-color: #1673D1;
        }
        .epayco-script {
            display: inline-block;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>{{ $paymentContext['title'] }}</h1>
            <p>{!! str_replace($paymentContext['name'], '<strong>'.$paymentContext['name'].'</strong>', e($paymentContext['intro'])) !!}</p>

            <div class="summary">
                <div class="summary-row"><span>{{ $paymentContext['reference_label'] }}</span><strong>{{ $localOrder->number }}</strong></div>
                <div class="summary-row"><span>{{ $paymentContext['customer_label'] }}</span><strong>{{ $paymentContext['customer_value'] }}</strong></div>
                <div class="summary-row"><span>{{ $paymentContext['total_label'] }}</span><strong>${{ number_format($order['amount'], 0, ',', '.') }} {{ $order['currency'] }}</strong></div>
            </div>

            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <button type="button" id="open-epayco" class="fallback-btn">Continuar con ePayco</button>
                <a href="{{ $paymentContext['secondary_url'] ?? route('store.home') }}" class="btn-return">{{ $paymentContext['secondary_label'] ?? 'Regresar a la tienda' }}</a>
            </div>

            @if($rangeError)
                <div class="warning">
                    {{ $rangeError }} Ajusta los límites del comercio en el panel de ePayco o usa un pedido dentro del rango permitido antes de continuar.
                </div>
            @endif

            <div class="epayco-script">
                <script
                    src="https://checkout.epayco.co/checkout.js"
                    class="epayco-button"
                    data-epayco-key="{{ config('epayco.public_key') }}"
                    data-epayco-amount="{{ $order['amount'] }}"
                    data-epayco-tax="{{ $order['tax'] }}"
                    data-epayco-tax-base="{{ $order['tax_base'] }}"
                    data-epayco-name="{{ $order['name'] }}"
                    data-epayco-description="{{ $order['description'] }}"
                    data-epayco-currency="{{ $order['currency'] }}"
                    data-epayco-country="{{ config('epayco.country') }}"
                    data-epayco-test="{{ config('epayco.test') ? 'true' : 'false' }}"
                    data-epayco-external="false"
                    data-epayco-response="{{ $responseUrl }}"
                    data-epayco-confirmation="{{ $confirmationUrl }}"
                    data-epayco-extra1="{{ $order['id'] }}"
                    data-epayco-email-billing="{{ $order['email'] }}">
                </script>
            </div>

            <p class="help">Si el checkout no se abre automáticamente, usa el botón de arriba. Si prefieres volver, puedes cerrar esta página y el registro quedará en estado pendiente hasta que retomes el pago.</p>
        </div>
    </div>

    <script>
        function triggerEpaycoButton() {
            if (@json((bool) $rangeError)) {
                return false;
            }

            const generatedButton = document.querySelector('.epayco-button-render, .epayco-button-payment, button.ePayco_checkout_button');
            if (generatedButton) {
                generatedButton.click();
                return true;
            }

            const wrappers = Array.from(document.querySelectorAll('button, a'));
            const fallback = wrappers.find((element) => {
                const text = (element.textContent || '').toLowerCase();
                return text.includes('pagar') || text.includes('epayco') || text.includes('checkout');
            });

            if (fallback && fallback.id !== 'open-epayco') {
                fallback.click();
                return true;
            }

            return false;
        }

        document.getElementById('open-epayco').addEventListener('click', triggerEpaycoButton);

        if (!@json((bool) $rangeError)) {
            let attempts = 0;
            const interval = setInterval(() => {
                attempts += 1;
                if (triggerEpaycoButton() || attempts > 12) {
                    clearInterval(interval);
                }
            }, 600);
        }
    </script>
</body>
</html>

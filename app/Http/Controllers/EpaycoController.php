<?php

namespace App\Http\Controllers;

use App\Mail\EntrepreneurWelcomeMail;
use App\Mail\PaymentTransactionStatusMail;
use App\Models\PaymentTransaction;
use App\Services\CartService;
use App\Services\EntrepreneurProvisioningService;
use App\Services\EpaycoService;
use App\Services\InventoryService;
use App\Services\SaleCommissionService;
use App\Support\PasswordSetupLink;
use App\Support\PaymentSession;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EpaycoController extends Controller
{
    public function __construct(
        private readonly EpaycoService $epayco,
        private readonly CartService $cart,
        private readonly SaleCommissionService $saleCommissions,
        private readonly InventoryService $inventory,
        private readonly EntrepreneurProvisioningService $provisioning,
    ) {
    }

    public function checkout(Request $request): View
    {
        $orderRef = $request->string('order_ref')->toString();
        abort_unless(PaymentSession::owns($orderRef), 404);

        $transaction = PaymentTransaction::query()
            ->with('order.customer')
            ->where('order_ref', $orderRef)
            ->firstOrFail();

        $order = $transaction->order;
        abort_unless($order, 404);
        $paymentContext = $this->resolvePaymentContext($transaction);

        $currency = strtoupper((string) $transaction->currency);
        $usesZeroDecimals = in_array($currency, ['COP'], true);
        $amountValue = $usesZeroDecimals ? round((float) $transaction->amount) : round((float) $transaction->amount, 2);
        $amount = $usesZeroDecimals
            ? number_format($amountValue, 0, '.', '')
            : number_format($amountValue, 2, '.', '');
        $tax = $usesZeroDecimals ? '0' : '0.00';
        $taxBase = $amount;

        $minAmount = config('epayco.min_amount');
        $maxAmount = config('epayco.max_amount');
        $rangeError = null;

        if ($minAmount !== null && $minAmount !== '' && $amountValue < (float) $minAmount) {
            $rangeError = 'El total del pedido está por debajo del monto mínimo permitido para este comercio en ePayco.';
        }

        if ($maxAmount !== null && $maxAmount !== '' && $amountValue > (float) $maxAmount) {
            $rangeError = 'El total del pedido supera el monto máximo permitido para este comercio en ePayco.';
        }

        if ($rangeError !== null) {
            $limits = [];

            if ($minAmount !== null && $minAmount !== '') {
                $limits[] = 'mínimo $'.number_format((float) $minAmount, 0, ',', '.');
            }

            if ($maxAmount !== null && $maxAmount !== '') {
                $limits[] = 'máximo $'.number_format((float) $maxAmount, 0, ',', '.');
            }

            if ($limits !== []) {
                $rangeError .= ' Rango configurado: '.implode(' y ', $limits).'.';
            }
        }

        $orderData = [
            'id' => $transaction->order_ref,
            'description' => 'Pago del pedido '.$order->number.' - La Tienda de Mi Abue',
            'amount' => $amount,
            'tax' => $tax,
            'tax_base' => $taxBase,
            'currency' => $currency,
            'name' => 'Pedido '.$order->number,
            'email' => $order->customer?->email ?? '',
        ];

        $viewData = [
            'order' => $orderData,
            'localOrder' => $order,
            'transaction' => $transaction,
            'paymentContext' => $paymentContext,
            'responseUrl' => config('epayco.response_url') ?: route('epayco.response'),
            'confirmationUrl' => config('epayco.confirmation_url') ?: route('epayco.confirmation'),
            'rangeError' => $rangeError,
        ];

        if (self::demoModeEnabled() && $rangeError === null) {
            return view('epayco.demo-checkout', $viewData);
        }

        return view('epayco.checkout', $viewData);
    }

    /**
     * El emulador de pagos solo existe fuera de producción y con EPAYCO_DEMO_MODE=true.
     */
    public static function demoModeEnabled(): bool
    {
        return (bool) config('epayco.demo_mode') && ! app()->isProduction();
    }

    /**
     * Emula la pasarela mientras ePayco aprueba el comercio.
     * Genera un payload con la misma forma y firma que enviaría ePayco y lo procesa con
     * el mismo validador que la confirmación real (firma, monto y moneda). Solo funciona
     * sobre pedidos creados en la sesión actual.
     */
    public function demoProcess(Request $request): RedirectResponse
    {
        abort_unless(self::demoModeEnabled(), 404);

        $orderRef = $request->string('order_ref')->toString();
        abort_unless(PaymentSession::owns($orderRef), 404);

        $transaction = PaymentTransaction::query()
            ->where('order_ref', $orderRef)
            ->firstOrFail();

        $approved = $request->string('decision')->toString() !== 'reject';

        $merchantId = 'demo-merchant';
        $refPayco = 'DEMO-'.Str::upper(Str::random(10));
        $transactionId = (string) random_int(100000000, 999999999);
        $currency = strtoupper((string) $transaction->currency);
        $amount = number_format((float) $transaction->amount, 2, '.', '');

        $payload = [
            'x_ref_payco' => $refPayco,
            'x_cust_id_cliente' => $merchantId,
            'x_extra1' => $transaction->order_ref,
            'x_id_factura' => $transaction->order_ref,
            'x_amount' => $amount,
            'x_currency_code' => $currency,
            'x_cod_transaction_state' => $approved ? 1 : 2,
            'x_transaction_id' => $transactionId,
            'x_response' => $approved ? 'Aceptada' : 'Rechazada',
            'x_response_reason_text' => $approved
                ? 'Transacción aprobada (emulador de pagos)'
                : 'Transacción rechazada (emulador de pagos)',
            'x_franchise' => 'DEMO',
            'x_transaction_date' => now()->toDateTimeString(),
            'x_signature' => $this->signatureFor($merchantId, $refPayco, $transactionId, $amount, $currency),
        ];

        $this->syncTransactionFromPayload($payload, 'response_payload');

        return redirect()->route('epayco.response', ['order_ref' => $transaction->order_ref]);
    }

    /**
     * Página a la que vuelve el navegador del cliente. Nunca confía en los parámetros de la URL:
     * solo actualiza el pedido con datos firmados por ePayco o consultados directamente a ePayco.
     */
    public function response(Request $request): View
    {
        $requestPayload = $this->normalizeGatewayPayload($request->all());
        $refPayco = (string) ($request->input('ref_payco') ?: ($requestPayload['x_ref_payco'] ?? ''));
        $gatewayData = [];
        $lookupFailed = false;
        $transaction = null;

        if ($this->hasValidSignature($requestPayload)) {
            $gatewayData = $requestPayload;
            $transaction = $this->syncTransactionFromPayload($request->all(), 'response_payload');
        } elseif ($refPayco !== '') {
            $gatewayData = $this->lookupGatewayPayload($refPayco);
            $lookupFailed = $gatewayData === [];

            if (! $lookupFailed) {
                $transaction = $this->syncTransactionFromPayload($gatewayData, 'response_payload', trustedSource: true);
            }
        }

        if (! $transaction) {
            $orderRef = (string) ($request->input('order_ref') ?: $this->extractOrderReference($gatewayData));

            // Sin datos verificables solo mostramos el pedido a quien lo creó en esta sesión.
            if ($orderRef !== '' && ($gatewayData !== [] || PaymentSession::owns($orderRef))) {
                $transaction = PaymentTransaction::query()->with('order')->where('order_ref', $orderRef)->first();
            }
        }

        $statusView = $this->resolveResponseViewData($transaction);

        if ($statusView['key'] === 'approved') {
            $this->removeApprovedOrderProductsFromCart($transaction);
        }

        return view('epayco.response', [
            'data' => $gatewayData,
            'requestData' => $gatewayData,
            'responseReference' => $refPayco ?: (string) ($gatewayData['x_ref_payco'] ?? ''),
            'lookupFailed' => $lookupFailed,
            'statusView' => $statusView,
            'transaction' => $transaction,
            'order' => $transaction?->order,
            'paymentContext' => $transaction ? $this->resolvePaymentContext($transaction) : null,
        ]);
    }

    protected function resolvePaymentContext(PaymentTransaction $transaction): array
    {
        $payload = $transaction->request_payload ?? [];
        $flow = $payload['flow'] ?? 'store_order';

        if ($flow === 'entrepreneur_plan') {
            $plan = $payload['plan'] ?? [];
            $entrepreneur = $payload['entrepreneur'] ?? [];

            return [
                'flow' => 'entrepreneur_plan',
                'title' => 'Estamos preparando tu activacion emprendedora',
                'intro' => 'Tu solicitud para el '.$plan['name'].' ya fue registrada como pendiente. Vamos a abrir el checkout de ePayco para completar el pago y activar el proceso comercial.',
                'reference_label' => 'Solicitud',
                'customer_label' => 'Emprendedor',
                'customer_value' => trim((string) (($entrepreneur['first_name'] ?? '').' '.($entrepreneur['last_name'] ?? ''))) ?: ($transaction->order?->customer?->full_name ?? $transaction->order?->customer?->email),
                'total_label' => 'Valor del plan',
                'name' => $plan['name'] ?? 'Plan emprendedor',
                'retry_url' => isset($plan['slug']) ? route('store.entrepreneur.apply', $plan['slug']) : route('store.entrepreneur'),
                'primary_approved_url' => route('store.entrepreneur'),
                'primary_approved_label' => 'Volver a planes',
                'secondary_url' => route('store.home'),
                'secondary_label' => 'Volver al inicio',
            ];
        }

        return [
            'flow' => 'store_order',
            'title' => 'Estamos preparando tu pago',
            'intro' => 'Tu pedido '.$transaction->order?->number.' ya fue registrado como pendiente. Vamos a abrir el checkout de ePayco para que completes el pago.',
            'reference_label' => 'Pedido',
            'customer_label' => 'Cliente',
            'customer_value' => $transaction->order?->customer?->full_name ?? $transaction->order?->customer?->email,
            'total_label' => 'Total',
            'name' => $transaction->order?->number ?? $transaction->order_ref,
            'retry_url' => route('store.checkout.index'),
            'primary_approved_url' => $transaction->order?->user_id
                ? route('store.account.orders.show', $transaction->order->number)
                : route('store.shop'),
            'primary_approved_label' => $transaction->order?->user_id ? 'Ver mi pedido' : 'Seguir comprando',
            'secondary_url' => route('store.home'),
            'secondary_label' => 'Regresar a la tienda',
        ];
    }

    public function confirmation(Request $request)
    {
        Log::info('ePayco confirmation', $request->all());

        $transaction = $this->syncTransactionFromPayload($request->all(), 'confirmation_payload');

        if (! $transaction) {
            Log::warning('ePayco confirmation could not be linked to a local transaction', $request->all());
        }

        return response('OK', 200);
    }

    protected function lookupGatewayPayload(string $refPayco): array
    {
        try {
            $payload = $this->epayco->getTransactionByReference($refPayco);
        } catch (\Throwable $exception) {
            Log::warning('ePayco response lookup failed', [
                'ref_payco' => $refPayco,
                'message' => $exception->getMessage(),
            ]);

            return [];
        }

        if ($payload === []) {
            return [];
        }

        return $this->normalizeGatewayPayload(array_merge($payload, ['ref_payco' => $refPayco]));
    }

    /**
     * Aplica a la transacción local un resultado de la pasarela.
     *
     * Requisitos para cambiar el estado: monto y moneda iguales a los del pedido y, salvo que los
     * datos se hayan consultado directamente a ePayco ($trustedSource), firma válida con la llave privada.
     * Si algo no cuadra, se registra y el pedido no cambia.
     */
    protected function syncTransactionFromPayload(array $payload, string $payloadField, bool $trustedSource = false): ?PaymentTransaction
    {
        $normalized = $this->normalizeGatewayPayload($payload);
        $orderRef = $this->extractOrderReference($normalized);

        if ($orderRef === '') {
            return null;
        }

        $transaction = PaymentTransaction::query()
            ->with('order')
            ->where('order_ref', $orderRef)
            ->first();

        if (! $transaction) {
            return null;
        }

        $previousStatus = (string) $transaction->status;

        $incomingAmount = isset($normalized['x_amount']) ? round((float) $normalized['x_amount'], 2) : null;
        $expectedAmount = round((float) $transaction->amount, 2);
        $incomingCurrency = strtoupper((string) ($normalized['x_currency_code'] ?? ''));
        $expectedCurrency = strtoupper((string) $transaction->currency);
        $stateCode = (int) ($normalized['x_cod_transaction_state'] ?? $normalized['x_cod_response'] ?? 0);

        $validAmount = $incomingAmount !== null && $incomingAmount > 0 && abs($incomingAmount - $expectedAmount) < 0.01;
        $validCurrency = $incomingCurrency === $expectedCurrency;
        $validSignature = $trustedSource || $this->hasValidSignature($normalized);

        if (! $validAmount || ! $validCurrency || ! $validSignature) {
            Log::warning('ePayco payload validation failed; transaction left unchanged.', [
                'order_ref' => $orderRef,
                'payload_field' => $payloadField,
                'valid_amount' => $validAmount,
                'valid_currency' => $validCurrency,
                'valid_signature' => $validSignature,
                'merchant_id' => $normalized['x_cust_id_cliente'] ?? null,
                'ref_payco' => $normalized['x_ref_payco'] ?? $normalized['ref_payco'] ?? null,
                'transaction_id' => $normalized['x_transaction_id'] ?? null,
            ]);

            return null;
        }

        $status = $stateCode !== 0
            ? $this->mapGatewayStatus($stateCode)
            : $this->mapGatewayStatusFromText((string) ($normalized['x_response'] ?? $normalized['x_transaction_state'] ?? ''));

        // Una transacción aprobada no vuelve a "pendiente" por una notificación tardía o repetida.
        if ($previousStatus === 'approved' && $status === 'pending') {
            $status = 'approved';
        }

        $transaction->update([
            $payloadField => array_merge($payload, $normalized),
            'status' => $status,
        ]);

        if ($transaction->order) {
            $currentOrderStatus = (string) $transaction->order->status;
            $orderStatus = match ($status) {
                // Si el pedido ya avanzó (en preparación, enviado...), una confirmación repetida no lo devuelve a "pagado".
                'approved' => in_array($currentOrderStatus, InventoryService::DEDUCTED_STATUSES, true) ? $currentOrderStatus : 'paid',
                'pending' => 'pending',
                default => 'cancelled',
            };

            $transaction->order->update(['status' => $orderStatus]);
            $this->inventory->syncForOrder($transaction->order);
        }

        $transaction = $transaction->fresh(['order.customer', 'order.items']);

        if ($transaction->status === 'approved' && $this->provisioning->isEntrepreneurPlan($transaction)) {
            $this->provisioning->provision($transaction);
        }

        if ($transaction->order) {
            $this->saleCommissions->syncForOrder($transaction->order);
        }

        if (in_array($status, ['approved', 'rejected'], true)) {
            $this->sendTransactionStatusEmailIfNeeded($transaction, $previousStatus);
        }

        return $transaction->fresh('order');
    }

    protected function normalizeGatewayPayload(array $payload): array
    {
        $refPayco = $payload['ref_payco'] ?? $payload['x_ref_payco'] ?? null;
        $responseText = $payload['x_response'] ?? $payload['x_respuesta'] ?? $payload['response'] ?? $payload['x_transaction_state'] ?? null;

        return array_filter([
            'ref_payco' => $refPayco,
            'x_ref_payco' => $payload['x_ref_payco'] ?? $refPayco,
            'x_cust_id_cliente' => $payload['x_cust_id_cliente'] ?? $payload['x_cliente_id_cliente'] ?? $payload['p_cust_id_cliente'] ?? null,
            'x_id_factura' => $payload['x_id_factura'] ?? $payload['x_id_invoice'] ?? $payload['invoice'] ?? null,
            'x_id_invoice' => $payload['x_id_invoice'] ?? $payload['x_id_factura'] ?? null,
            'x_extra1' => $payload['x_extra1'] ?? $payload['extra1'] ?? null,
            'x_amount' => $payload['x_amount'] ?? $payload['amount'] ?? null,
            'x_currency_code' => $payload['x_currency_code'] ?? $payload['currency'] ?? null,
            'x_cod_transaction_state' => $payload['x_cod_transaction_state'] ?? $payload['x_cod_response'] ?? $payload['x_cod_respuesta'] ?? null,
            'x_cod_response' => $payload['x_cod_response'] ?? $payload['x_cod_respuesta'] ?? $payload['x_cod_transaction_state'] ?? null,
            'x_transaction_id' => $payload['x_transaction_id'] ?? $payload['transaction_id'] ?? null,
            'x_response' => $responseText,
            'x_response_reason_text' => $payload['x_response_reason_text'] ?? $payload['response_reason_text'] ?? null,
            'x_transaction_date' => $payload['x_transaction_date'] ?? $payload['x_fecha_transaccion'] ?? $payload['date'] ?? null,
            'x_franchise' => $payload['x_franchise'] ?? $payload['franchise'] ?? null,
            'x_business' => $payload['x_business'] ?? $payload['business'] ?? null,
            'x_customer_email' => $payload['x_customer_email'] ?? $payload['email'] ?? null,
            'x_customer_name' => $payload['x_customer_name'] ?? $payload['name'] ?? null,
            'x_signature' => $payload['x_signature'] ?? null,
            'x_test_request' => $payload['x_test_request'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');
    }

    protected function extractOrderReference(array $payload): string
    {
        return (string) ($payload['x_extra1'] ?? $payload['x_id_factura'] ?? $payload['x_id_invoice'] ?? '');
    }

    protected function hasValidSignature(array $payload): bool
    {
        $signature = (string) ($payload['x_signature'] ?? '');
        $merchantId = (string) ($payload['x_cust_id_cliente'] ?? '');
        $refPayco = (string) ($payload['x_ref_payco'] ?? $payload['ref_payco'] ?? '');
        $transactionId = (string) ($payload['x_transaction_id'] ?? '');
        $amount = (string) ($payload['x_amount'] ?? '');
        $currency = (string) ($payload['x_currency_code'] ?? '');
        if ($signature === '' || $this->signingKey() === '' || $merchantId === '' || $refPayco === '' || $transactionId === '' || $amount === '' || $currency === '') {
            return false;
        }

        return hash_equals(
            $this->signatureFor($merchantId, $refPayco, $transactionId, $amount, $currency),
            strtolower($signature),
        );
    }

    /**
     * Llave con la que se firman los resultados: la privada de ePayco o, si aún no hay cuenta y el
     * emulador está activo, una derivada de APP_KEY (igual de imposible de adivinar desde fuera).
     */
    protected function signingKey(): string
    {
        $privateKey = (string) config('epayco.private_key');

        if ($privateKey === '' && self::demoModeEnabled()) {
            return hash_hmac('sha256', 'epayco-demo-emulator', (string) config('app.key'));
        }

        return $privateKey;
    }

    protected function signatureFor(string $merchantId, string $refPayco, string $transactionId, string $amount, string $currency): string
    {
        return hash('sha256', implode('^', [
            $merchantId,
            $this->signingKey(),
            $refPayco,
            $transactionId,
            $amount,
            $currency,
        ]));
    }

    protected function mapGatewayStatus(int $stateCode): string
    {
        return match ($stateCode) {
            1 => 'approved',
            2, 4, 6, 9, 10, 11 => 'rejected',
            default => 'pending',
        };
    }

    protected function mapGatewayStatusFromText(string $status): string
    {
        return match (mb_strtolower(trim($status))) {
            'aceptada', 'aceptado', 'approved' => 'approved',
            'rechazada', 'rechazado', 'fallida', 'fallido', 'failed', 'cancelada', 'cancelado', 'expirada', 'expirado', 'reversada', 'reversado' => 'rejected',
            default => 'pending',
        };
    }

    protected function resolveResponseViewData(?PaymentTransaction $transaction): array
    {
        $status = $transaction?->status ?? 'pending';

        return match ($status) {
            'approved' => [
                'key' => 'approved',
                'eyebrow' => '¡Pago exitoso!',
                'title' => 'Tu pago ha sido aprobado',
                'message' => '¡Excelente! La transacción se completó correctamente. Ya estamos preparando tu pedido y pronto recibirás noticias nuestras.',
                'badge' => 'Aprobado',
            ],
            'rejected' => [
                'key' => 'rejected',
                'eyebrow' => 'Pago no completado',
                'title' => 'No pudimos procesar tu pago',
                'message' => 'ePayco reportó que la transacción no fue exitosa o fue cancelada. No te preocupes, tu pedido sigue guardado para que lo intentes de nuevo.',
                'badge' => 'No aprobado',
            ],
            'failed_validation' => [
                'key' => 'warning',
                'eyebrow' => 'Validación en curso',
                'title' => 'Recibimos tu pago, pero necesita una revisión manual',
                'message' => 'La respuesta de la pasarela tiene algunos detalles que debemos verificar internamente. Tu pedido se actualizará tan pronto confirmemos la información.',
                'badge' => 'Por revisar',
            ],
            default => [
                'key' => 'pending',
                'eyebrow' => 'Pago en proceso',
                'title' => 'Tu pago está siendo verificado',
                'message' => 'Estamos esperando la confirmación final de ePayco. En cuanto tengamos el resultado definitivo, te lo notificaremos por correo electrónico.',
                'badge' => 'Pendiente',
            ],
        };
    }

    protected function sendTransactionStatusEmailIfNeeded(PaymentTransaction $transaction, string $previousStatus): void
    {
        $customerEmail = $transaction->order?->customer?->email;

        if (! $customerEmail) {
            Log::warning('Skipping payment status email because the order customer has no email address.', [
                'transaction_id' => $transaction->id,
                'order_ref' => $transaction->order_ref,
                'status' => $transaction->status,
            ]);

            return;
        }

        $alreadyNotifiedForCurrentStatus = $transaction->customer_notified_at !== null
            && $transaction->customer_notification_status === $transaction->status;

        if ($alreadyNotifiedForCurrentStatus) {
            return;
        }

        $this->runAfterResponse(function () use ($transaction, $customerEmail, $previousStatus): void {
            $freshTransaction = PaymentTransaction::query()
                ->with(['order.customer', 'order.items'])
                ->find($transaction->id);

            if (! $freshTransaction) {
                return;
            }

            $alreadyNotifiedForCurrentStatus = $freshTransaction->customer_notified_at !== null
                && $freshTransaction->customer_notification_status === $freshTransaction->status;

            if ($alreadyNotifiedForCurrentStatus) {
                return;
            }

            try {
                if ($freshTransaction->status === 'approved' && $this->provisioning->isEntrepreneurPlan($freshTransaction)) {
                    [$entrepreneurUser, $entrepreneurStore] = $this->provisioning->provision($freshTransaction);

                    Mail::to($customerEmail)->send(new EntrepreneurWelcomeMail(
                        $freshTransaction,
                        $entrepreneurUser,
                        $entrepreneurStore,
                        PasswordSetupLink::for($entrepreneurUser),
                    ));
                } else {
                    Mail::to($customerEmail)->send(new PaymentTransactionStatusMail($freshTransaction));
                }

                $freshTransaction->forceFill([
                    'customer_notification_status' => $freshTransaction->status,
                    'customer_notified_at' => now(),
                ])->save();

                Log::info('Payment status email sent to customer.', [
                    'transaction_id' => $freshTransaction->id,
                    'order_ref' => $freshTransaction->order_ref,
                    'status' => $freshTransaction->status,
                    'previous_status' => $previousStatus,
                    'customer_email' => $customerEmail,
                    'flow' => $freshTransaction->request_payload['flow'] ?? 'store_order',
                ]);
            } catch (\Throwable $exception) {
                Log::error('Payment status email could not be sent.', [
                    'transaction_id' => $freshTransaction->id,
                    'order_ref' => $freshTransaction->order_ref,
                    'status' => $freshTransaction->status,
                    'previous_status' => $previousStatus,
                    'customer_email' => $customerEmail,
                    'message' => $exception->getMessage(),
                ]);
            }
        });
    }

    protected function runAfterResponse(Closure $callback): void
    {
        app()->terminating($callback);
    }

    protected function removeApprovedOrderProductsFromCart(?PaymentTransaction $transaction): void
    {
        $productIds = $transaction?->order?->items?->pluck('product_id') ?? collect();

        if ($productIds->isEmpty()) {
            return;
        }

        $this->cart->removePurchasedProducts($productIds);
    }
}

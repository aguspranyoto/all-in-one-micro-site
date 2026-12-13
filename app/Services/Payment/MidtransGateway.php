<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransGateway implements PaymentGatewayInterface
{
    public function providerName(): string
    {
        return 'midtrans';
    }

    public function createCheckout(Transaction $transaction, string $planLabel): array
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $reference = (string) $transaction->payment_gateway_ref;

        // Jika kunci produksi/sandbox Midtrans nyata tersedia, buat Snap token via API resmi
        if ($serverKey !== '' && ! str_contains($serverKey, 'local-demo-key') && ! app()->runningUnitTests()) {
            $endpoint = $isProduction
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            try {
                $response = Http::withBasicAuth($serverKey, '')
                    ->timeout(15)
                    ->acceptJson()
                    ->post($endpoint, [
                        'transaction_details' => [
                            'order_id' => $reference,
                            'gross_amount' => $transaction->amount,
                        ],
                        'item_details' => [[
                            'id' => $transaction->plan_type,
                            'price' => $transaction->amount,
                            'quantity' => 1,
                            'name' => mb_substr($planLabel, 0, 50),
                        ]],
                        'customer_details' => [
                            'first_name' => $transaction->user?->name ?? 'Pengguna slira.id',
                            'email' => $transaction->user?->email ?? '',
                        ],
                        'callbacks' => [
                            'finish' => route('dashboard.billing.index'),
                        ],
                    ]);

                if ($response->successful()) {
                    return [
                        'payment_url' => $response->json('redirect_url'),
                        'snap_token' => $response->json('token'),
                        'reference' => $reference,
                        'mode' => $isProduction ? 'live' : 'sandbox',
                    ];
                }
            } catch (Throwable $e) {
                Log::warning('Midtrans Snap request gagal, fallback ke halaman instruksi invoice.', [
                    'reference' => $reference,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // shortcut: mode invoice/sandbox lokal ketika kredensial Midtrans belum diisi; otomatis pakai Snap API begitu MIDTRANS_SERVER_KEY nyata diatur
        return [
            'payment_url' => route('dashboard.billing.invoice', $transaction),
            'snap_token' => null,
            'reference' => $reference,
            'mode' => 'sandbox_local',
        ];
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $providedSignature = (string) $request->input('signature_key', '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $providedSignature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $providedSignature);
    }

    public function parseWebhookPayload(Request $request): array
    {
        $txStatus = strtolower((string) $request->input('transaction_status', ''));
        $fraudStatus = strtolower((string) $request->input('fraud_status', 'accept'));

        $normalizedStatus = match (true) {
            in_array($txStatus, ['settlement', 'capture'], true) && $fraudStatus !== 'deny' => 'paid',
            $txStatus === 'expire' => 'expired',
            in_array($txStatus, ['cancel', 'deny', 'failure'], true) => 'failed',
            in_array($txStatus, ['refund', 'partial_refund'], true) => 'refunded',
            default => 'pending',
        };

        return [
            'reference' => (string) $request->input('order_id', ''),
            'status' => $normalizedStatus,
            'payment_method' => $request->input('payment_type'),
            'channel' => $request->input('acquirer') ?? data_get($request->input('va_numbers'), '0.bank'),
            'gateway_transaction_id' => $request->input('transaction_id'),
        ];
    }
}

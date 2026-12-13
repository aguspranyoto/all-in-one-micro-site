<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Payment\PaymentFulfillmentService;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly PaymentFulfillmentService $fulfillment,
    ) {}

    public function handle(Request $request, string $provider): JsonResponse
    {
        if (strtolower($provider) !== $this->gateway->providerName()) {
            return response()->json(['message' => 'Provider tidak didukung.'], 404);
        }

        if (! $this->gateway->verifyWebhookSignature($request)) {
            Log::warning('Webhook signature tidak valid ditolak.', [
                'provider' => $provider,
                'order_id' => $request->input('order_id'),
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $parsed = $this->gateway->parseWebhookPayload($request);
        if ($parsed['reference'] === '') {
            return response()->json(['message' => 'Referensi transaksi kosong.'], 422);
        }

        $transaction = $this->fulfillment->fulfillByReference(
            $parsed['reference'],
            $parsed['status'],
            [
                'payment_method' => $parsed['payment_method'],
                'channel' => $parsed['channel'],
                'gateway_transaction_id' => $parsed['gateway_transaction_id'],
                'verified_signature' => true,
            ]
        );

        if (! $transaction) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        return response()->json([
            'received' => true,
            'reference' => $transaction->payment_gateway_ref,
            'status' => $transaction->payment_status->value,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Models\Transaction;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function providerName(): string;

    /**
     * @return array{payment_url: string|null, snap_token: string|null, reference: string, mode: string}
     */
    public function createCheckout(Transaction $transaction, string $planLabel): array;

    public function verifyWebhookSignature(Request $request): bool;

    /**
     * @return array{reference: string, status: string, payment_method: string|null, channel: string|null, gateway_transaction_id: string|null}
     */
    public function parseWebhookPayload(Request $request): array;
}

<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Enums\PlanTier;
use App\Enums\UserRole;
use App\Models\Page;
use App\Models\Transaction;
use App\Models\User;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Support\Facades\DB;

class PaymentFulfillmentService
{
    public function __construct(
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    /**
     * Memproses pelunasan transaksi secara atomik dan idempoten.
     *
     * @param  array<string, mixed>  $meta
     */
    public function fulfillByReference(string $reference, string $normalizedStatus, array $meta = []): ?Transaction
    {
        $purgedPage = null;

        $transaction = DB::transaction(function () use ($reference, $normalizedStatus, $meta, &$purgedPage): ?Transaction {
            $tx = Transaction::query()
                ->where('payment_gateway_ref', $reference)
                ->lockForUpdate()
                ->first();

            if (! $tx) {
                return null;
            }

            // Idempotensi: transaksi yang sudah PAID tidak pernah diproses ulang
            if ($tx->payment_status === PaymentStatus::PAID) {
                return $tx;
            }

            $mergedMeta = array_merge($tx->meta ?? [], $meta);

            if ($normalizedStatus !== 'paid') {
                $tx->update([
                    'payment_status' => PaymentStatus::tryFrom($normalizedStatus) ?? PaymentStatus::PENDING,
                    'meta' => $mergedMeta,
                ]);

                return $tx;
            }

            $tx->update([
                'payment_status' => PaymentStatus::PAID,
                'paid_at' => now(),
                'meta' => $mergedMeta,
            ]);

            $pkg = config("plans.packages.{$tx->plan_type}");
            if (! is_array($pkg)) {
                return $tx;
            }

            $credits = (int) ($pkg['credits'] ?? 0);
            if ($credits > 0) {
                $user = User::query()->whereKey($tx->user_id)->lockForUpdate()->first();
                if ($user) {
                    $user->increment('reseller_credits', $credits);
                    if ($user->role === UserRole::USER) {
                        $user->update(['role' => UserRole::RESELLER]);
                    }
                }
            } elseif ($tx->page_id) {
                $page = Page::query()->whereKey($tx->page_id)->lockForUpdate()->first();
                if ($page) {
                    $months = max(1, (int) ($pkg['duration_months'] ?? 6));
                    $baseDate = ($page->expires_at && $page->expires_at->isFuture()) ? $page->expires_at : now();

                    $page->update([
                        'plan_tier' => PlanTier::from((string) ($pkg['plan_tier'] ?? 'pay_per_event')),
                        'expires_at' => $baseDate->copy()->addMonths($months),
                        'is_active' => true,
                    ]);

                    $purgedPage = $page;
                }
            }

            return $tx;
        });

        if ($purgedPage instanceof Page) {
            $this->purge->forgetPageCache($purgedPage);
        }

        return $transaction;
    }
}

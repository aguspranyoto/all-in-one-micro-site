<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Enums\PaymentStatus;
use App\Enums\PlanTier;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Page;
use App\Models\Transaction;
use App\Models\User;
use App\Services\LiteSpeedPurgeService;
use App\Services\Payment\PaymentFulfillmentService;
use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly PaymentFulfillmentService $fulfillment,
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.billing.index', [
            'user' => $user,
            'pages' => $user->pages()->latest()->get(),
            'packages' => config('plans.packages', []),
            'transactions' => $user->transactions()->with('page:id,slug,title')->latest()->limit(20)->get(),
        ]);
    }

    public function checkout(CheckoutRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $planType = $validated['plan_type'];
        $pkg = config("plans.packages.{$planType}");

        $reference = 'SLIRA-'.now()->format('YmdHis').'-'.strtoupper(Str::random(6));

        $transaction = Transaction::create([
            'user_id' => $request->user()->id,
            'page_id' => $validated['page_id'] ?? null,
            'plan_type' => $planType,
            'amount' => (int) $pkg['amount'],
            'payment_status' => PaymentStatus::PENDING,
            'payment_gateway' => $this->gateway->providerName(),
            'payment_gateway_ref' => $reference,
            'meta' => ['package_label' => $pkg['label']],
        ]);

        $transaction->load('user');
        $checkout = $this->gateway->createCheckout($transaction, (string) $pkg['label']);

        $transaction->update([
            'meta' => array_merge($transaction->meta ?? [], [
                'checkout_mode' => $checkout['mode'],
                'snap_token' => $checkout['snap_token'],
            ]),
        ]);

        if ($checkout['mode'] === 'live' && ! empty($checkout['payment_url'])) {
            return redirect()->away($checkout['payment_url']);
        }

        return redirect()->route('dashboard.billing.invoice', $transaction)
            ->with('success', 'Invoice pembayaran berhasil dibuat.');
    }

    public function invoice(Request $request, Transaction $transaction): View
    {
        if ($transaction->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $transaction->load('page:id,slug,title');

        return view('dashboard.billing.invoice', [
            'transaction' => $transaction,
            'package' => config("plans.packages.{$transaction->plan_type}", []),
            'canSimulateSandbox' => ! app()->isProduction() && ! config('services.midtrans.is_production'),
        ]);
    }

    public function simulateSandboxPaid(Request $request, Transaction $transaction): RedirectResponse
    {
        if (app()->isProduction() || config('services.midtrans.is_production')) {
            abort(403, 'Simulasi sandbox hanya tersedia di environment pengembangan.');
        }

        if ($transaction->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $this->fulfillment->fulfillByReference((string) $transaction->payment_gateway_ref, 'paid', [
            'payment_method' => 'sandbox_simulation',
            'channel' => 'local_test',
            'verified_signature' => true,
        ]);

        return redirect()->route('dashboard.billing.index')
            ->with('success', 'Pembayaran sandbox terkonfirmasi! Paket/kredit Anda telah aktif.');
    }

    public function redeemResellerCredit(Request $request): RedirectResponse
    {
        $request->validate([
            'page_id' => ['required', 'integer', 'exists:pages,id'],
        ]);

        $page = Page::query()->findOrFail($request->integer('page_id'));
        Gate::authorize('update', $page);

        $redeemed = DB::transaction(function () use ($request, $page): bool {
            $user = User::query()->whereKey($request->user()->id)->lockForUpdate()->first();
            if (! $user || $user->reseller_credits < 1) {
                return false;
            }

            $user->decrement('reseller_credits', 1);

            $baseDate = ($page->expires_at && $page->expires_at->isFuture()) ? $page->expires_at : now();
            $page->update([
                'plan_tier' => PlanTier::RESELLER_CREDIT,
                'expires_at' => $baseDate->copy()->addYear(),
                'is_active' => true,
            ]);

            return true;
        });

        if (! $redeemed) {
            return back()->with('error', 'Saldo kredit reseller tidak mencukupi. Beli paket kredit terlebih dahulu.');
        }

        $this->purge->forgetPageCache($page);

        return redirect()->route('dashboard.billing.index')
            ->with('success', "1 kredit berhasil digunakan! Halaman /{$page->slug} kini aktif 12 bulan bebas watermark.");
    }
}

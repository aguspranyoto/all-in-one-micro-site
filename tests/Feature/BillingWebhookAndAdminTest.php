<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Enums\PlanTier;
use App\Models\Page;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class BillingWebhookAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_midtrans_webhook_validates_signature_and_is_idempotent(): void
    {
        config(['services.midtrans.server_key' => 'test-secret-key-slira']);

        $user = User::query()->where('email', 'demo@slira.id')->firstOrFail();
        $page = Page::query()->where('slug', 'masjid-al-ikhlas')->firstOrFail();

        $tx = Transaction::create([
            'user_id' => $user->id,
            'page_id' => $page->id,
            'plan_type' => 'pay_per_event_6m',
            'amount' => 49000,
            'payment_status' => PaymentStatus::PENDING,
            'payment_gateway' => 'midtrans',
            'payment_gateway_ref' => 'SLIRA-TEST-HOOK-001',
        ]);

        $payload = [
            'order_id' => $tx->payment_gateway_ref,
            'status_code' => '200',
            'gross_amount' => '49000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
            'transaction_id' => 'mid-tx-999',
        ];

        // 1. Invalid signature rejected with 403
        $this->postJson('/webhooks/payment/midtrans', array_merge($payload, [
            'signature_key' => 'invalid-signature',
        ]))->assertForbidden();
        $this->assertSame(PaymentStatus::PENDING, $tx->fresh()->payment_status);

        // 2. Valid SHA-512 signature activates page
        $validSignature = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'test-secret-key-slira');
        $this->postJson('/webhooks/payment/midtrans', array_merge($payload, [
            'signature_key' => $validSignature,
        ]))->assertOk()->assertJson(['status' => 'paid']);

        $page->refresh();
        $this->assertSame(PlanTier::PAY_PER_EVENT, $page->plan_tier);
        $this->assertNotNull($page->expires_at);
        $firstExpiry = $page->expires_at->timestamp;

        // 3. Duplicate webhook does NOT extend expires_at a second time
        $this->postJson('/webhooks/payment/midtrans', array_merge($payload, [
            'signature_key' => $validSignature,
        ]))->assertOk()->assertJson(['status' => 'paid']);
        $this->assertSame($firstExpiry, $page->fresh()->expires_at->timestamp);
    }

    public function test_reseller_can_redeem_credit_atomically(): void
    {
        $reseller = User::query()->where('email', 'agency@slira.id')->firstOrFail();
        $initialCredits = $reseller->reseller_credits;
        $page = Page::query()->where('slug', 'romeo-juliet')->firstOrFail();
        $page->update(['plan_tier' => PlanTier::FREE, 'expires_at' => null]);

        $this->actingAs($reseller)
            ->post(route('dashboard.billing.redeem'), ['page_id' => $page->id])
            ->assertRedirect(route('dashboard.billing.index'));

        $this->assertSame($initialCredits - 1, $reseller->fresh()->reseller_credits);
        $this->assertSame(PlanTier::RESELLER_CREDIT, $page->fresh()->plan_tier);
        $this->assertTrue($page->fresh()->expires_at->isFuture());
    }

    public function test_admin_routes_enforce_admin_role_and_takedown_hides_page(): void
    {
        $regularUser = User::query()->where('email', 'demo@slira.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@slira.id')->firstOrFail();
        $page = Page::query()->where('slug', 'budi-toyota')->firstOrFail();

        $this->actingAs($regularUser)->get('/admin')->assertForbidden();
        $this->actingAs($regularUser)->get('/admin/users')->assertForbidden();
        $this->actingAs($regularUser)->patch(route('admin.pages.toggle-suspend', $page))->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Ringkasan Platform');
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/pages')->assertOk();
        $this->actingAs($admin)->get('/admin/transactions')->assertOk();

        // Admin takedown suspends page and purges LiteSpeed header
        $res = $this->actingAs($admin)->patch(route('admin.pages.toggle-suspend', $page));
        $res->assertRedirect();
        $this->assertSame("tag=page_{$page->id}", $res->headers->get('X-LiteSpeed-Purge'));
        $this->assertTrue($page->fresh()->is_suspended);

        // Public visit now shows inactive view
        $this->get('/budi-toyota')->assertSee('Halaman sedang tidak aktif');
    }

    public function test_deactivate_expired_pages_command_marks_expired_pages_inactive(): void
    {
        $page = Page::query()->where('slug', 'serum-glow')->firstOrFail();
        $page->update(['is_active' => true, 'expires_at' => now()->subHours(2)]);

        Artisan::call('pages:deactivate-expired');

        $this->assertFalse($page->fresh()->is_active);
    }
}

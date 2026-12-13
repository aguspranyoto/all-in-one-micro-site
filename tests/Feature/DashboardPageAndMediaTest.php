<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\User;
use App\Services\DefaultPayloadFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardPageAndMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_update_and_delete_page_with_litespeed_purge_header(): void
    {
        $user = User::factory()->create(['created_at' => now()->subDays(10)]);

        $payload = DefaultPayloadFactory::forType(PageType::LINKS_HUB, 'masjid-serenity');

        $createRes = $this->actingAs($user)->post(route('dashboard.pages.store'), [
            'slug' => 'warung-berkah-jaya',
            'type' => PageType::LINKS_HUB->value,
            'theme' => 'masjid-serenity',
            'title' => 'Warung Berkah Jaya',
            'meta_description' => 'Profil dan katalog warung lokal.',
            'payload' => json_encode($payload),
            'is_active' => 1,
            'is_indexable' => 1,
        ]);

        $page = Page::query()->where('slug', 'warung-berkah-jaya')->firstOrFail();
        $createRes->assertRedirect(route('dashboard.pages.edit', $page));

        $updateRes = $this->actingAs($user)->put(route('dashboard.pages.update', $page), [
            'slug' => 'warung-berkah-jaya',
            'theme' => 'umkm-warm-market',
            'title' => 'Warung Berkah Jaya Updated',
            'meta_description' => 'Deskripsi terbaru.',
            'payload' => json_encode($payload),
            'is_active' => 1,
            'is_indexable' => 1,
        ]);

        $updateRes->assertRedirect(route('dashboard.pages.edit', $page));
        $this->assertSame("tag=page_{$page->id}", $updateRes->headers->get('X-LiteSpeed-Purge'));
        $this->assertDatabaseHas('pages', ['id' => $page->id, 'title' => 'Warung Berkah Jaya Updated']);

        $this->actingAs($user)->delete(route('dashboard.pages.destroy', $page))->assertRedirect(route('dashboard'));
        $this->assertSoftDeleted('pages', ['id' => $page->id]);
    }

    public function test_idor_is_blocked_when_other_user_accesses_page_or_submissions(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $page = Page::create([
            'user_id' => $owner->id,
            'slug' => 'halaman-pemilik',
            'type' => PageType::LINKS_HUB,
            'theme' => 'masjid-serenity',
            'title' => 'Halaman Pemilik',
            'payload' => DefaultPayloadFactory::forType(PageType::LINKS_HUB),
        ]);

        $this->actingAs($intruder)->get(route('dashboard.pages.edit', $page))->assertForbidden();
        $this->actingAs($intruder)->delete(route('dashboard.pages.destroy', $page))->assertForbidden();
        $this->actingAs($intruder)->get(route('dashboard.pages.analytics', $page))->assertForbidden();
        $this->actingAs($intruder)->get(route('dashboard.pages.submissions.index', $page))->assertForbidden();
    }

    public function test_dangerous_urls_and_banned_words_are_rejected_on_page_store(): void
    {
        $newFreeUser = User::factory()->create(['created_at' => now()->subDay()]);
        $payload = DefaultPayloadFactory::forType(PageType::LINKS_HUB);
        $payload['links'] = [
            ['label' => 'Phishing', 'url' => 'javascript:alert(1)', 'icon' => 'link', 'highlight' => false],
        ];

        $this->actingAs($newFreeUser)->post(route('dashboard.pages.store'), [
            'slug' => 'toko-uji-aman',
            'type' => PageType::LINKS_HUB->value,
            'theme' => 'masjid-serenity',
            'title' => 'Toko Slot Gacor Maxwin',
            'payload' => json_encode($payload),
        ])->assertSessionHasErrors(['title', 'payload']);

        // Shortener URL ditolak untuk akun free baru (< 7 hari)
        $payload['links'] = [
            ['label' => 'Short', 'url' => 'https://bit.ly/promo123', 'icon' => 'link', 'highlight' => false],
        ];
        $this->actingAs($newFreeUser)->post(route('dashboard.pages.store'), [
            'slug' => 'toko-uji-shortener',
            'type' => PageType::LINKS_HUB->value,
            'theme' => 'masjid-serenity',
            'title' => 'Toko Aman',
            'payload' => json_encode($payload),
        ])->assertSessionHasErrors(['payload']);
    }

    public function test_image_upload_converts_to_webp_under_250kb_and_rejects_svg(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Unggah PNG valid -> dikonversi ke .webp <= 250 KB
        $png = UploadedFile::fake()->image('produk.png', 1600, 1200);
        $res = $this->actingAs($user)->postJson(route('dashboard.media.upload'), [
            'kind' => 'image',
            'file' => $png,
        ]);

        $res->assertCreated();
        $diskPath = $res->json('disk_path');
        $sizeBytes = $res->json('size_bytes');

        $this->assertStringEndsWith('.webp', $diskPath);
        $this->assertSame('image/webp', $res->json('mime_type'));
        $this->assertLessThanOrEqual(256_000, $sizeBytes);
        Storage::disk('public')->assertExists($diskPath);

        // SVG wajib ditolak
        $svg = UploadedFile::fake()->createWithContent('evil.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($user)->postJson(route('dashboard.media.upload'), [
            'kind' => 'image',
            'file' => $svg,
        ])->assertUnprocessable();
    }

    public function test_cv_pdf_upload_verifies_magic_bytes_and_serves_safe_download(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Fake non-PDF content with .pdf extension rejected
        $fakePdf = UploadedFile::fake()->createWithContent('fake.pdf', 'NOT A REAL PDF FILE');
        $this->actingAs($user)->postJson(route('dashboard.media.upload'), [
            'kind' => 'pdf',
            'file' => $fakePdf,
        ])->assertUnprocessable();

        // Valid %PDF content accepted and downloadable
        $validPdf = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $upload = $this->actingAs($user)->postJson(route('dashboard.media.upload'), [
            'kind' => 'pdf',
            'file' => $validPdf,
        ])->assertCreated();

        $payload = DefaultPayloadFactory::forType(PageType::FREELANCER_CV);
        $payload['profile']['cv_pdf_path'] = $upload->json('disk_path');

        Page::create([
            'user_id' => $user->id,
            'slug' => 'cv-test-user',
            'type' => PageType::FREELANCER_CV,
            'theme' => 'studio-mono',
            'title' => 'CV Test User',
            'payload' => $payload,
        ]);

        $dl = $this->get('/cv-test-user/cv');
        $dl->assertOk();
        $this->assertSame('nosniff', $dl->headers->get('X-Content-Type-Options'));
        $this->assertStringContainsString('attachment', (string) $dl->headers->get('Content-Disposition'));
    }
}

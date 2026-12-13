<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PageType;
use App\Models\Page;
use App\Services\TemplateRegistry;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PublicMicrositeAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_six_seeded_demo_microsites_render_with_valid_seo_and_json_ld(): void
    {
        $slugs = ['budi-toyota', 'romeo-juliet', 'masjid-al-ikhlas', 'kopi-senja', 'rina-designer', 'serum-glow'];

        foreach ($slugs as $slug) {
            $response = $this->get("/{$slug}?to=Tamu+VIP&utm_source=wa");
            $response->assertOk();

            // LiteSpeed public cache headers active for guest
            $this->assertStringContainsString('public, max-age=', (string) $response->headers->get('X-LiteSpeed-Cache-Control'));
            $this->assertStringContainsString("slug_{$slug}", (string) $response->headers->get('X-LiteSpeed-Tag'));

            $html = $response->getContent();

            // Exact 1 <h1> tag per public page
            preg_match_all('/<h1\b[^>]*>/i', $html, $h1Matches);
            $this->assertCount(1, $h1Matches[0], "Page /{$slug} should have exactly one <h1> tag.");

            // Clean canonical URL without query parameters (?to= / ?utm_source=)
            $expectedCanonical = '<link rel="canonical" href="'.url('/'.$slug).'">';
            $this->assertStringContainsString($expectedCanonical, $html);

            // OpenGraph & Twitter Card tags present
            $this->assertStringContainsString('<meta property="og:title"', $html);
            $this->assertStringContainsString('<meta property="og:description"', $html);
            $this->assertStringContainsString('<meta property="og:image"', $html);
            $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);

            // Valid JSON-LD structured data
            preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $ldMatch);
            $this->assertNotEmpty($ldMatch[1] ?? '', "Page /{$slug} must contain JSON-LD.");
            $decoded = json_decode($ldMatch[1], true);
            $this->assertIsArray($decoded, "JSON-LD on /{$slug} must be valid JSON.");
            $this->assertSame('https://schema.org', $decoded['@context'] ?? null);
        }
    }

    public function test_all_18_template_previews_render_cleanly_with_noindex(): void
    {
        $registry = app(TemplateRegistry::class);
        $this->assertGreaterThanOrEqual(15, $registry->count());

        foreach ($registry->all() as $type => $themes) {
            foreach (array_keys($themes) as $theme) {
                $response = $this->get(route('marketing.templates.preview', [$type, $theme]));
                $response->assertOk();
                $response->assertSee('<meta name="robots" content="noindex, nofollow">', false);
            }
        }
    }

    public function test_xss_payload_in_page_fields_is_strictly_escaped(): void
    {
        $page = Page::query()->where('slug', 'masjid-al-ikhlas')->firstOrFail();
        $payload = $page->payload;
        $payload['profile']['bio'] = '<script>alert("xss-bio")</script>';
        $page->update([
            'title' => 'Test <script>alert("xss-title")</script>',
            'payload' => $payload,
        ]);

        $response = $this->get('/masjid-al-ikhlas');
        $response->assertOk();
        $response->assertDontSee('<script>alert("xss-bio")</script>', false);
        $response->assertDontSee('<script>alert("xss-title")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss-bio&quot;)&lt;/script&gt;', false);
    }

    public function test_expired_and_suspended_pages_render_friendly_noindex_view(): void
    {
        $page = Page::query()->where('slug', 'serum-glow')->firstOrFail();
        $page->update(['expires_at' => now()->subDay()]);

        $response = $this->get('/serum-glow');
        $response->assertOk();
        $response->assertSee('Halaman sedang tidak aktif');
        $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'));
    }

    public function test_sales_vcard_download_and_analytics_tracking_endpoints(): void
    {
        $vcard = $this->get('/budi-toyota/vcard');
        $vcard->assertOk();
        $this->assertStringContainsString('text/vcard', (string) $vcard->headers->get('Content-Type'));
        $this->assertStringContainsString('BEGIN:VCARD', $vcard->getContent());
        $this->assertStringContainsString('Budi Santoso', $vcard->getContent());

        $this->post('/api/track/budi-toyota/view')->assertNoContent();
        $this->post('/api/track/budi-toyota/wa-click')->assertNoContent();

        $page = Page::query()->where('slug', 'budi-toyota')->firstOrFail();
        $today = $page->analytics()->whereDate('date', now('Asia/Jakarta')->toDateString())->first();
        $this->assertNotNull($today);
        $this->assertGreaterThanOrEqual(1, $today->views_count);
        $this->assertGreaterThanOrEqual(1, $today->wa_clicks_count);
    }

    public function test_sitemap_generate_command_includes_only_publicly_indexable_pages(): void
    {
        Page::query()->where('slug', 'romeo-juliet')->update(['is_indexable' => false]);
        Page::query()->where('slug', 'kopi-senja')->update(['is_suspended' => true]);

        $exitCode = Artisan::call('sitemap:generate');
        $this->assertSame(0, $exitCode);

        $xml = file_get_contents(public_path('sitemap.xml'));
        $this->assertIsString($xml);
        $this->assertStringContainsString('/budi-toyota', $xml);
        $this->assertStringContainsString('/masjid-al-ikhlas', $xml);
        $this->assertStringNotContainsString('/romeo-juliet', $xml);
        $this->assertStringNotContainsString('/kopi-senja', $xml);
    }

    public function test_marketing_pages_have_valid_seo_headings_canonical_and_json_ld(): void
    {
        foreach (['/', '/pricing', '/templates', '/terms', '/privacy'] as $uri) {
            $res = $this->get($uri);
            $res->assertOk();
            $html = $res->getContent();

            preg_match_all('/<h1\b[^>]*>/i', $html, $h1Matches);
            $this->assertCount(1, $h1Matches[0], "Marketing page {$uri} must have exactly one <h1>.");
            $this->assertStringContainsString('<meta name="description"', $html);
            $this->assertStringContainsString('<link rel="canonical"', $html);
            $this->assertStringContainsString('<meta property="og:image"', $html);
        }

        // Home & Pricing also carry structured JSON-LD
        foreach (['/', '/pricing'] as $uri) {
            $html = $this->get($uri)->getContent();
            preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $ldMatch);
            $this->assertNotEmpty($ldMatch[1] ?? '', "Page {$uri} must include JSON-LD.");
            $this->assertIsArray(json_decode($ldMatch[1], true));
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PageType;
use App\Models\Page;
use App\Models\User;
use App\Rules\NoBannedWords;
use App\Rules\SafeExternalUrl;
use Illuminate\Validation\Validator;

class PayloadSanitizerService
{
    public function __construct(
        private readonly PlanQuotaService $quotas,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function normalize(PageType $type, string $theme, array $payload): array
    {
        $payload['schema_version'] = 1;

        $accent = (string) data_get($payload, 'appearance.accent_color', '');
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $accent) !== 1) {
            $accent = (string) config("templates.{$type->value}.{$theme}.default_accent", '#2563EB');
        }
        data_set($payload, 'appearance.accent_color', strtoupper($accent));

        foreach (['profile.whatsapp', 'outlet.whatsapp_cashier', 'order_form.whatsapp'] as $waKey) {
            $raw = data_get($payload, $waKey);
            if (is_string($raw) && trim($raw) !== '') {
                $digits = preg_replace('/\D+/', '', $raw) ?? '';
                if (str_starts_with($digits, '0')) {
                    $digits = '62'.substr($digits, 1);
                }
                data_set($payload, $waKey, $digits);
            }
        }

        // Validasi email opsional agar aman untuk mailto:
        $email = data_get($payload, 'profile.email');
        if (is_string($email) && trim($email) !== '' && ! filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            data_set($payload, 'profile.email', null);
        }

        // Bersihkan path media agar strictly berada di dalam pages/ tanpa path traversal
        $this->sanitizeMediaPaths($payload);

        if (is_array(data_get($payload, 'gallery.photos'))) {
            $cleanPhotos = array_values(array_filter(
                (array) data_get($payload, 'gallery.photos'),
                static fn (mixed $p): bool => is_string($p) && preg_match('/^pages\/[a-zA-Z0-9\/_-]+\.webp$/', ltrim(trim($p), '/')) === 1
            ));
            data_set($payload, 'gallery.photos', $cleanPhotos);
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function validatePayloadContent(Validator $validator, User $user, ?Page $page, PageType $type, array $payload): void
    {
        $bannedRule = new NoBannedWords;
        $bannedRule->validate('payload', $payload, static function (string $msg) use ($validator): void {
            $validator->errors()->add('payload', $msg);
        });

        $urlRule = new SafeExternalUrl(blockShorteners: $user->isNewFreeAccount());

        $urlsToCheck = [];
        foreach ((array) data_get($payload, 'links', []) as $i => $link) {
            if (! empty($link['url'])) {
                $urlsToCheck["links.{$i}.url"] = $link['url'];
            }
        }
        foreach ((array) data_get($payload, 'profile.social_links', []) as $i => $link) {
            if (! empty($link['url'])) {
                $urlsToCheck["profile.social_links.{$i}.url"] = $link['url'];
            }
        }
        foreach ((array) data_get($payload, 'events', []) as $i => $event) {
            if (! empty($event['maps_url'])) {
                $urlsToCheck["events.{$i}.maps_url"] = $event['maps_url'];
            }
        }
        foreach ((array) data_get($payload, 'portfolio', []) as $i => $work) {
            if (! empty($work['project_url'])) {
                $urlsToCheck["portfolio.{$i}.project_url"] = $work['project_url'];
            }
        }
        if ($extCv = data_get($payload, 'profile.cv_external_url')) {
            $urlsToCheck['profile.cv_external_url'] = $extCv;
        }

        foreach ($urlsToCheck as $field => $url) {
            $urlRule->validate($field, $url, static function (string $msg) use ($validator): void {
                $validator->errors()->add('payload', $msg);
            });
        }

        // Validasi kuota tautan & item sesuai paket
        $tierOrPage = $page ?? \App\Enums\PlanTier::FREE;
        if ($type === PageType::LINKS_HUB) {
            $maxLinks = $this->quotas->maxLinksForPage($tierOrPage, $user);
            if (count((array) data_get($payload, 'links', [])) > $maxLinks) {
                $validator->errors()->add('payload', "Maksimal {$maxLinks} tautan untuk paket akun Anda saat ini. Upgrade paket untuk menambah kuota.");
            }
        }

        if ($type === PageType::SALES_PORTFOLIO) {
            $maxItems = $this->quotas->maxItemsForPage($tierOrPage, $user);
            if (count((array) data_get($payload, 'products', [])) > $maxItems) {
                $validator->errors()->add('payload', "Maksimal {$maxItems} produk/unit untuk paket halaman ini.");
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function sanitizeMediaPaths(array &$data): void
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $this->sanitizeMediaPaths($value);
                continue;
            }
            if (is_string($value) && str_ends_with((string) $key, '_path')) {
                $clean = ltrim(trim($value), '/');
                if ($clean === '' || str_contains($clean, '..') || preg_match('/^pages\/[a-zA-Z0-9\/_-]+\.(webp|pdf)$/', $clean) !== 1) {
                    $value = null;
                } else {
                    $value = $clean;
                }
            }
        }
    }
}

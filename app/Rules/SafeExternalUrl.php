<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class SafeExternalUrl implements ValidationRule
{
    public function __construct(
        private readonly bool $blockShorteners = false,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail('Tautan tidak valid.');

            return;
        }

        $url = trim($value);
        if (strlen($url) > 500 || ! filter_var($url, FILTER_VALIDATE_URL)) {
            $fail('Format tautan harus berupa URL yang valid (diawali https:// atau http://).');

            return;
        }

        $parts = parse_url($url);
        $scheme = Str::lower((string) ($parts['scheme'] ?? ''));
        $host = Str::lower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            $fail('Tautan hanya diperbolehkan menggunakan protokol http:// atau https://.');

            return;
        }

        if (in_array($host, ['localhost', 'localhost.localdomain'], true) || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            $fail('Tautan tidak boleh mengarah ke alamat lokal.');

            return;
        }

        $hostWithoutBrackets = trim($host, '[]');
        if (filter_var($hostWithoutBrackets, FILTER_VALIDATE_IP)) {
            $isPublicIp = filter_var(
                $hostWithoutBrackets,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            );

            if ($isPublicIp === false) {
                $fail('Tautan tidak boleh mengarah ke alamat IP privat atau internal.');

                return;
            }
        }

        $blockedDomains = config('moderation.blocked_domains', []);
        foreach ($blockedDomains as $blocked) {
            if ($host === $blocked || str_ends_with($host, '.'.$blocked)) {
                $fail('Domain tautan tersebut tidak diizinkan oleh kebijakan keamanan slira.id.');

                return;
            }
        }

        if ($this->blockShorteners) {
            $shorteners = config('moderation.restricted_shorteners', []);
            foreach ($shorteners as $shortener) {
                if ($host === $shortener || str_ends_with($host, '.'.$shortener)) {
                    $fail('Akun gratis baru (< 7 hari) belum diperbolehkan memakai pemendek tautan anonim seperti '.$shortener.'. Gunakan tautan langsung.');

                    return;
                }
            }
        }
    }
}

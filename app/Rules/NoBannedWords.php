<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoBannedWords implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $text = $this->flattenToText($value);
        if ($text === '') {
            return;
        }

        $normalized = mb_strtolower($text);
        $bannedWords = config('moderation.banned_words', []);

        foreach ($bannedWords as $word) {
            $pattern = '/\b'.preg_quote(mb_strtolower((string) $word), '/').'\b/u';
            if (preg_match($pattern, $normalized) === 1) {
                $fail('Konten mengandung kata yang melanggar kebijakan anti-spam slira.id.');

                return;
            }
        }
    }

    private function flattenToText(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_array($value)) {
            $pieces = [];
            array_walk_recursive($value, static function (mixed $item) use (&$pieces): void {
                if (is_string($item) && $item !== '') {
                    $pieces[] = $item;
                }
            });

            return implode(' ', $pieces);
        }

        return '';
    }
}

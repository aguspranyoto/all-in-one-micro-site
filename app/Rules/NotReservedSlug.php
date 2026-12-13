<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NotReservedSlug implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Slug harus berupa teks yang valid.');

            return;
        }

        $normalized = Str::lower(trim($value));

        if (strlen($normalized) < 3 || strlen($normalized) > 60) {
            $fail('Slug harus terdiri dari 3 hingga 60 karakter.');

            return;
        }

        if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $normalized)) {
            $fail('Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung tunggal (tanpa spasi atau titik).');

            return;
        }

        $reserved = config('reserved_slugs', []);
        if (in_array($normalized, $reserved, true)) {
            $fail('Slug tersebut dicadangkan oleh sistem slira.id dan tidak dapat digunakan.');
        }
    }
}

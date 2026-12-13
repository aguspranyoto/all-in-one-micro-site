<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PageType;
use App\Rules\NoBannedWords;
use App\Rules\NotReservedSlug;
use App\Services\PayloadSanitizerService;
use App\Services\PlanQuotaService;
use App\Services\TemplateRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->is_suspended;
    }

    protected function prepareForValidation(): void
    {
        $payload = $this->input('payload');
        if (is_string($payload)) {
            $decoded = json_decode($payload, true);
            $payload = is_array($decoded) ? $decoded : [];
        }

        $this->merge([
            'slug' => Str::lower(trim((string) $this->input('slug', ''))),
            'is_active' => $this->boolean('is_active', true),
            'is_indexable' => $this->boolean('is_indexable', true),
            'payload' => is_array($payload) ? $payload : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', new NotReservedSlug, new NoBannedWords, 'unique:pages,slug'],
            'type' => ['required', 'string', Rule::in(array_map(static fn (PageType $t): string => $t->value, PageType::cases()))],
            'theme' => ['required', 'string', 'max:64'],
            'title' => ['required', 'string', 'min:3', 'max:160', new NoBannedWords],
            'meta_description' => ['nullable', 'string', 'max:320', new NoBannedWords],
            'og_image' => ['nullable', 'string', 'max:255', 'regex:/^pages\/[a-zA-Z0-9\/_-]+\.webp$/'],
            'payload' => ['required', 'array'],
            'is_active' => ['boolean'],
            'is_indexable' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $type = PageType::tryFrom((string) $this->input('type', ''));
                $theme = (string) $this->input('theme', '');
                $user = $this->user();

                if (! $type || ! $user) {
                    return;
                }

                $registry = app(TemplateRegistry::class);
                if (! $registry->exists($type, $theme)) {
                    $validator->errors()->add('theme', 'Template tidak valid untuk kategori halaman ini.');

                    return;
                }

                $quotas = app(PlanQuotaService::class);
                if (! $quotas->canUseTheme($user, null, $type, $theme)) {
                    $validator->errors()->add('theme', 'Template ini khusus paket berbayar. Pilih template gratis terlebih dahulu lalu upgrade di menu Billing.');
                }

                if ($this->boolean('is_active') && ! $quotas->canCreateActivePage($user)) {
                    $validator->errors()->add('is_active', 'Kuota halaman aktif Anda sudah penuh. Simpan sebagai draf atau upgrade ke paket Pro.');
                }

                app(PayloadSanitizerService::class)->validatePayloadContent(
                    $validator,
                    $user,
                    null,
                    $type,
                    (array) $this->input('payload', [])
                );
            },
        ];
    }
}

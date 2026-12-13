<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PageType;
use App\Models\Page;
use App\Rules\NoBannedWords;
use App\Rules\NotReservedSlug;
use App\Services\PayloadSanitizerService;
use App\Services\PlanQuotaService;
use App\Services\TemplateRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Page|null $page */
        $page = $this->route('page');

        return $page !== null && $this->user()?->can('update', $page) === true;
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
        /** @var Page $page */
        $page = $this->route('page');

        return [
            'slug' => ['required', 'string', new NotReservedSlug, new NoBannedWords, Rule::unique('pages', 'slug')->ignore($page->id)],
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
                /** @var Page $page */
                $page = $this->route('page');
                $user = $this->user();
                $theme = (string) $this->input('theme', '');

                if (! $user) {
                    return;
                }

                $registry = app(TemplateRegistry::class);
                if (! $registry->exists($page->type, $theme)) {
                    $validator->errors()->add('theme', 'Template tidak valid untuk kategori halaman ini.');

                    return;
                }

                $quotas = app(PlanQuotaService::class);
                if (! $quotas->canUseTheme($user, $page, $page->type, $theme)) {
                    $validator->errors()->add('theme', 'Template premium membutuhkan paket Pay-Per-Event, Pro, atau Kredit Reseller.');
                }

                app(PayloadSanitizerService::class)->validatePayloadContent(
                    $validator,
                    $user,
                    $page,
                    $page->type,
                    (array) $this->input('payload', [])
                );
            },
        ];
    }
}

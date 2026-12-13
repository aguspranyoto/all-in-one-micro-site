<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PageType;
use Illuminate\Support\Facades\View;

class TemplateRegistry
{
    /**
     * @return array<string, array<string, array<string, mixed>>>
     */
    public function all(): array
    {
        return (array) config('templates', []);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function forType(PageType $type): array
    {
        return (array) config("templates.{$type->value}", []);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(PageType $type, string $theme): ?array
    {
        $templates = $this->forType($type);

        return $templates[$theme] ?? null;
    }

    public function exists(PageType $type, string $theme): bool
    {
        return $this->find($type, $theme) !== null;
    }

    public function isPremium(PageType $type, string $theme): bool
    {
        return ($this->find($type, $theme)['tier'] ?? 'free') === 'premium';
    }

    public function resolveViewName(PageType $type, string $theme): string
    {
        $candidate = "templates.{$type->value}.{$theme}";
        if (View::exists($candidate)) {
            return $candidate;
        }

        return "templates.{$type->value}.{$type->defaultTheme()}";
    }

    public function count(): int
    {
        return collect($this->all())->sum(static fn (array $themes): int => count($themes));
    }
}

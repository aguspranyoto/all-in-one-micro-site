<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PageType;
use App\Enums\PlanTier;
use App\Models\Page;
use App\Models\User;

class PlanQuotaService
{
    /**
     * @return array<string, mixed>
     */
    public function tierConfig(PlanTier $tier): array
    {
        return (array) config("plans.tiers.{$tier->value}", config('plans.tiers.free'));
    }

    public function maxPhotosForPage(?Page $page, User $user): int
    {
        if ($user->isAdmin()) {
            return 50;
        }

        $tier = $page?->plan_tier ?? PlanTier::FREE;

        return (int) ($this->tierConfig($tier)['max_photos'] ?? 3);
    }

    public function maxLinksForPage(Page|PlanTier $pageOrTier, User $user): int
    {
        if ($user->isAdmin()) {
            return 50;
        }

        $tier = $pageOrTier instanceof Page ? $pageOrTier->plan_tier : $pageOrTier;
        $cfg = $this->tierConfig($tier);

        if ($tier === PlanTier::FREE && $user->isNewFreeAccount()) {
            return (int) ($cfg['max_links_new_account'] ?? 4);
        }

        return (int) ($cfg['max_links'] ?? 8);
    }

    public function maxItemsForPage(Page|PlanTier $pageOrTier, User $user): int
    {
        if ($user->isAdmin()) {
            return 100;
        }

        $tier = $pageOrTier instanceof Page ? $pageOrTier->plan_tier : $pageOrTier;

        return (int) ($this->tierConfig($tier)['max_items'] ?? 4);
    }

    public function canCreateActivePage(User $user): bool
    {
        if ($user->isAdmin() || $user->isReseller()) {
            return true;
        }

        $hasPro = $user->pages()
            ->whereIn('plan_tier', [PlanTier::PRO_MONTHLY->value, PlanTier::PRO_YEARLY->value])
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();

        $limit = $hasPro ? 5 : 3;
        $activeCount = $user->pages()->where('is_active', true)->count();

        return $activeCount < $limit;
    }

    public function canUseTheme(User $user, ?Page $page, PageType $type, string $theme): bool
    {
        if ($user->isAdmin() || $user->isReseller()) {
            return true;
        }

        $isPremium = (config("templates.{$type->value}.{$theme}.tier") ?? 'free') === 'premium';
        if (! $isPremium) {
            return true;
        }

        if ($page && $page->plan_tier->isPaid() && ! $page->isExpired()) {
            return true;
        }

        return $user->pages()
            ->whereIn('plan_tier', [PlanTier::PRO_MONTHLY->value, PlanTier::PRO_YEARLY->value])
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();
    }
}

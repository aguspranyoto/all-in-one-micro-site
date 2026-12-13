<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PageType;
use App\Enums\PlanTier;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

#[Fillable([
    'user_id',
    'slug',
    'type',
    'theme',
    'plan_tier',
    'title',
    'meta_description',
    'og_image',
    'payload',
    'is_active',
    'is_indexable',
    'is_suspended',
    'expires_at',
])]
class Page extends Model implements Sitemapable
{
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PageType::class,
            'plan_tier' => PlanTier::class,
            'payload' => 'array',
            'is_active' => 'boolean',
            'is_indexable' => 'boolean',
            'is_suspended' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(PageAnalytic::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(PageSubmission::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(PageMedia::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopePubliclyIndexable(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('is_suspended', false)
            ->where('is_indexable', true)
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function scopeActivePublic(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('is_suspended', false)
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isPubliclyAccessible(): bool
    {
        return $this->is_active && ! $this->is_suspended && ! $this->isExpired();
    }

    public function shouldBeIndexed(): bool
    {
        return $this->isPubliclyAccessible() && $this->is_indexable;
    }

    public function showsWatermark(): bool
    {
        return ($this->plan_tier ?? PlanTier::FREE)->showsWatermark();
    }

    public function publicUrl(): string
    {
        return url('/'.$this->slug);
    }

    public function ogImageUrl(): string
    {
        $candidate = $this->og_image
            ?? data_get($this->payload, 'profile.avatar_path')
            ?? data_get($this->payload, 'profile.logo_path')
            ?? data_get($this->payload, 'cover.cover_image_path')
            ?? data_get($this->payload, 'outlet.logo_path')
            ?? data_get($this->payload, 'hero.hero_image_path');

        if (is_string($candidate) && $candidate !== '') {
            if (str_starts_with($candidate, 'http://') || str_starts_with($candidate, 'https://')) {
                return $candidate;
            }

            if (Storage::disk('public')->exists($candidate)) {
                return asset('storage/'.ltrim($candidate, '/'));
            }
        }

        return asset('images/og-default-slira.jpg');
    }

    public function accentColor(): string
    {
        $accent = (string) data_get($this->payload, 'appearance.accent_color', '');
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $accent) === 1) {
            return $accent;
        }

        $typeKey = $this->type?->value ?? 'links_hub';

        return (string) config("templates.{$typeKey}.{$this->theme}.default_accent", '#0F766E');
    }

    public function toSitemapTag(): Url|string|array
    {
        return Url::create($this->publicUrl())
            ->setLastModificationDate($this->updated_at ?? now())
            ->setPriority(0.7);
    }
}

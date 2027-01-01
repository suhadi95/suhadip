<?php

namespace App\Models;

use App\Enums\SocialMediaPlatform;
use App\Support\SafeUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialMediaAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'platform',
        'label',
        'url',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'platform' => SocialMediaPlatform::class,
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $account): void {
            if ($account->platform === SocialMediaPlatform::Other) {
                if (blank($account->icon)) {
                    $account->icon = 'globe';
                }

                return;
            }

            if ($account->platform instanceof SocialMediaPlatform) {
                $account->icon = $account->platform->defaultIcon();
            }
        });
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function resolvedIcon(): string
    {
        if ($this->platform === SocialMediaPlatform::Other && filled($this->icon)) {
            return (string) $this->icon;
        }

        return $this->platform?->defaultIcon() ?? 'globe';
    }

    public function safeUrl(): ?string
    {
        return SafeUrl::httpUrl($this->url);
    }
}

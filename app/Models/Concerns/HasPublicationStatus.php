<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use App\Services\AcademicStatsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

trait HasPublicationStatus
{
    protected static function bootHasPublicationStatus(): void
    {
        $invalidate = static function (Model $model): void {
            Cache::forget('public.sitemap.xml');

            $profileId = $model->getAttribute('profile_id');
            if ($profileId !== null) {
                AcademicStatsService::forgetForProfile((int) $profileId);
            }

            if ($model->wasChanged('profile_id')) {
                $originalProfileId = $model->getOriginal('profile_id');
                if ($originalProfileId !== null) {
                    AcademicStatsService::forgetForProfile((int) $originalProfileId);
                }
            }
        };

        static::saved($invalidate);
        static::deleted($invalidate);
    }

    protected function initializeHasPublicationStatus(): void
    {
        $this->mergeCasts([
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ]);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where($this->qualifyColumn('status'), ContentStatus::Published->value)
            ->whereNotNull($this->qualifyColumn('published_at'))
            ->where($this->qualifyColumn('published_at'), '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === ContentStatus::Published
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(now());
    }
}

<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use Illuminate\Support\Facades\Cache;

class AcademicStatsService
{
    public const CACHE_TTL_MINUTES = 15;

    /**
     * Build the 8 factual academic activity statistics for the primary profile homepage.
     *
     * @return array<int, array{key: string, count: int, route: string, params: array<string, mixed>}>
     */
    public function forHome(?Profile $profile): array
    {
        if (! $profile) {
            return [];
        }

        $profileId = (int) $profile->getKey();

        return Cache::remember(
            self::cacheKey($profileId),
            now()->addMinutes(self::CACHE_TTL_MINUTES),
            static function () use ($profileId): array {
                return [
                    [
                        'key' => 'publications',
                        'count' => Publication::published()->where('profile_id', $profileId)->count(),
                        'route' => 'publications.index',
                        'params' => [],
                    ],
                    [
                        'key' => 'researches',
                        'count' => Research::published()->where('profile_id', $profileId)->count(),
                        'route' => 'tridarma.research.index',
                        'params' => [],
                    ],
                    [
                        'key' => 'community_services',
                        'count' => CommunityService::published()->where('profile_id', $profileId)->count(),
                        'route' => 'tridarma.service.index',
                        'params' => [],
                    ],
                    [
                        'key' => 'awarded_grants',
                        'count' => FundingGrant::published()->awarded()->where('profile_id', $profileId)->count(),
                        'route' => 'tridarma.grants.index',
                        'params' => ['grant_status' => 'awarded'],
                    ],
                    [
                        'key' => 'courses',
                        'count' => Course::published()->where('profile_id', $profileId)->count(),
                        'route' => 'tridarma.teaching',
                        'params' => [],
                    ],
                    [
                        'key' => 'intellectual_properties',
                        'count' => IntellectualProperty::published()->where('profile_id', $profileId)->count(),
                        'route' => 'professional.hki',
                        'params' => [],
                    ],
                    [
                        'key' => 'digital_works',
                        'count' => DigitalProject::publiclyListed()->where('profile_id', $profileId)->count(),
                        'route' => 'digital-works.index',
                        'params' => [],
                    ],
                    [
                        'key' => 'certifications',
                        'count' => Certification::published()->where('profile_id', $profileId)->count(),
                        'route' => 'professional.certifications',
                        'params' => [],
                    ],
                ];
            }
        );
    }

    public static function cacheKey(int $profileId): string
    {
        return "public.academic_stats.profile.{$profileId}";
    }

    public static function forgetForProfile(?int $profileId): void
    {
        if ($profileId !== null && $profileId > 0) {
            Cache::forget(self::cacheKey($profileId));
        }
    }
}

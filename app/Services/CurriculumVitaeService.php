<?php

namespace App\Services;

use App\Models\AcademicPosition;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\EditorialExperience;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SocialLink;
use App\Models\TeachingActivity;
use App\Support\SafeUrl;

class CurriculumVitaeService
{
    public const MODE_FULL = 'full';

    public const MODE_BRIEF = 'brief';

    /**
     * @var array<string, int>
     */
    public const BRIEF_LIMITS = [
        'expertises' => 8,
        'educations' => 5,
        'academic_positions' => 3,
        'experiences' => 5,
        'editorial_experiences' => 4,
        'teaching' => 6,
        'researches' => 5,
        'community_services' => 5,
        'publications' => 8,
        'funding_grants' => 5,
        'intellectual_properties' => 5,
        'certifications' => 4,
        'awards' => 4,
    ];

    public function __construct(
        private readonly PublicSiteContext $siteContext,
        private readonly AcademicStatsService $statsService,
    ) {}

    public function resolveMode(?string $requestedMode = null): string
    {
        if (in_array($requestedMode, [self::MODE_BRIEF, self::MODE_FULL], true)) {
            return $requestedMode;
        }

        $defaultFromSettings = $this->siteContext->settings()?->default_cv_mode;

        if (in_array($defaultFromSettings, [self::MODE_BRIEF, self::MODE_FULL], true)) {
            return $defaultFromSettings;
        }

        return self::MODE_FULL;
    }

    /**
     * Assemble published, non-private academic and professional data for the public CV.
     *
     * @return array<string, mixed>
     */
    public function build(string $mode = self::MODE_FULL): array
    {
        $resolvedMode = in_array($mode, [self::MODE_BRIEF, self::MODE_FULL], true)
            ? $mode
            : self::MODE_FULL;
        $isBrief = $resolvedMode === self::MODE_BRIEF;

        $profile = $this->siteContext->primaryProfile();
        $settings = $this->siteContext->settings();

        if (! $profile) {
            return [
                'cvMode' => $resolvedMode,
                'isBriefCv' => $isBrief,
                'profile' => null,
                'settings' => $settings,
                'academicStats' => [],
                'hasAcademicStats' => false,
                'expertises' => collect(),
                'educations' => collect(),
                'academicPositions' => collect(),
                'experiences' => collect(),
                'editorialExperiences' => collect(),
                'courses' => collect(),
                'teachingActivities' => collect(),
                'researches' => collect(),
                'communityServices' => collect(),
                'publications' => collect(),
                'fundingGrants' => collect(),
                'intellectualProperties' => collect(),
                'certifications' => collect(),
                'awards' => collect(),
                'academicLinks' => collect(),
                'socialMediaAccounts' => collect(),
            ];
        }

        $profileId = $profile->id;

        $academicLinks = SocialLink::visible()
            ->withTranslationsForLocale()
            ->where(fn ($query) => $query->where('profile_id', $profileId)->orWhereNull('profile_id'))
            ->get()
            ->filter(fn (SocialLink $link): bool => SafeUrl::httpUrl($link->url) !== null)
            ->values();

        $teachingActivities = TeachingActivity::published()
            ->withTranslationsForLocale()
            ->where('profile_id', $profileId)
            ->with(['course' => fn ($q) => $q->withTranslationsForLocale()])
            ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['teaching']))
            ->orderByDesc('academic_year')
            ->orderBy('semester')
            ->get();

        // Anti-duplication: Course is only shown when no published TeachingActivity exists for the profile.
        $courses = $teachingActivities->isEmpty()
            ? Course::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['teaching']))
                ->orderBy('name')
                ->get()
            : collect();

        $academicStats = $this->statsService->forHome($profile);
        $hasAcademicStats = collect($academicStats)->contains(fn (array $item): bool => $item['count'] > 0);

        return [
            'cvMode' => $resolvedMode,
            'isBriefCv' => $isBrief,
            'profile' => $profile,
            'settings' => $settings,
            'academicStats' => $academicStats,
            'hasAcademicStats' => $hasAcademicStats,
            'expertises' => Expertise::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->when($isBrief, fn ($q) => $q->limit(self::BRIEF_LIMITS['expertises']))
                ->get(),
            'educations' => Education::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderByDesc('start_year')
                ->when($isBrief, fn ($q) => $q->limit(self::BRIEF_LIMITS['educations']))
                ->get(),
            'academicPositions' => AcademicPosition::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderByDesc('tmt_date')
                ->when($isBrief, fn ($q) => $q->limit(self::BRIEF_LIMITS['academic_positions']))
                ->get(),
            'experiences' => Experience::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['experiences']))
                ->orderBy('sort_order')
                ->orderByDesc('start_date')
                ->get(),
            'editorialExperiences' => EditorialExperience::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['editorial_experiences']))
                ->orderByDesc('is_current')
                ->orderByDesc('start_year')
                ->get(),
            'courses' => $courses,
            'teachingActivities' => $teachingActivities,
            'researches' => Research::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['researches']))
                ->orderByDesc('start_year')
                ->get(),
            'communityServices' => CommunityService::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['community_services']))
                ->orderByDesc('start_year')
                ->get(),
            'publications' => Publication::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->with('authors')
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['publications']))
                ->orderByDesc('publication_year')
                ->orderByDesc('publication_date')
                ->get(),
            'fundingGrants' => FundingGrant::published()
                ->awarded()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['funding_grants']))
                ->orderByDesc('award_year')
                ->get(),
            'intellectualProperties' => IntellectualProperty::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['intellectual_properties']))
                ->orderByDesc('grant_date')
                ->orderByDesc('application_date')
                ->get(),
            'certifications' => Certification::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['certifications']))
                ->orderByDesc('issue_date')
                ->get(),
            'awards' => Award::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->when($isBrief, fn ($q) => $q->orderByDesc('featured_in_brief_cv')->limit(self::BRIEF_LIMITS['awards']))
                ->orderByDesc('award_year')
                ->get(),
            'academicLinks' => $academicLinks,
            'socialMediaAccounts' => $this->siteContext->socialMediaAccounts(),
        ];
    }
}

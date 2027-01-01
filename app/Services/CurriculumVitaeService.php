<?php

namespace App\Services;

use App\Enums\GrantStatus;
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
use Illuminate\Support\Collection;

class CurriculumVitaeService
{
    public function __construct(
        private readonly PublicSiteContext $siteContext,
    ) {}

    /**
     * Assemble all published, non-private academic and professional data for the public CV.
     *
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $profile = $this->siteContext->primaryProfile();
        $settings = $this->siteContext->settings();

        if (! $profile) {
            return [
                'profile' => null,
                'settings' => $settings,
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

        return [
            'profile' => $profile,
            'settings' => $settings,
            'expertises' => Expertise::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'educations' => Education::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderByDesc('start_year')
                ->get(),
            'academicPositions' => AcademicPosition::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderByDesc('tmt_date')
                ->get(),
            'experiences' => Experience::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('sort_order')
                ->orderByDesc('start_date')
                ->get(),
            'editorialExperiences' => EditorialExperience::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('is_current')
                ->orderByDesc('start_year')
                ->get(),
            'courses' => Course::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderBy('name')
                ->get(),
            'teachingActivities' => TeachingActivity::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->with('course:id,code,name')
                ->orderByDesc('academic_year')
                ->orderBy('semester')
                ->get(),
            'researches' => Research::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('start_year')
                ->get(),
            'communityServices' => CommunityService::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('start_year')
                ->get(),
            'publications' => Publication::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->with('authors')
                ->orderByDesc('publication_year')
                ->orderByDesc('publication_date')
                ->get(),
            'fundingGrants' => FundingGrant::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->whereIn('grant_status', [
                    GrantStatus::Awarded->value,
                    GrantStatus::Completed->value,
                ])
                ->orderByDesc('award_year')
                ->get(),
            'intellectualProperties' => IntellectualProperty::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('grant_date')
                ->orderByDesc('application_date')
                ->get(),
            'certifications' => Certification::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('issue_date')
                ->get(),
            'awards' => Award::published()
                ->withTranslationsForLocale()
                ->where('profile_id', $profileId)
                ->orderByDesc('award_year')
                ->get(),
            'academicLinks' => $academicLinks,
            'socialMediaAccounts' => $this->siteContext->socialMediaAccounts(),
        ];
    }
}

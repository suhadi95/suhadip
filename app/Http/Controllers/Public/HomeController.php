<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\EditorialExperience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SocialLink;
use App\Services\AcademicStatsService;
use App\Services\PublicSiteContext;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicSiteContext $context, AcademicStatsService $statsService): View
    {
        $profile = $context->primaryProfile();
        $showStatistics = $context->settings()?->show_home_statistics ?? true;
        $academicStats = $showStatistics ? $statsService->forHome($profile) : [];
        $hasAcademicStats = collect($academicStats)->contains(fn (array $item): bool => $item['count'] > 0);

        $expertises = Expertise::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $tridarmaCounts = [
            'courses' => Course::published()->count(),
            'researches' => Research::published()->count(),
            'community_services' => CommunityService::published()->count(),
            'awarded_grants' => FundingGrant::published()->awarded()->count(),
        ];

        $featuredPublications = Publication::published()
            ->withTranslationsForLocale()
            ->with('authors')
            ->orderByDesc('featured')
            ->orderByDesc('publication_year')
            ->limit(4)
            ->get();

        $featuredResearches = Research::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $featuredServices = CommunityService::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(2)
            ->get();

        $featuredGrants = FundingGrant::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(3)
            ->get();

        $editorialExperiences = EditorialExperience::published()
            ->withTranslationsForLocale()
            ->orderByDesc('is_current')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $intellectualProperties = IntellectualProperty::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('grant_date')
            ->limit(3)
            ->get();

        $certifications = Certification::published()
            ->withTranslationsForLocale()
            ->orderByDesc('issue_date')
            ->limit(3)
            ->get();

        $awards = Award::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(2)
            ->get();

        $digitalProjects = DigitalProject::publiclyListed()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('release_year')
            ->limit(3)
            ->get();

        $articles = Article::published()
            ->withTranslationsForLocale()
            ->with(['category' => fn ($q) => $q->withTranslationsForLocale()])
            ->orderByDesc('featured')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $contactLinks = SocialLink::visible()
            ->where('show_in_contact', true)
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'profile',
            'academicStats',
            'hasAcademicStats',
            'expertises',
            'tridarmaCounts',
            'featuredPublications',
            'featuredResearches',
            'featuredServices',
            'featuredGrants',
            'editorialExperiences',
            'intellectualProperties',
            'certifications',
            'awards',
            'digitalProjects',
            'articles',
            'contactLinks',
        ));
    }
}

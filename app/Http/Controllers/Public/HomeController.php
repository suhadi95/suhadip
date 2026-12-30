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
use App\Services\PublicSiteContext;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();

        $expertises = Expertise::published()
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
            ->with('authors')
            ->orderByDesc('featured')
            ->orderByDesc('publication_year')
            ->limit(4)
            ->get();

        $featuredResearches = Research::published()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $featuredServices = CommunityService::published()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(2)
            ->get();

        $featuredGrants = FundingGrant::published()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(3)
            ->get();

        $editorialExperiences = EditorialExperience::published()
            ->orderByDesc('is_current')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $intellectualProperties = IntellectualProperty::published()
            ->orderByDesc('featured')
            ->orderByDesc('grant_date')
            ->limit(3)
            ->get();

        $certifications = Certification::published()
            ->orderByDesc('issue_date')
            ->limit(3)
            ->get();

        $awards = Award::published()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(2)
            ->get();

        $digitalProjects = DigitalProject::publiclyListed()
            ->orderByDesc('featured')
            ->orderByDesc('release_year')
            ->limit(3)
            ->get();

        $articles = Article::published()
            ->with('category')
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

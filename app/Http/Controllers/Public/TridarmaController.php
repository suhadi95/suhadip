<?php

namespace App\Http\Controllers\Public;

use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\FundingGrant;
use App\Models\Research;
use App\Models\TeachingActivity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TridarmaController extends Controller
{
    public function index(): View
    {
        $counts = [
            'courses' => Course::published()->count(),
            'teachings' => TeachingActivity::published()->count(),
            'researches' => Research::published()->count(),
            'services' => CommunityService::published()->count(),
            'grants_awarded' => FundingGrant::published()->awarded()->count(),
            'grants_proposal' => FundingGrant::published()->proposal()->count(),
        ];

        $latestResearches = Research::published()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $latestServices = CommunityService::published()
            ->orderByDesc('featured')
            ->orderByDesc('start_year')
            ->limit(3)
            ->get();

        $latestGrants = FundingGrant::published()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(3)
            ->get();

        return view('public.tridarma.index', compact(
            'counts',
            'latestResearches',
            'latestServices',
            'latestGrants',
        ));
    }

    public function teaching(): View
    {
        $courses = Course::published()
            ->orderBy('name')
            ->get();

        $activities = TeachingActivity::published()
            ->with('course')
            ->orderByDesc('academic_year')
            ->orderBy('course_title')
            ->paginate(12);

        return view('public.tridarma.teaching', compact('courses', 'activities'));
    }

    public function researchIndex(): View
    {
        $researches = Research::published()
            ->withCount('members')
            ->orderByDesc('start_year')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('public.tridarma.research-index', compact('researches'));
    }

    public function researchShow(string $slug): View
    {
        $research = Research::published()
            ->where('slug', $slug)
            ->with([
                'members',
                'fundingGrants' => fn ($q) => $q->published()->orderByDesc('award_year'),
            ])
            ->firstOrFail();

        return view('public.tridarma.research-show', compact('research'));
    }

    public function serviceIndex(): View
    {
        $services = CommunityService::published()
            ->withCount('members')
            ->orderByDesc('start_year')
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('public.tridarma.service-index', compact('services'));
    }

    public function serviceShow(string $slug): View
    {
        $service = CommunityService::published()
            ->where('slug', $slug)
            ->with([
                'members',
                'fundingGrants' => fn ($q) => $q->published()->orderByDesc('award_year'),
            ])
            ->firstOrFail();

        return view('public.tridarma.service-show', compact('service'));
    }

    public function grantsIndex(Request $request): View
    {
        $grantType = $request->string('grant_type')->toString();
        $year = $request->integer('year') ?: null;
        $agency = trim($request->string('funding_agency')->toString());
        $grantStatus = $request->string('grant_status')->toString();

        $grants = FundingGrant::published()
            ->when($grantType !== '', fn ($q) => $q->where('grant_type', $grantType))
            ->when($year !== null, fn ($q) => $q->where('award_year', $year))
            ->when($agency !== '', fn ($q) => $q->where('funding_agency', 'like', "%{$agency}%"))
            ->when($grantStatus !== '', fn ($q) => $q->where('grant_status', $grantStatus))
            ->orderByDesc('award_year')
            ->orderByDesc('published_at')
            ->paginate(10)
            ->withQueryString();

        $availableYears = FundingGrant::published()
            ->whereNotNull('award_year')
            ->distinct()
            ->orderByDesc('award_year')
            ->pluck('award_year');

        $grantTypes = GrantType::cases();
        $grantStatuses = GrantStatus::cases();

        return view('public.tridarma.grants-index', compact(
            'grants',
            'availableYears',
            'grantTypes',
            'grantStatuses',
            'grantType',
            'year',
            'agency',
            'grantStatus',
        ));
    }

    public function grantShow(string $slug): View
    {
        $grant = FundingGrant::published()
            ->where('slug', $slug)
            ->with([
                'research' => fn ($q) => $q->published(),
                'communityService' => fn ($q) => $q->published(),
            ])
            ->firstOrFail();

        return view('public.tridarma.grant-show', compact('grant'));
    }
}

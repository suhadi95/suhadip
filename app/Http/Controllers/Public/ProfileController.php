<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AcademicPosition;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\SocialMediaAccount;
use App\Services\PublicSiteContext;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();

        $educations = Education::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('start_year')
            ->limit(4)
            ->get();

        $experiences = Experience::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->limit(4)
            ->get();

        $positions = AcademicPosition::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('tmt_date')
            ->limit(4)
            ->get();

        $expertises = Expertise::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $socialMediaAccounts = SocialMediaAccount::active()
            ->when(
                $profile,
                fn ($q) => $q->where(fn ($sub) => $sub->where('profile_id', $profile->id)->orWhereNull('profile_id')),
                fn ($q) => $q->whereNull('profile_id'),
            )
            ->get()
            ->filter(fn (SocialMediaAccount $account): bool => $account->safeUrl() !== null)
            ->values();

        return view('public.profile.index', compact(
            'profile',
            'educations',
            'experiences',
            'positions',
            'expertises',
            'socialMediaAccounts',
        ));
    }

    public function educations(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();
        $educations = Education::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('start_year')
            ->get();

        return view('public.profile.educations', compact('profile', 'educations'));
    }

    public function experiences(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();
        $experiences = Experience::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        return view('public.profile.experiences', compact('profile', 'experiences'));
    }

    public function positions(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();
        $positions = AcademicPosition::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderByDesc('tmt_date')
            ->get();

        return view('public.profile.positions', compact('profile', 'positions'));
    }

    public function expertises(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();
        $expertises = Expertise::published()
            ->withTranslationsForLocale()
            ->when($profile, fn ($q) => $q->where('profile_id', $profile->id))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.profile.expertises', compact('profile', 'expertises'));
    }
}

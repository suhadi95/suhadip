<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Services\PublicSiteContext;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(PublicSiteContext $context): View
    {
        $profile = $context->primaryProfile();
        $settings = $context->settings();

        $contactLinks = SocialLink::visible()
            ->withTranslationsForLocale()
            ->where('show_in_contact', true)
            ->get();

        return view('public.contact', compact('profile', 'settings', 'contactLinks'));
    }
}

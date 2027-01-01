<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicSiteContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvController extends Controller
{
    public function __invoke(Request $request, PublicSiteContext $context): StreamedResponse|Response
    {
        $supported = config('localization.supported_locales', ['id', 'en']);
        $defaultLocale = config('localization.default_locale', 'id');
        $requestedLocale = $request->query('locale');
        $locale = is_string($requestedLocale) && in_array($requestedLocale, $supported, true)
            ? $requestedLocale
            : $defaultLocale;

        app()->setLocale($locale);

        $profile = $context->primaryProfile();
        $path = $profile?->public_cv_path;

        if (blank($path) || ! Storage::disk('public')->exists($path)) {
            return response()->view('public.cv-unavailable', ['profile' => $profile], 404);
        }

        $filename = 'CV-'.($profile?->slug ?: 'akademik').'.pdf';

        return Storage::disk('public')->download($path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}

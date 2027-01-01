<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetPublicLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('localization.supported_locales', ['id', 'en']);
        $default = config('localization.default_locale', 'id');

        $routeLocale = $request->route('locale');
        $locale = is_string($routeLocale) && in_array($routeLocale, $supported, true)
            ? $routeLocale
            : $default;

        app()->setLocale($locale);
        Carbon::setLocale(config("localization.locales.{$locale}.carbon_locale", $locale));
        URL::defaults(['locale' => $locale]);

        if ($request->route()?->hasParameter('locale')) {
            $request->route()->forgetParameter('locale');
        }

        return $next($request);
    }
}

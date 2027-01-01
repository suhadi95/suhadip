<?php

namespace App\Http\Middleware;

use App\Enums\PortfolioVisibility;
use App\Models\DigitalProject;
use App\Models\SlugRedirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleSlugRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $rawPath = '/'.ltrim($request->path(), '/');

        if ($rawPath === '/' || str_starts_with($rawPath, '/admin') || str_starts_with($rawPath, '/livewire')) {
            return $next($request);
        }

        $supported = config('localization.supported_locales', ['id', 'en']);
        $defaultLocale = config('localization.default_locale', 'id');
        $targetLocale = $defaultLocale;
        $lookupPath = $rawPath;

        if (preg_match('#^/('.implode('|', $supported).')(/.*)?$#', $rawPath, $matches) === 1) {
            $targetLocale = $matches[1];
            $lookupPath = $matches[2] ?? '/';
        }

        $redirect = SlugRedirect::query()
            ->with('redirectable')
            ->whereIn('old_path', array_values(array_unique([$rawPath, $lookupPath])))
            ->first();

        if (! $redirect || $redirect->new_path === $lookupPath) {
            return $next($request);
        }

        $target = $redirect->redirectable;

        if (! $target || ! method_exists($target, 'isPublished') || ! $target->isPublished()) {
            return $next($request);
        }

        if ($target instanceof DigitalProject && $target->portfolio_visibility === PortfolioVisibility::Private) {
            return $next($request);
        }

        $newPath = $redirect->new_path;
        if (! preg_match('#^/('.implode('|', $supported).')(/|$)#', $newPath)) {
            $newPath = '/'.$targetLocale.$newPath;
        }

        return redirect()->to($newPath, $redirect->status_code ?: 301);
    }
}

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

        $path = '/'.ltrim($request->path(), '/');

        if ($path === '/' || str_starts_with($path, '/admin') || str_starts_with($path, '/livewire')) {
            return $next($request);
        }

        $redirect = SlugRedirect::query()
            ->with('redirectable')
            ->where('old_path', $path)
            ->first();

        if (! $redirect || $redirect->new_path === $path) {
            return $next($request);
        }

        $target = $redirect->redirectable;

        if (! $target || ! method_exists($target, 'isPublished') || ! $target->isPublished()) {
            return $next($request);
        }

        if ($target instanceof DigitalProject && $target->portfolio_visibility === PortfolioVisibility::Private) {
            return $next($request);
        }

        return redirect()->to($redirect->new_path, $redirect->status_code ?: 301);
    }
}

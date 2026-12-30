<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicSiteContext;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(PublicSiteContext $context): Response
    {
        $indexingEnabled = $context->settings()?->robots_index_enabled ?? true;

        if ($indexingEnabled) {
            $lines = [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /admin/',
                'Disallow: /cv',
                'Sitemap: '.url('/sitemap.xml'),
            ];
        } else {
            $lines = [
                'User-agent: *',
                'Disallow: /',
            ];
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

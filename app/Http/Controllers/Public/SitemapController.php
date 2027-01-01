<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CommunityService;
use App\Models\DigitalProject;
use App\Models\FundingGrant;
use App\Models\Publication;
use App\Models\Research;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('public.sitemap.xml', now()->addHours(6), function (): string {
            $locales = config('localization.supported_locales', ['id', 'en']);
            $defaultLocale = config('localization.default_locale', 'id');
            $urls = [];

            $staticRoutes = [
                'home',
                'profile.index',
                'cv.show',
                'profile.educations',
                'profile.experiences',
                'profile.positions',
                'profile.expertises',
                'tridarma.index',
                'tridarma.teaching',
                'tridarma.research.index',
                'tridarma.service.index',
                'tridarma.grants.index',
                'publications.index',
                'professional.index',
                'professional.editorial',
                'professional.hki',
                'professional.certifications',
                'professional.awards',
                'digital-works.index',
                'articles.index',
                'contact.index',
            ];

            foreach ($staticRoutes as $routeName) {
                $alternates = $this->buildAlternates($routeName, [], $locales, $defaultLocale);
                foreach ($locales as $locale) {
                    $urls[] = [
                        'loc' => $alternates[$locale],
                        'lastmod' => null,
                        'alternates' => $alternates,
                    ];
                }
            }

            $dynamicSets = [
                [Research::published()->select(['slug', 'updated_at'])->get(), 'tridarma.research.show'],
                [CommunityService::published()->select(['slug', 'updated_at'])->get(), 'tridarma.service.show'],
                [FundingGrant::published()->select(['slug', 'updated_at'])->get(), 'tridarma.grants.show'],
                [Publication::published()->select(['slug', 'updated_at'])->get(), 'publications.show'],
                [DigitalProject::publiclyListed()->select(['slug', 'updated_at'])->get(), 'digital-works.show'],
                [Article::published()->select(['slug', 'updated_at'])->get(), 'articles.show'],
            ];

            foreach ($dynamicSets as [$records, $routeName]) {
                foreach ($records as $record) {
                    $params = ['slug' => $record->slug];
                    $lastmod = $record->updated_at instanceof Carbon ? $record->updated_at->toAtomString() : null;
                    $alternates = $this->buildAlternates($routeName, $params, $locales, $defaultLocale);

                    foreach ($locales as $locale) {
                        $urls[] = [
                            'loc' => $alternates[$locale],
                            'lastmod' => $lastmod,
                            'alternates' => $alternates,
                        ];
                    }
                }
            }

            return $this->renderXml($urls);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @param  array<int, string>  $locales
     * @return array<string, string>
     */
    protected function buildAlternates(string $routeName, array $params, array $locales, string $defaultLocale): array
    {
        $alternates = [];

        foreach ($locales as $locale) {
            $alternates[$locale] = route($routeName, array_merge(['locale' => $locale], $params));
        }

        $alternates['x-default'] = $alternates[$defaultLocale] ?? reset($alternates);

        return $alternates;
    }

    /**
     * @param  array<int, array{loc: string, lastmod: ?string, alternates: array<string, string>}>  $urls
     */
    protected function renderXml(array $urls): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            foreach ($item['alternates'] as $hreflang => $href) {
                $safeHref = htmlspecialchars($href, ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $lines[] = "    <xhtml:link rel=\"alternate\" hreflang=\"{$hreflang}\" href=\"{$safeHref}\" />";
            }
            if (filled($item['lastmod'])) {
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
            }
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }
}

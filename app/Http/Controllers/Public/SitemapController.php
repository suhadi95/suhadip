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
            $urls = [];

            foreach ([
                'home',
                'profile.index',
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
            ] as $routeName) {
                $urls[] = [
                    'loc' => route($routeName),
                    'lastmod' => null,
                ];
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
                    $urls[] = [
                        'loc' => route($routeName, $record->slug),
                        'lastmod' => $record->updated_at instanceof Carbon ? $record->updated_at->toAtomString() : null,
                    ];
                }
            }

            return $this->renderXml($urls);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * @param  array<int, array{loc: string, lastmod: ?string}>  $urls
     */
    protected function renderXml(array $urls): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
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

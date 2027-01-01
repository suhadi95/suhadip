<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DigitalProjectType;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Models\Article;
use App\Models\Author;
use App\Models\CommunityService;
use App\Models\DigitalProject;
use App\Models\FundingGrant;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SiteSetting;
use App\Models\SlugRedirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndRedirectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_includes_only_published_canonical_urls_and_invalidates_on_update(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi SEO',
            'slug' => 'dr-akademisi-seo',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $researchPub = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Sitemap Publik',
            'slug' => 'riset-sitemap-publik',
            'role' => 'Ketua',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $researchDraft = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Sitemap Draft',
            'slug' => 'riset-sitemap-draft',
            'role' => 'Ketua',
            'status' => ContentStatus::Draft,
        ]);

        $servicePub = CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Abdimas Sitemap',
            'slug' => 'abdimas-sitemap',
            'role' => 'Ketua',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $grantPub = FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Hibah Sitemap',
            'slug' => 'hibah-sitemap',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'role' => 'Ketua',
            'grant_status' => GrantStatus::Awarded,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $pubPub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Sitemap',
            'slug' => 'publikasi-sitemap',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $pubArchived = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Arsip',
            'slug' => 'publikasi-arsip',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'status' => ContentStatus::Archived,
            'published_at' => now()->subYear(),
        ]);

        $projectPublic = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Sitemap Publik',
            'slug' => 'proyek-sitemap-publik',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Ringkasan proyek publik.',
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $projectUnlisted = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Unlisted Sitemap',
            'slug' => 'proyek-unlisted-sitemap',
            'project_type' => DigitalProjectType::Prototype,
            'summary' => 'Tidak masuk sitemap.',
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Restricted,
            'portfolio_visibility' => PortfolioVisibility::Unlisted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $articleFuture = Article::create([
            'profile_id' => $profile->id,
            'title' => 'Artikel Masa Depan',
            'slug' => 'artikel-masa-depan',
            'content' => '<p>Jadwal masa depan.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->addDay(),
        ]);

        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xml = $response->getContent();
        $this->assertStringContainsString(route('home'), $xml);
        $this->assertStringContainsString(route('professional.certifications'), $xml);
        $this->assertStringContainsString(route('tridarma.research.show', $researchPub->slug), $xml);
        $this->assertStringContainsString(route('tridarma.service.show', $servicePub->slug), $xml);
        $this->assertStringContainsString(route('tridarma.grants.show', $grantPub->slug), $xml);
        $this->assertStringContainsString(route('publications.show', $pubPub->slug), $xml);
        $this->assertStringContainsString(route('digital-works.show', $projectPublic->slug), $xml);

        $this->assertStringNotContainsString($researchDraft->slug, $xml);
        $this->assertStringNotContainsString($pubArchived->slug, $xml);
        $this->assertStringNotContainsString($projectUnlisted->slug, $xml);
        $this->assertStringNotContainsString($articleFuture->slug, $xml);
        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('/cv</loc>', $xml);

        $researchDraft->update([
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);

        $updatedXml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString(route('tridarma.research.show', $researchDraft->slug), $updatedXml);
    }

    public function test_robots_txt_respects_site_settings(): void
    {
        SiteSetting::create([
            'site_name' => 'Portofolio Akademik',
            'robots_index_enabled' => true,
        ]);

        $response = $this->get('/robots.txt');
        $response->assertOk();
        $this->assertStringContainsString('Disallow: /admin', $response->getContent());
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $response->getContent());

        SiteSetting::query()->firstOrFail()->update(['robots_index_enabled' => false]);

        $blockedResponse = $this->get('/robots.txt');
        $blockedResponse->assertOk();
        $this->assertStringContainsString("Disallow: /\n", $blockedResponse->getContent());
    }

    public function test_slug_redirects_issue_301_flatten_chains_and_block_unpublished_targets(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $article = Article::create([
            'profile_id' => $profile->id,
            'title' => 'Artikel Uji Redirect',
            'slug' => 'artikel-v1',
            'content' => '<p>Isi artikel.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $article->update(['slug' => 'artikel-v2']);
        $article->update(['slug' => 'artikel-v3']);

        $this->assertDatabaseHas('slug_redirects', [
            'old_path' => '/artikel/artikel-v1',
            'new_path' => '/artikel/artikel-v3',
            'status_code' => 301,
        ]);

        $this->get('/artikel/artikel-v1')->assertRedirect('/id/artikel/artikel-v3')->assertStatus(301);
        $this->get('/id/artikel/artikel-v2')->assertRedirect('/id/artikel/artikel-v3')->assertStatus(301);
        $this->get('/en/artikel/artikel-v1')->assertRedirect('/en/artikel/artikel-v3')->assertStatus(301);
        $this->get('/id/artikel/artikel-v3')->assertOk();

        $article->update(['slug' => 'artikel-v1']);
        $this->assertSame(0, SlugRedirect::query()->where('old_path', '/artikel/artikel-v1')->count());
        $this->get('/id/artikel/artikel-v1')->assertOk();

        $article->update(['status' => ContentStatus::Draft]);
        $this->get('/id/artikel/artikel-v2')->assertNotFound();
    }

    public function test_seo_meta_canonical_open_graph_and_factual_json_ld(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Budi Santoso',
            'slug' => 'budi-santoso',
            'headline' => 'Dosen Informatika',
            'affiliation' => 'Universitas Nusantara',
            'short_bio' => 'Peneliti sistem terdistribusi.',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $author = Author::create([
            'full_name' => 'Dr. Budi Santoso',
            'slug' => 'dr-budi-santoso',
        ]);

        $publication = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Studi Arsitektur Sistem Akademik',
            'slug' => 'studi-arsitektur-sistem-akademik',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'journal_or_publisher' => 'Jurnal Sistem Terbuka',
            'doi' => '10.1234/jst.2026.01',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $publication->authors()->attach($author->id, ['author_order' => 1]);

        $homeHtml = $this->get('/id')->assertOk()->getContent();
        $this->assertStringContainsString('<link rel="canonical" href="'.route('home', ['locale' => 'id']).'">', $homeHtml);
        $this->assertStringContainsString('<meta name="robots" content="index, follow">', $homeHtml);
        $this->assertStringContainsString('"@type":"Person"', $homeHtml);

        $filteredHtml = $this->get('/id/publikasi?q=Arsitektur')->assertOk()->getContent();
        $this->assertStringContainsString('<link rel="canonical" href="'.route('publications.index', ['locale' => 'id']).'">', $filteredHtml);
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $filteredHtml);

        $pubHtml = $this->get(route('publications.show', $publication->slug))->assertOk()->getContent();
        $this->assertStringContainsString('property="og:type" content="article"', $pubHtml);
        $this->assertStringContainsString('"@type":"ScholarlyArticle"', $pubHtml);
        $this->assertStringContainsString('https://doi.org/10.1234/jst.2026.01', $pubHtml);
    }
}

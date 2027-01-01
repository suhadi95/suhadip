<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DevelopmentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\ContentTranslation;
use App\Models\DigitalProject;
use App\Models\Education;
use App\Models\Expertise;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_page_renders_when_empty_and_handles_legacy_redirect_and_short_queries(): void
    {
        $this->get('/id/cari')
            ->assertOk()
            ->assertSee('name="robots" content="noindex, follow"', false)
            ->assertSee('Cari di seluruh portofolio');

        $this->get('/en/cari')
            ->assertOk()
            ->assertSee('Search across the portfolio');

        $this->get('/cari?q=riset')
            ->assertRedirect('/id/cari?q=riset')
            ->assertStatus(301);

        $this->get('/id/cari?q=a')
            ->assertOk()
            ->assertSee('Masukkan minimal 2 karakter');
    }

    public function test_global_search_finds_published_records_across_all_six_categories(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Suhadi',
            'display_name' => 'Dr. Suhadi',
            'slug' => 'dr-suhadi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $author = Author::create(['full_name' => 'Suhadip Author', 'slug' => 'suhadip-author']);
        $publication = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi TokenAlpha123',
            'slug' => 'publikasi-tokenalpha123',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'journal_or_publisher' => 'Jurnal Informatika',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
        $publication->authors()->attach($author->id, ['author_order' => 1]);

        $category = Category::create(['name' => 'Riset', 'slug' => 'riset']);
        $tag = Tag::create(['name' => 'TokenAlpha123', 'slug' => 'tokenalpha123']);
        $article = Article::create([
            'profile_id' => $profile->id,
            'category_id' => $category->id,
            'title' => 'Artikel Kolaborasi Akademik',
            'slug' => 'artikel-kolaborasi-akademik',
            'excerpt' => 'Ringkasan artikel akademik.',
            'content' => '<p>Isi artikel lengkap.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
        $article->tags()->attach($tag->id);

        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Aplikasi TokenAlpha123',
            'slug' => 'aplikasi-tokenalpha123',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Sistem informasi riset.',
            'development_status' => DevelopmentStatus::Active,
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'release_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Research::create([
            'profile_id' => $profile->id,
            'title' => 'Penelitian TokenAlpha123',
            'slug' => 'penelitian-tokenalpha123',
            'start_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'HKI TokenAlpha123',
            'slug' => 'hki-tokenalpha123',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Granted,
            'creator' => 'Dr. Suhadi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Expertise::create([
            'profile_id' => $profile->id,
            'name' => 'Keahlian TokenAlpha123',
            'slug' => 'keahlian-tokenalpha123',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Education::create([
            'profile_id' => $profile->id,
            'degree_level' => 'S3',
            'field_of_study' => 'Ilmu Komputer',
            'institution' => 'Universitas Negeri',
            'start_year' => 2020,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/id/cari?q=TokenAlpha123');

        $response->assertOk()
            ->assertSee('Publikasi TokenAlpha123')
            ->assertSee('Artikel Kolaborasi Akademik')
            ->assertSee('Aplikasi TokenAlpha123')
            ->assertSee('Penelitian TokenAlpha123')
            ->assertSee('HKI TokenAlpha123')
            ->assertSee('Keahlian TokenAlpha123')
            ->assertDontSee('Ilmu Komputer');
    }

    public function test_global_search_never_exposes_draft_archived_scheduled_or_non_public_digital_projects(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Suhadi',
            'display_name' => 'Dr. Suhadi',
            'slug' => 'dr-suhadi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Draft HiddenTokenXYZ',
            'slug' => 'draft-hiddentokenxyz',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'status' => ContentStatus::Draft,
            'published_at' => now()->subDay(),
        ]);

        Article::create([
            'profile_id' => $profile->id,
            'title' => 'Archived HiddenTokenXYZ',
            'slug' => 'archived-hiddentokenxyz',
            'content' => 'Konten arsip.',
            'status' => ContentStatus::Archived,
            'published_at' => now()->subDay(),
        ]);

        Research::create([
            'profile_id' => $profile->id,
            'title' => 'Scheduled HiddenTokenXYZ',
            'slug' => 'scheduled-hiddentokenxyz',
            'start_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->addDay(),
        ]);

        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Unlisted HiddenTokenXYZ',
            'slug' => 'unlisted-hiddentokenxyz',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Unlisted project.',
            'development_status' => DevelopmentStatus::Active,
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Unlisted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Private HiddenTokenXYZ',
            'slug' => 'private-hiddentokenxyz',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Private project.',
            'development_status' => DevelopmentStatus::Active,
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Internal,
            'portfolio_visibility' => PortfolioVisibility::Private,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/id/cari?q=HiddenTokenXYZ')
            ->assertOk()
            ->assertSee('Tidak ada hasil yang cocok')
            ->assertDontSee('Draft HiddenTokenXYZ')
            ->assertDontSee('Archived HiddenTokenXYZ')
            ->assertDontSee('Scheduled HiddenTokenXYZ')
            ->assertDontSee('Unlisted HiddenTokenXYZ')
            ->assertDontSee('Private HiddenTokenXYZ');
    }

    public function test_global_search_supports_bilingual_content_translations_and_category_filtering(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Suhadi',
            'display_name' => 'Dr. Suhadi',
            'slug' => 'dr-suhadi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $publication = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Tata Kelola Sistem Akademik',
            'slug' => 'tata-kelola-sistem-akademik',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        ContentTranslation::create([
            'translatable_type' => $publication->getMorphClass(),
            'translatable_id' => $publication->id,
            'locale' => 'en',
            'field' => 'title',
            'value' => 'Quantum Governance Architecture',
        ]);

        Article::create([
            'profile_id' => $profile->id,
            'title' => 'Quantum Governance Notes',
            'slug' => 'quantum-governance-notes',
            'content' => 'Notes.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/en/cari?q=Quantum+Governance')
            ->assertOk()
            ->assertSee('Quantum Governance Architecture')
            ->assertSee('Quantum Governance Notes');

        $this->get('/en/cari?q=Quantum+Governance&category=publications')
            ->assertOk()
            ->assertSee('Quantum Governance Architecture')
            ->assertDontSee('Quantum Governance Notes');
    }

    public function test_global_search_escapes_sql_wildcards_safely(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Suhadi',
            'display_name' => 'Dr. Suhadi',
            'slug' => 'dr-suhadi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Normal Academic Paper',
            'slug' => 'normal-academic-paper',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/id/cari?q='.urlencode('%%'))
            ->assertOk()
            ->assertSee('Tidak ada hasil yang cocok')
            ->assertDontSee('Normal Academic Paper');
    }

    public function test_global_search_route_enforces_rate_limiting(): void
    {
        $route = app('router')->getRoutes()->getByName('search.index');

        $this->assertNotNull($route);
        $this->assertContains('throttle:60,1', $route->gatherMiddleware());

        for ($i = 0; $i < 60; $i++) {
            $this->get('/id/cari')->assertOk();
        }

        $this->get('/id/cari')->assertTooManyRequests();
    }

    public function test_custom_error_pages_render_cleanly_in_both_locales(): void
    {
        $this->get('/id/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('Kembali ke Beranda');

        $this->get('/en/non-existent-page')
            ->assertNotFound()
            ->assertSee('Page Not Found')
            ->assertSee('Back to Home');

        $this->assertStringContainsString('HTTP 500', view('errors.500')->render());
        $this->assertStringContainsString('HTTP 503', view('errors.503')->render());
    }
}

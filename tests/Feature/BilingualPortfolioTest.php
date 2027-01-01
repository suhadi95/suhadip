<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Enums\TranslationStatus;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Models\Article;
use App\Models\Author;
use App\Models\ContentTranslation;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BilingualPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_routes_redirect_to_indonesian_and_cv_remains_at_root(): void
    {
        $this->get('/')->assertRedirect('/id')->assertStatus(301);
        $this->get('/profil')->assertRedirect('/id/profil')->assertStatus(301);
        $this->get('/publikasi?year=2026')->assertRedirect('/id/publikasi?year=2026')->assertStatus(301);
        $this->get('/curriculum-vitae')->assertRedirect('/id/curriculum-vitae')->assertStatus(301);

        // /cv remains directly accessible at root (404 view when no public PDF uploaded, never 301).
        $this->get('/cv')
            ->assertNotFound()
            ->assertSee('CV Publik Belum Tersedia');
    }

    public function test_language_switcher_preserves_route_slug_and_query_string_and_theme_switcher_is_icon_only(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Siti Rahmawati',
            'slug' => 'siti-rahmawati',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $publication = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Analisis Sistem Informasi Akademik',
            'slug' => 'analisis-sistem-informasi-akademik',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $indexHtml = $this->get('/id/publikasi?type=journal_article&year=2026')
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('/en/publikasi?type=journal_article&amp;year=2026', $indexHtml);
        $this->assertStringContainsString('Bahasa Indonesia', $indexHtml);
        $this->assertStringContainsString('English', $indexHtml);
        $this->assertStringNotContainsString('>GB<', $indexHtml);

        // Theme switcher must be icon-only (no visible System/Light/Dark label spans).
        $this->assertStringNotContainsString('>System<', $indexHtml);
        $this->assertStringNotContainsString('>Light<', $indexHtml);
        $this->assertStringNotContainsString('>Dark<', $indexHtml);
        $this->assertStringContainsString('aria-label="Tema Sistem"', $indexHtml);

        $detailHtml = $this->get('/id/publikasi/'.$publication->slug)
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('/en/publikasi/'.$publication->slug, $detailHtml);
    }

    public function test_content_translation_fallback_and_publication_policy_and_seo_meta(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Siti Rahmawati',
            'slug' => 'siti-rahmawati',
            'headline' => 'Dosen Ilmu Komputer',
            'short_bio' => 'Peneliti bidang rekayasa perangkat lunak.',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $author = Author::create([
            'full_name' => 'Dr. Siti Rahmawati',
            'slug' => 'dr-siti-rahmawati',
        ]);

        $publication = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Pengembangan Arsitektur Web Akademik',
            'slug' => 'pengembangan-arsitektur-web-akademik',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'journal_or_publisher' => 'Jurnal Teknologi Informasi',
            'doi' => '10.1234/jti.2026.99',
            'abstract' => 'Abstrak dalam Bahasa Indonesia.',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $publication->authors()->attach($author->id, ['author_order' => 1]);

        // Before English translation exists: /en page stays on /en with Indonesian fallback + notice.
        $this->get('/en/publikasi/'.$publication->slug)
            ->assertOk()
            ->assertSee('Pengembangan Arsitektur Web Akademik')
            ->assertSee('Abstrak dalam Bahasa Indonesia.')
            ->assertSee(__('common.translation_unavailable_notice', [], 'en'));

        // Add English translation for abstract + optional companion translated_title.
        ContentTranslation::create([
            'translatable_type' => Publication::class,
            'translatable_id' => $publication->id,
            'locale' => 'en',
            'field' => 'translated_title',
            'value' => 'Academic Web Architecture Development',
            'status' => TranslationStatus::Reviewed,
            'translated_at' => now(),
        ]);
        ContentTranslation::create([
            'translatable_type' => Publication::class,
            'translatable_id' => $publication->id,
            'locale' => 'en',
            'field' => 'abstract',
            'value' => 'Abstract in English.',
            'status' => TranslationStatus::Reviewed,
            'translated_at' => now(),
        ]);

        $enPubHtml = $this->get('/en/publikasi/'.$publication->slug)
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('<meta property="og:locale" content="en_US">', false)
            ->assertSee('hreflang="id"', false)
            ->assertSee('hreflang="en"', false)
            ->assertSee('hreflang="x-default"', false)
            // Original scholarly title, journal, and DOI remain intact:
            ->assertSee('Pengembangan Arsitektur Web Akademik')
            ->assertSee('Jurnal Teknologi Informasi')
            ->assertSee('10.1234/jti.2026.99')
            // Companion translated title & English abstract are rendered:
            ->assertSee('Academic Web Architecture Development')
            ->assertSee('Abstract in English.')
            ->assertDontSee(__('common.translation_unavailable_notice', [], 'en'))
            ->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="'.route('publications.show', ['locale' => 'en', 'slug' => $publication->slug]).'">', $enPubHtml);

        // Sitemap contains both /id/ and /en/ URLs with xhtml:link alternates.
        $sitemapXml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/id/publikasi/'.$publication->slug, $sitemapXml);
        $this->assertStringContainsString('/en/publikasi/'.$publication->slug, $sitemapXml);
        $this->assertStringContainsString('xhtml:link rel="alternate" hreflang="en"', $sitemapXml);

        // Bilingual CV renders in English without duplicating CV data.
        $this->get('/en/curriculum-vitae')
            ->assertOk()
            ->assertSee('Scientific Publications')
            ->assertSee('Print / Save as PDF')
            ->assertSee('Pengembangan Arsitektur Web Akademik')
            ->assertSee('Academic Web Architecture Development');
    }

    public function test_source_edit_marks_translation_outdated_without_overwriting_and_delete_cleans_orphans(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Siti Rahmawati',
            'slug' => 'siti-rahmawati',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $article = Article::create([
            'profile_id' => $profile->id,
            'title' => 'Judul Awal Indonesia',
            'slug' => 'judul-awal-indonesia',
            'content' => '<p>Isi awal.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $translation = ContentTranslation::create([
            'translatable_type' => Article::class,
            'translatable_id' => $article->id,
            'locale' => 'en',
            'field' => 'title',
            'value' => 'Initial English Title',
            'status' => TranslationStatus::Reviewed,
            'is_outdated' => false,
            'translated_at' => now(),
        ]);

        // Editing non-translatable field does NOT mark translation outdated.
        $article->update(['featured' => true]);
        $this->assertFalse($translation->fresh()->is_outdated);

        // Editing Indonesian source title marks English title outdated, without deleting/overwriting value or status.
        $article->update(['title' => 'Judul Indonesia Diperbarui']);
        $fresh = $translation->fresh();
        $this->assertTrue($fresh->is_outdated);
        $this->assertSame('Initial English Title', $fresh->value);
        $this->assertSame(TranslationStatus::Reviewed, $fresh->status);

        // Deleting parent model cleans up polymorphic translations (zero orphans).
        $article->delete();
        $this->assertDatabaseMissing('content_translations', ['id' => $translation->id]);
    }

    public function test_admin_can_save_english_translation_via_filament_without_overwriting_indonesian(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = Profile::create([
            'full_name' => 'Dr. Siti Rahmawati',
            'slug' => 'siti-rahmawati',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $article = Article::create([
            'profile_id' => $profile->id,
            'title' => 'Artikel Indonesia',
            'slug' => 'artikel-indonesia',
            'excerpt' => 'Ringkasan Indonesia.',
            'content' => '<p>Konten Indonesia.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->actingAs($admin);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm([
                'translations_en_field_title' => 'English Article',
                'translations_en_field_excerpt' => 'English summary.',
                'translations_en_reviewed' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Artikel Indonesia',
        ]);

        $this->assertDatabaseHas('content_translations', [
            'translatable_type' => Article::class,
            'translatable_id' => $article->id,
            'locale' => 'en',
            'field' => 'title',
            'value' => 'English Article',
            'status' => TranslationStatus::Reviewed->value,
        ]);

        $this->get('/en/artikel/'.$article->slug)
            ->assertOk()
            ->assertSee('English Article')
            ->assertSee('English summary.');
    }
}

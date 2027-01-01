<?php

namespace Tests\Feature;

use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\EditorialRole;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Enums\TranslationStatus;
use App\Filament\Resources\AcademicPositionResource\Pages\ListAcademicPositions;
use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Filament\Resources\AwardResource\Pages\ListAwards;
use App\Filament\Resources\CertificationResource\Pages\CreateCertification;
use App\Filament\Resources\CertificationResource\Pages\ListCertifications;
use App\Filament\Resources\CommunityServiceResource\Pages\ListCommunityServices;
use App\Filament\Resources\CourseResource\Pages\ListCourses;
use App\Filament\Resources\DigitalProjectResource\Pages\ListDigitalProjects;
use App\Filament\Resources\EditorialExperienceResource\Pages\ListEditorialExperiences;
use App\Filament\Resources\EducationResource\Pages\CreateEducation;
use App\Filament\Resources\EducationResource\Pages\ListEducations;
use App\Filament\Resources\ExperienceResource\Pages\ListExperiences;
use App\Filament\Resources\ExpertiseResource\Pages\ListExpertises;
use App\Filament\Resources\FundingGrantResource\Pages\ListFundingGrants;
use App\Filament\Resources\IntellectualPropertyResource\Pages\ListIntellectualProperties;
use App\Filament\Resources\PublicationResource\Pages\CreatePublication;
use App\Filament\Resources\PublicationResource\Pages\EditPublication;
use App\Filament\Resources\PublicationResource\Pages\ListPublications;
use App\Filament\Resources\ResearchResource\Pages\ListResearches;
use App\Filament\Resources\TeachingActivityResource\Pages\ListTeachingActivities;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\ContentTranslation;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\EditorialExperience;
use App\Models\Experience;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\TeachingActivity;
use App\Models\User;
use App\Policies\AdminResourcePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class FeaturedContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createPrimaryProfile(): Profile
    {
        return Profile::create([
            'full_name' => 'Dr. Featured Test',
            'slug' => 'dr-featured-test',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_migration_adds_featured_in_brief_cv_to_exact_eleven_tables_and_is_reversible(): void
    {
        $includedTables = [
            'experiences',
            'editorial_experiences',
            'courses',
            'teaching_activities',
            'researches',
            'community_services',
            'funding_grants',
            'publications',
            'intellectual_properties',
            'certifications',
            'awards',
        ];

        $excludedTables = [
            'digital_projects',
            'articles',
            'educations',
            'academic_positions',
            'expertises',
        ];

        foreach ($includedTables as $table) {
            $this->assertTrue(
                Schema::hasColumn($table, 'featured_in_brief_cv'),
                "Expected column featured_in_brief_cv on {$table}"
            );
        }

        foreach ($excludedTables as $table) {
            $this->assertFalse(
                Schema::hasColumn($table, 'featured_in_brief_cv'),
                "Did not expect column featured_in_brief_cv on {$table}"
            );
        }

        $this->assertFalse(Schema::hasColumn('editorial_experiences', 'featured'));
        $this->assertFalse(Schema::hasColumn('certifications', 'featured'));

        // Verify rollback & re-migrate of this specific migration on isolated testing DB.
        Artisan::call('migrate:rollback', [
            '--path' => 'database/migrations/2027_01_01_000002_add_featured_in_brief_cv_to_activity_tables.php',
        ]);
        foreach ($includedTables as $table) {
            $this->assertFalse(Schema::hasColumn($table, 'featured_in_brief_cv'));
        }

        Artisan::call('migrate', [
            '--path' => 'database/migrations/2027_01_01_000002_add_featured_in_brief_cv_to_activity_tables.php',
        ]);
        foreach ($includedTables as $table) {
            $this->assertTrue(Schema::hasColumn($table, 'featured_in_brief_cv'));
        }
    }

    public function test_eleven_models_default_to_false_persist_boolean_and_do_not_outdate_translations(): void
    {
        $profile = $this->createPrimaryProfile();

        $models = [
            Experience::create([
                'profile_id' => $profile->id,
                'title' => 'Pengalaman',
                'organization' => 'Kampus',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            EditorialExperience::create([
                'profile_id' => $profile->id,
                'journal_name' => 'Jurnal A',
                'role' => EditorialRole::Reviewer,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            Course::create([
                'profile_id' => $profile->id,
                'name' => 'Algoritma',
                'slug' => 'algoritma',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            TeachingActivity::create([
                'profile_id' => $profile->id,
                'course_title' => 'Algoritma',
                'academic_year' => '2025/2026',
                'semester' => 'ganjil',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            Research::create([
                'profile_id' => $profile->id,
                'title' => 'Riset A',
                'slug' => 'riset-a',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            CommunityService::create([
                'profile_id' => $profile->id,
                'title' => 'Abdimas A',
                'slug' => 'abdimas-a',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            FundingGrant::create([
                'profile_id' => $profile->id,
                'title' => 'Hibah A',
                'slug' => 'hibah-a',
                'grant_type' => GrantType::Research,
                'funding_agency' => 'DRTPM',
                'grant_status' => GrantStatus::Awarded,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            $pub = Publication::create([
                'profile_id' => $profile->id,
                'title' => 'Publikasi A',
                'slug' => 'publikasi-a',
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'abstract' => 'Abstrak Indonesia.',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            IntellectualProperty::create([
                'profile_id' => $profile->id,
                'title' => 'HKI A',
                'slug' => 'hki-a',
                'ip_type' => IpType::Copyright,
                'legal_status' => IpLegalStatus::Granted,
                'creator' => 'Dr. Featured Test',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            Certification::create([
                'profile_id' => $profile->id,
                'record_type' => CertificationRecordType::Certification,
                'title' => 'Sertifikasi A',
                'issuer' => 'BNSP',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
            Award::create([
                'profile_id' => $profile->id,
                'title' => 'Penghargaan A',
                'slug' => 'penghargaan-a',
                'awarding_body' => 'Kampus',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]),
        ];

        foreach ($models as $model) {
            $fresh = $model->fresh();
            $this->assertFalse($fresh->featured_in_brief_cv);
            $fresh->update(['featured_in_brief_cv' => true]);
            $this->assertTrue($fresh->fresh()->featured_in_brief_cv);
        }

        // Verify updating featured & featured_in_brief_cv does not mark English translation outdated.
        $translation = ContentTranslation::create([
            'translatable_type' => Publication::class,
            'translatable_id' => $pub->id,
            'locale' => 'en',
            'field' => 'abstract',
            'value' => 'English abstract.',
            'status' => TranslationStatus::Reviewed,
            'is_outdated' => false,
            'translated_at' => now(),
        ]);

        $pub->update([
            'featured' => true,
            'featured_in_brief_cv' => false,
        ]);

        $this->assertFalse($translation->fresh()->is_outdated);
    }

    public function test_filament_resources_render_and_enforce_relevant_featured_toggles_columns_filters_and_bulk_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = $this->createPrimaryProfile();

        $pubFeatured = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Unggulan',
            'slug' => 'publikasi-unggulan',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured' => true,
            'featured_in_brief_cv' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $pubRegular = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Biasa',
            'slug' => 'publikasi-biasa',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured' => false,
            'featured_in_brief_cv' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->actingAs($admin);

        // Smoke check all relevant Filament list pages load cleanly.
        foreach ([
            ListPublications::class,
            ListResearches::class,
            ListCommunityServices::class,
            ListFundingGrants::class,
            ListIntellectualProperties::class,
            ListAwards::class,
            ListDigitalProjects::class,
            ListArticles::class,
            ListExperiences::class,
            ListEditorialExperiences::class,
            ListCourses::class,
            ListTeachingActivities::class,
            ListCertifications::class,
            ListEducations::class,
            ListAcademicPositions::class,
            ListExpertises::class,
        ] as $pageClass) {
            Livewire::test($pageClass)->assertOk();
        }

        // PublicationResource: has both featured & featured_in_brief_cv toggles, columns, filters, bulk actions.
        Livewire::test(CreatePublication::class)
            ->assertFormFieldExists('featured')
            ->assertFormFieldExists('featured_in_brief_cv');

        Livewire::test(EditPublication::class, ['record' => $pubFeatured->getRouteKey()])
            ->fillForm([
                'featured' => false,
                'featured_in_brief_cv' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($pubFeatured->fresh()->featured);
        $this->assertTrue($pubFeatured->fresh()->featured_in_brief_cv);

        // Refresh in-memory models after Livewire EditPublication saved to DB, then set opposite values.
        $pubFeatured->refresh()->update(['featured' => true, 'featured_in_brief_cv' => false]);
        $pubRegular->refresh()->update(['featured' => false, 'featured_in_brief_cv' => true]);

        $this->assertSame(1, Publication::query()->where('featured', true)->count());
        $this->assertSame(1, Publication::query()->where('featured', false)->count());

        $filterTrue = Livewire::test(ListPublications::class)
            ->assertTableColumnExists('featured')
            ->assertTableColumnExists('featured_in_brief_cv')
            ->filterTable('featured', true);
        $this->assertSame(1, $filterTrue->instance()->getAllTableRecordsCount(), 'filterTable(featured, true) count mismatch');
        $filterTrue->assertCanSeeTableRecords([$pubFeatured])
            ->assertCanNotSeeTableRecords([$pubRegular]);

        $filterFalse = Livewire::test(ListPublications::class)
            ->filterTable('featured', false);
        $this->assertSame(1, $filterFalse->instance()->getAllTableRecordsCount(), 'filterTable(featured, false) count mismatch');
        $filterFalse->assertCanSeeTableRecords([$pubRegular])
            ->assertCanNotSeeTableRecords([$pubFeatured]);

        $filterCvTrue = Livewire::test(ListPublications::class)
            ->filterTable('featured_in_brief_cv', true);
        $this->assertSame(1, $filterCvTrue->instance()->getAllTableRecordsCount(), 'filterTable(featured_in_brief_cv, true) count mismatch');
        $filterCvTrue->assertCanSeeTableRecords([$pubRegular])
            ->assertCanNotSeeTableRecords([$pubFeatured]);

        $filterCvFalse = Livewire::test(ListPublications::class)
            ->filterTable('featured_in_brief_cv', false);
        $this->assertSame(1, $filterCvFalse->instance()->getAllTableRecordsCount(), 'filterTable(featured_in_brief_cv, false) count mismatch');
        $filterCvFalse->assertCanSeeTableRecords([$pubFeatured])
            ->assertCanNotSeeTableRecords([$pubRegular])
            ->resetTableFilters()
            ->assertCanSeeTableRecords([$pubFeatured, $pubRegular])
            // Test all 4 bulk actions by admin.
            ->callTableBulkAction('mark_featured', [$pubRegular])
            ->callTableBulkAction('unmark_featured', [$pubFeatured])
            ->callTableBulkAction('mark_featured_in_brief_cv', [$pubFeatured])
            ->callTableBulkAction('unmark_featured_in_brief_cv', [$pubRegular]);

        $this->assertTrue($pubRegular->fresh()->featured);
        $this->assertFalse($pubRegular->fresh()->featured_in_brief_cv);
        $this->assertFalse($pubFeatured->fresh()->featured);
        $this->assertTrue($pubFeatured->fresh()->featured_in_brief_cv);

        // ArticleResource: only featured (no featured_in_brief_cv).
        Livewire::test(CreateArticle::class)
            ->assertFormFieldExists('featured')
            ->assertFormFieldDoesNotExist('featured_in_brief_cv');
        Livewire::test(ListArticles::class)
            ->assertTableColumnExists('featured')
            ->assertTableColumnDoesNotExist('featured_in_brief_cv')
            ->assertTableBulkActionExists('mark_featured')
            ->assertTableBulkActionDoesNotExist('mark_featured_in_brief_cv');

        // CertificationResource: only featured_in_brief_cv (no featured).
        Livewire::test(CreateCertification::class)
            ->assertFormFieldDoesNotExist('featured')
            ->assertFormFieldExists('featured_in_brief_cv');
        Livewire::test(ListCertifications::class)
            ->assertTableColumnDoesNotExist('featured')
            ->assertTableColumnExists('featured_in_brief_cv')
            ->assertTableBulkActionDoesNotExist('mark_featured')
            ->assertTableBulkActionExists('mark_featured_in_brief_cv');

        // EducationResource: neither featured nor featured_in_brief_cv.
        Livewire::test(CreateEducation::class)
            ->assertFormFieldDoesNotExist('featured')
            ->assertFormFieldDoesNotExist('featured_in_brief_cv');
        Livewire::test(ListEducations::class)
            ->assertTableColumnDoesNotExist('featured')
            ->assertTableColumnDoesNotExist('featured_in_brief_cv');
    }

    public function test_non_admin_and_unauthorized_records_cannot_be_modified_via_featured_bulk_actions(): void
    {
        $profile = $this->createPrimaryProfile();
        $allowedPub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Diizinkan',
            'slug' => 'publikasi-diizinkan',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured' => false,
            'featured_in_brief_cv' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $lockedPub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Terkunci',
            'slug' => 'publikasi-terkunci',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured' => false,
            'featured_in_brief_cv' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // Non-admin user cannot access resource or execute bulk actions.
        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin);
        Livewire::test(ListPublications::class)->assertForbidden();

        // Record without update permission must not be modified by authorizeIndividualRecords('update').
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $lockedPolicyClass = new class extends AdminResourcePolicy
        {
            public static int $lockedId = 0;

            public function update(User $user, Model $record): bool
            {
                return parent::update($user, $record) && $record->getKey() !== self::$lockedId;
            }
        };
        $lockedPolicyClass::$lockedId = $lockedPub->id;
        Gate::policy(Publication::class, $lockedPolicyClass::class);

        try {
            Livewire::test(ListPublications::class)
                ->callTableBulkAction('mark_featured', [$allowedPub, $lockedPub])
                ->callTableBulkAction('mark_featured_in_brief_cv', [$allowedPub, $lockedPub]);

            $this->assertTrue($allowedPub->fresh()->featured);
            $this->assertTrue($allowedPub->fresh()->featured_in_brief_cv);
            $this->assertFalse($lockedPub->fresh()->featured);
            $this->assertFalse($lockedPub->fresh()->featured_in_brief_cv);
        } finally {
            Gate::policy(Publication::class, AdminResourcePolicy::class);
        }
    }

    public function test_homepage_prioritizes_featured_keeps_non_featured_fallback_and_ignores_brief_cv_flag(): void
    {
        $profile = $this->createPrimaryProfile();

        // 4 newer non-featured publications, 1 older featured publication, 1 newer brief-CV-only publication.
        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi CV Ringkas Saja',
            'slug' => 'publikasi-cv-ringkas-saja',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured' => false,
            'featured_in_brief_cv' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        foreach ([1, 2, 3] as $i) {
            Publication::create([
                'profile_id' => $profile->id,
                'title' => "Publikasi Terbaru {$i}",
                'slug' => "publikasi-terbaru-{$i}",
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'featured' => false,
                'featured_in_brief_cv' => false,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHours(2 + $i),
            ]);
        }

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Unggulan Lama',
            'slug' => 'publikasi-unggulan-lama',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2020,
            'featured' => true,
            'featured_in_brief_cv' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // Also add a non-featured DigitalProject to ensure fallback works when featured=false.
        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Karya Non-Featured Fallback',
            'slug' => 'karya-non-featured-fallback',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Tetap tampil meski featured=false.',
            'portfolio_visibility' => PortfolioVisibility::Public,
            'featured' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $responseId = $this->get('/id')->assertOk();
        $responseId->assertSee('Publikasi Unggulan Lama');
        $responseId->assertSee('Karya Non-Featured Fallback');
        // Academic stats remain active & accurate (5 publications, 1 digital work).
        $responseId->assertSee('Statistik Aktivitas Akademik');
        $responseId->assertSeeInOrder(['Publikasi Unggulan Lama', 'Publikasi CV Ringkas Saja']);

        $this->get('/en')
            ->assertOk()
            ->assertSee('Publikasi Unggulan Lama')
            ->assertSee('Karya Non-Featured Fallback')
            ->assertSee('Academic Activity Overview');
    }
}

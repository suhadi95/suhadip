<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DigitalProjectType;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Filament\Resources\SiteSettingResource\Pages\EditSiteSetting;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SiteSetting;
use App\Models\TeachingActivity;
use App\Models\User;
use App\Services\AcademicStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AcademicStatsTest extends TestCase
{
    use RefreshDatabase;

    private function createPrimaryProfile(string $name = 'Dr. Utama', string $slug = 'dr-utama'): Profile
    {
        return Profile::create([
            'full_name' => $name,
            'slug' => $slug,
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_eight_metrics_count_only_published_primary_profile_records_accurately(): void
    {
        $primary = $this->createPrimaryProfile();
        $other = Profile::create([
            'full_name' => 'Dr. Lain',
            'slug' => 'dr-lain',
            'is_primary' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // 1. Publications: 2 valid, 1 draft, 1 archived, 1 scheduled, 1 other profile
        foreach ([1, 2] as $i) {
            Publication::create([
                'profile_id' => $primary->id,
                'title' => "Publikasi Valid {$i}",
                'slug' => "publikasi-valid-{$i}",
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }
        Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Draft',
            'slug' => 'publikasi-draft',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Draft,
        ]);
        Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Archived',
            'slug' => 'publikasi-archived',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Archived,
            'published_at' => now()->subHour(),
        ]);
        Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Terjadwal',
            'slug' => 'publikasi-terjadwal',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->addDay(),
        ]);
        Publication::create([
            'profile_id' => $other->id,
            'title' => 'Publikasi Profil Lain',
            'slug' => 'publikasi-profil-lain',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // 2. Research: 1 valid, 1 draft, 1 other profile
        Research::create([
            'profile_id' => $primary->id,
            'title' => 'Riset Valid',
            'slug' => 'riset-valid',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        Research::create([
            'profile_id' => $primary->id,
            'title' => 'Riset Draft',
            'slug' => 'riset-draft',
            'status' => ContentStatus::Draft,
        ]);
        Research::create([
            'profile_id' => $other->id,
            'title' => 'Riset Profil Lain',
            'slug' => 'riset-profil-lain',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // 3. Community Service: 3 valid, 1 archived
        foreach ([1, 2, 3] as $i) {
            CommunityService::create([
                'profile_id' => $primary->id,
                'title' => "Abdimas Valid {$i}",
                'slug' => "abdimas-valid-{$i}",
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }
        CommunityService::create([
            'profile_id' => $primary->id,
            'title' => 'Abdimas Archived',
            'slug' => 'abdimas-archived',
            'status' => ContentStatus::Archived,
            'published_at' => now()->subHour(),
        ]);

        // 4. Grants: awarded + completed = 2; proposal_submitted, under_review, rejected = 0
        FundingGrant::create([
            'profile_id' => $primary->id,
            'title' => 'Hibah Awarded',
            'slug' => 'hibah-awarded',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'grant_status' => GrantStatus::Awarded,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        FundingGrant::create([
            'profile_id' => $primary->id,
            'title' => 'Hibah Completed',
            'slug' => 'hibah-completed',
            'grant_type' => GrantType::CommunityService,
            'funding_agency' => 'LPPM',
            'grant_status' => GrantStatus::Completed,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        foreach ([GrantStatus::ProposalSubmitted, GrantStatus::UnderReview, GrantStatus::Rejected] as $idx => $status) {
            FundingGrant::create([
                'profile_id' => $primary->id,
                'title' => "Hibah Non-Awarded {$idx}",
                'slug' => "hibah-non-awarded-{$idx}",
                'grant_type' => GrantType::Research,
                'funding_agency' => 'DRTPM',
                'grant_status' => $status,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // 5. Courses: 2 valid courses, plus 4 TeachingActivity records (must not duplicate course count)
        $course1 = Course::create([
            'profile_id' => $primary->id,
            'name' => 'Algoritma',
            'slug' => 'algoritma',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        Course::create([
            'profile_id' => $primary->id,
            'name' => 'Basis Data',
            'slug' => 'basis-data',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        foreach (['2024/2025', '2025/2026', '2026/2027'] as $year) {
            TeachingActivity::create([
                'profile_id' => $primary->id,
                'course_id' => $course1->id,
                'course_title' => 'Algoritma',
                'academic_year' => $year,
                'semester' => 'ganjil',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // 6. HKI: 1 valid, 1 scheduled
        IntellectualProperty::create([
            'profile_id' => $primary->id,
            'title' => 'HKI Valid',
            'slug' => 'hki-valid',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Granted,
            'creator' => 'Dr. Utama',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        IntellectualProperty::create([
            'profile_id' => $primary->id,
            'title' => 'HKI Terjadwal',
            'slug' => 'hki-terjadwal',
            'ip_type' => IpType::Patent,
            'legal_status' => IpLegalStatus::Filed,
            'creator' => 'Dr. Utama',
            'status' => ContentStatus::Published,
            'published_at' => now()->addDays(3),
        ]);

        // 7. Digital Works: 1 public, 1 unlisted, 1 private, 1 public draft
        DigitalProject::create([
            'profile_id' => $primary->id,
            'title' => 'Proyek Publik',
            'slug' => 'proyek-publik',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Aplikasi publik.',
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        DigitalProject::create([
            'profile_id' => $primary->id,
            'title' => 'Proyek Unlisted',
            'slug' => 'proyek-unlisted',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Unlisted.',
            'portfolio_visibility' => PortfolioVisibility::Unlisted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        DigitalProject::create([
            'profile_id' => $primary->id,
            'title' => 'Proyek Private',
            'slug' => 'proyek-private',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Private.',
            'portfolio_visibility' => PortfolioVisibility::Private,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        DigitalProject::create([
            'profile_id' => $primary->id,
            'title' => 'Proyek Draft',
            'slug' => 'proyek-draft',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Draft.',
            'portfolio_visibility' => PortfolioVisibility::Public,
            'status' => ContentStatus::Draft,
        ]);

        // 8. Certifications & Training: 4 valid, 1 draft
        foreach ([1, 2, 3, 4] as $i) {
            Certification::create([
                'profile_id' => $primary->id,
                'record_type' => CertificationRecordType::Certification,
                'title' => "Sertifikasi {$i}",
                'issuer' => 'BNSP',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }
        Certification::create([
            'profile_id' => $primary->id,
            'record_type' => CertificationRecordType::Training,
            'title' => 'Pelatihan Draft',
            'issuer' => 'BNSP',
            'status' => ContentStatus::Draft,
        ]);

        $stats = collect(app(AcademicStatsService::class)->forHome($primary))->pluck('count', 'key');

        $this->assertSame([
            'publications' => 2,
            'researches' => 1,
            'community_services' => 3,
            'awarded_grants' => 2,
            'courses' => 2,
            'intellectual_properties' => 1,
            'digital_works' => 1,
            'certifications' => 4,
        ], $stats->all());
    }

    public function test_cache_persists_within_ttl_and_invalidates_on_data_or_profile_changes(): void
    {
        $primary = $this->createPrimaryProfile();
        $other = Profile::create([
            'full_name' => 'Dr. Lain',
            'slug' => 'dr-lain-cache',
            'is_primary' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $pub = Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Awal',
            'slug' => 'publikasi-awal',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $service = app(AcademicStatsService::class);
        $initial = collect($service->forHome($primary))->pluck('count', 'key');
        $this->assertSame(1, $initial['publications']);
        $this->assertTrue(Cache::has(AcademicStatsService::cacheKey($primary->id)));

        // Direct DB insert bypasses Eloquent events: cached value must still be returned within TTL.
        DB::table('publications')->insert([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Raw DB',
            'slug' => 'publikasi-raw-db',
            'publication_type' => PublicationType::JournalArticle->value,
            'publication_year' => 2026,
            'status' => ContentStatus::Published->value,
            'published_at' => now()->subHour(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cached = collect($service->forHome($primary))->pluck('count', 'key');
        $this->assertSame(1, $cached['publications']);

        // Moving publication to another profile invalidates both old and new profile caches.
        $service->forHome($other);
        $this->assertTrue(Cache::has(AcademicStatsService::cacheKey($other->id)));

        $pub->update(['profile_id' => $other->id]);
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($primary->id)));
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($other->id)));

        $recountedPrimary = collect($service->forHome($primary))->pluck('count', 'key');
        $recountedOther = collect($service->forHome($other))->pluck('count', 'key');
        $this->assertSame(1, $recountedPrimary['publications']); // picks up raw DB row after invalidation
        $this->assertSame(1, $recountedOther['publications']);

        // Changing status from Draft -> Published invalidates cache and updates count.
        $draftPub = Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Draft ke Terbit',
            'slug' => 'publikasi-draft-ke-terbit',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Draft,
        ]);
        $this->assertSame(1, collect($service->forHome($primary))->pluck('count', 'key')['publications']);
        $this->assertTrue(Cache::has(AcademicStatsService::cacheKey($primary->id)));
        $draftPub->update([
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($primary->id)));
        $this->assertSame(2, collect($service->forHome($primary))->pluck('count', 'key')['publications']);

        // Deleting a Publication invalidates cache and decrements count.
        $draftPub->delete();
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($primary->id)));
        $this->assertSame(1, collect($service->forHome($primary))->pluck('count', 'key')['publications']);

        // Updating and deleting Profile invalidates cache.
        $primary->update(['headline' => 'Guru Besar']);
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($primary->id)));

        $service->forHome($primary);
        $this->assertTrue(Cache::has(AcademicStatsService::cacheKey($primary->id)));

        $other->delete();
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($other->id)));

        // After TTL expires, cache clears.
        $this->travel(AcademicStatsService::CACHE_TTL_MINUTES + 1)->minutes();
        $this->assertFalse(Cache::has(AcademicStatsService::cacheKey($primary->id)));
    }

    public function test_scheduled_publication_respects_published_at_and_fifteen_minute_cache_ttl(): void
    {
        $primary = $this->createPrimaryProfile();

        Publication::create([
            'profile_id' => $primary->id,
            'title' => 'Publikasi Terjadwal',
            'slug' => 'publikasi-terjadwal-ttl',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->addMinutes(5),
        ]);

        $service = app(AcademicStatsService::class);
        $this->assertSame(0, collect($service->forHome($primary))->pluck('count', 'key')['publications']);
        $this->assertTrue(Cache::has(AcademicStatsService::cacheKey($primary->id)));

        // Advance past published_at (6 min), still within 15-min TTL -> cached value remains 0 per ADR-013.
        $this->travel(6)->minutes();
        $this->assertSame(0, collect($service->forHome($primary))->pluck('count', 'key')['publications']);

        // Advance past 15-min TTL (total 16 min) -> cache expires and scheduled publication is counted.
        $this->travel(10)->minutes();
        $this->assertSame(1, collect($service->forHome($primary))->pluck('count', 'key')['publications']);
    }

    public function test_statistics_block_is_hidden_when_all_zero_or_disabled_in_settings_and_renders_bilingual(): void
    {
        $profile = $this->createPrimaryProfile();
        $settings = SiteSetting::create([
            'site_name' => 'Portofolio Akademik',
            'show_home_statistics' => true,
        ]);

        // All 8 metrics are 0 -> statistics section must be hidden.
        $this->get('/id')
            ->assertOk()
            ->assertDontSee('Statistik Aktivitas Akademik');

        $this->get('/en')
            ->assertOk()
            ->assertDontSee('Academic Activity Overview');

        // Populate all 8 metrics with distinct verifiable counts.
        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Uji Bilingual',
            'slug' => 'publikasi-uji-bilingual',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Uji',
            'slug' => 'riset-uji',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Abdimas Uji',
            'slug' => 'abdimas-uji',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Hibah Uji',
            'slug' => 'hibah-uji',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'grant_status' => GrantStatus::Awarded,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        Course::create([
            'profile_id' => $profile->id,
            'name' => 'Mata Kuliah Uji',
            'slug' => 'mata-kuliah-uji',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'HKI Uji',
            'slug' => 'hki-uji',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Granted,
            'creator' => 'Dr. Utama',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Uji',
            'slug' => 'proyek-uji',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Proyek publik.',
            'portfolio_visibility' => PortfolioVisibility::Public,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        Certification::create([
            'profile_id' => $profile->id,
            'record_type' => CertificationRecordType::Certification,
            'title' => 'Sertifikasi Uji',
            'issuer' => 'BNSP',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $idResponse = $this->get('/id')->assertOk();
        foreach ([
            'Statistik Aktivitas Akademik',
            'Publikasi Ilmiah',
            'Penelitian',
            'Pengabdian',
            'Hibah Didanai',
            'Mata Kuliah',
            'HKI',
            'Karya Digital Publik',
            'Sertifikasi &amp; Pelatihan',
            route('publications.index', ['locale' => 'id']),
            route('tridarma.research.index', ['locale' => 'id']),
            route('tridarma.service.index', ['locale' => 'id']),
            route('tridarma.grants.index', ['locale' => 'id', 'grant_status' => 'awarded']),
            route('tridarma.teaching', ['locale' => 'id']),
            route('professional.hki', ['locale' => 'id']),
            route('digital-works.index', ['locale' => 'id']),
            route('professional.certifications', ['locale' => 'id']),
        ] as $expected) {
            $idResponse->assertSee($expected, false);
        }

        $enResponse = $this->get('/en')->assertOk();
        foreach ([
            'Academic Activity Overview',
            'Publications',
            'Research',
            'Community Service',
            'Awarded Grants',
            'Courses',
            'Intellectual Property',
            'Public Digital Works',
            'Certifications &amp; Training',
            route('publications.index', ['locale' => 'en']),
            route('tridarma.research.index', ['locale' => 'en']),
            route('tridarma.service.index', ['locale' => 'en']),
            route('tridarma.grants.index', ['locale' => 'en', 'grant_status' => 'awarded']),
            route('tridarma.teaching', ['locale' => 'en']),
            route('professional.hki', ['locale' => 'en']),
            route('digital-works.index', ['locale' => 'en']),
            route('professional.certifications', ['locale' => 'en']),
        ] as $expected) {
            $enResponse->assertSee($expected, false);
        }

        // Disable via Filament SiteSettingResource -> statistics section hidden.
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm(['show_home_statistics' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($settings->fresh()->show_home_statistics);

        $this->get('/id')
            ->assertOk()
            ->assertDontSee('Statistik Aktivitas Akademik');

        $this->get('/en')
            ->assertOk()
            ->assertDontSee('Academic Activity Overview');
    }
}

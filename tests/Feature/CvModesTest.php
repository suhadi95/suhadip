<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DigitalProjectType;
use App\Enums\EditorialRole;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Enums\TranslationStatus;
use App\Filament\Resources\ProfileResource\Pages\EditProfile;
use App\Filament\Resources\SiteSettingResource\Pages\EditSiteSetting;
use App\Models\AcademicPosition;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\ContentTranslation;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\EditorialExperience;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SiteSetting;
use App\Models\TeachingActivity;
use App\Models\User;
use App\Services\CurriculumVitaeService;
use App\Services\CvPdfGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CvModesTest extends TestCase
{
    use RefreshDatabase;

    private function createPrimaryProfile(): Profile
    {
        return Profile::create([
            'full_name' => 'Dr. Dosen CV',
            'slug' => 'dr-dosen-cv',
            'short_bio' => 'Peneliti dan pengajar sistem informasi.',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_mode_resolution_defaults_to_full_handles_invalid_and_respects_site_settings(): void
    {
        $profile = $this->createPrimaryProfile();
        $settings = SiteSetting::create([
            'site_name' => 'Portofolio',
            'default_cv_mode' => 'full',
        ]);

        // Create 10 published publications; brief shows 8, full shows 10.
        for ($i = 1; $i <= 10; $i++) {
            Publication::create([
                'profile_id' => $profile->id,
                'title' => "Publikasi Nomor {$i}",
                'slug' => "publikasi-nomor-{$i}",
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2020 + ($i % 5),
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Default is full (10 items).
        $this->get('/id/curriculum-vitae')
            ->assertOk()
            ->assertDontSee('Curriculum Vitae Ringkas')
            ->assertSee('Publikasi Nomor 10');

        // Invalid mode falls back to full.
        $this->get('/id/curriculum-vitae?mode=invalid')
            ->assertOk()
            ->assertDontSee('Dokumen ini merupakan ringkasan terkurasi.')
            ->assertSee('Publikasi Nomor 10');

        // Explicit mode=brief shows brief version (8 items) without brief badge label.
        $this->get('/id/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertDontSee('Curriculum Vitae Ringkas')
            ->assertSee('Dokumen ini merupakan ringkasan terkurasi.')
            ->assertDontSee('Publikasi Nomor 10');

        // Update default_cv_mode to brief via Filament SiteSettingResource + validate invalid value.
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm(['default_cv_mode' => 'invalid_mode'])
            ->call('save')
            ->assertHasFormErrors(['default_cv_mode']);

        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm(['default_cv_mode' => 'brief'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('brief', $settings->fresh()->default_cv_mode);

        // Now visiting without ?mode defaults to brief, while ?mode=full still shows full.
        $this->get('/id/curriculum-vitae')
            ->assertOk()
            ->assertDontSee('Curriculum Vitae Ringkas')
            ->assertSee('Dokumen ini merupakan ringkasan terkurasi.');

        $this->get('/id/curriculum-vitae?mode=full')
            ->assertOk()
            ->assertDontSee('Dokumen ini merupakan ringkasan terkurasi.')
            ->assertSee('Publikasi Nomor 10');
    }

    public function test_brief_cv_enforces_all_section_limits_featured_priority_fallback_and_profile_isolation(): void
    {
        $primary = $this->createPrimaryProfile();
        $other = Profile::create([
            'full_name' => 'Dr. Profil Lain',
            'slug' => 'dr-profil-lain',
            'is_primary' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // Cross-profile publication (must never appear).
        Publication::create([
            'profile_id' => $other->id,
            'title' => 'Publikasi Profil Lain Rahasia',
            'slug' => 'publikasi-profil-lain-rahasia',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured_in_brief_cv' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // Expertise (limit 8) - create 10
        for ($i = 1; $i <= 10; $i++) {
            Expertise::create([
                'profile_id' => $primary->id,
                'name' => "Keahlian {$i}",
                'slug' => "keahlian-{$i}",
                'sort_order' => $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Education (limit 5) - create 7
        for ($i = 1; $i <= 7; $i++) {
            Education::create([
                'profile_id' => $primary->id,
                'degree_level' => 'S1',
                'field_of_study' => "Studi {$i}",
                'institution' => 'Univ',
                'sort_order' => $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // AcademicPosition (limit 3) - create 5
        for ($i = 1; $i <= 5; $i++) {
            AcademicPosition::create([
                'profile_id' => $primary->id,
                'position_title' => "Jabatan {$i}",
                'institution' => 'Univ',
                'tmt_date' => '2024-01-01',
                'sort_order' => $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Experience (limit 5): 2 featured + 5 non-featured -> 2 featured + 3 non-featured fallback = 5
        for ($i = 1; $i <= 7; $i++) {
            Experience::create([
                'profile_id' => $primary->id,
                'title' => "Pengalaman {$i}",
                'organization' => 'Org',
                'sort_order' => $i,
                'featured_in_brief_cv' => $i >= 6, // 6 & 7 featured
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // EditorialExperience (limit 4) - create 6 (none featured -> pure fallback)
        for ($i = 1; $i <= 6; $i++) {
            EditorialExperience::create([
                'profile_id' => $primary->id,
                'journal_name' => "Jurnal Ed {$i}",
                'role' => EditorialRole::Reviewer,
                'start_year' => 2020 + $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // TeachingActivity (limit 6) - create 8
        for ($i = 1; $i <= 8; $i++) {
            TeachingActivity::create([
                'profile_id' => $primary->id,
                'course_title' => "Kuliah {$i}",
                'academic_year' => '2025/2026',
                'semester' => 'ganjil',
                'featured_in_brief_cv' => $i === 1,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Research (limit 5) - create 7
        for ($i = 1; $i <= 7; $i++) {
            Research::create([
                'profile_id' => $primary->id,
                'title' => "Riset {$i}",
                'slug' => "riset-{$i}",
                'start_year' => 2020 + $i,
                'featured_in_brief_cv' => $i === 1,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // CommunityService (limit 5) - create 7
        for ($i = 1; $i <= 7; $i++) {
            CommunityService::create([
                'profile_id' => $primary->id,
                'title' => "Abdimas {$i}",
                'slug' => "abdimas-{$i}",
                'start_year' => 2020 + $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Publications (limit 8): 10 featured -> capped at 8! Plus 2 non-featured.
        for ($i = 1; $i <= 12; $i++) {
            Publication::create([
                'profile_id' => $primary->id,
                'title' => "Publikasi {$i}",
                'slug' => "publikasi-limit-{$i}",
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2010 + $i,
                'featured' => $i === 12, // homepage flag must not affect brief CV
                'featured_in_brief_cv' => $i <= 10,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // FundingGrant (limit 5): 7 awarded + 1 proposal (proposal excluded)
        for ($i = 1; $i <= 7; $i++) {
            FundingGrant::create([
                'profile_id' => $primary->id,
                'title' => "Hibah {$i}",
                'slug' => "hibah-limit-{$i}",
                'grant_type' => GrantType::Research,
                'funding_agency' => 'DRTPM',
                'award_year' => 2018 + $i,
                'grant_status' => GrantStatus::Awarded,
                'featured_in_brief_cv' => $i === 1,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }
        FundingGrant::create([
            'profile_id' => $primary->id,
            'title' => 'Proposal Tidak Boleh Tampil',
            'slug' => 'proposal-tidak-tampil',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'award_year' => 2026,
            'grant_status' => GrantStatus::ProposalSubmitted,
            'featured_in_brief_cv' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // IntellectualProperty (limit 5) - create 7
        for ($i = 1; $i <= 7; $i++) {
            IntellectualProperty::create([
                'profile_id' => $primary->id,
                'title' => "HKI {$i}",
                'slug' => "hki-limit-{$i}",
                'ip_type' => IpType::Copyright,
                'legal_status' => IpLegalStatus::Granted,
                'creator' => 'Dr. Dosen CV',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Certifications (limit 4) - create 6
        for ($i = 1; $i <= 6; $i++) {
            Certification::create([
                'profile_id' => $primary->id,
                'record_type' => CertificationRecordType::Certification,
                'title' => "Sertifikasi {$i}",
                'issuer' => 'BNSP',
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        // Awards (limit 4) - create 6
        for ($i = 1; $i <= 6; $i++) {
            Award::create([
                'profile_id' => $primary->id,
                'title' => "Penghargaan {$i}",
                'slug' => "penghargaan-limit-{$i}",
                'awarding_body' => 'Univ',
                'award_year' => 2020 + $i,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        $service = app(CurriculumVitaeService::class);

        $brief = $service->build(CurriculumVitaeService::MODE_BRIEF);
        $this->assertCount(8, $brief['expertises']);
        $this->assertCount(5, $brief['educations']);
        $this->assertCount(3, $brief['academicPositions']);
        $this->assertCount(5, $brief['experiences']);
        $this->assertSame(['Pengalaman 6', 'Pengalaman 7'], $brief['experiences']->take(2)->pluck('title')->all());
        $this->assertCount(4, $brief['editorialExperiences']);
        $this->assertCount(6, $brief['teachingActivities']);
        $this->assertSame('Kuliah 1', $brief['teachingActivities']->first()->course_title);
        $this->assertCount(5, $brief['researches']);
        $this->assertSame('Riset 1', $brief['researches']->first()->title);
        $this->assertCount(5, $brief['communityServices']);
        $this->assertCount(8, $brief['publications']);
        $this->assertTrue($brief['publications']->every(fn ($p) => $p->featured_in_brief_cv === true));
        $this->assertFalse($brief['publications']->contains('title', 'Publikasi Profil Lain Rahasia'));
        $this->assertCount(5, $brief['fundingGrants']);
        $this->assertSame('Hibah 1', $brief['fundingGrants']->first()->title);
        $this->assertFalse($brief['fundingGrants']->contains('title', 'Proposal Tidak Boleh Tampil'));
        $this->assertCount(5, $brief['intellectualProperties']);
        $this->assertCount(4, $brief['certifications']);
        $this->assertCount(4, $brief['awards']);

        // Full CV returns ALL eligible records regardless of featured_in_brief_cv.
        $full = $service->build(CurriculumVitaeService::MODE_FULL);
        $this->assertCount(10, $full['expertises']);
        $this->assertCount(7, $full['educations']);
        $this->assertCount(5, $full['academicPositions']);
        $this->assertCount(7, $full['experiences']);
        $this->assertCount(6, $full['editorialExperiences']);
        $this->assertCount(8, $full['teachingActivities']);
        $this->assertCount(7, $full['researches']);
        $this->assertCount(7, $full['communityServices']);
        $this->assertCount(12, $full['publications']);
        $this->assertCount(7, $full['fundingGrants']);
        $this->assertCount(7, $full['intellectualProperties']);
        $this->assertCount(6, $full['certifications']);
        $this->assertCount(6, $full['awards']);
    }

    public function test_brief_cv_renders_cleanly_when_no_published_profile_exists(): void
    {
        $draftProfile = Profile::create([
            'full_name' => 'Dr. Draft CV',
            'slug' => 'dr-draft-cv',
            'is_primary' => true,
            'status' => ContentStatus::Draft,
        ]);

        Publication::create([
            'profile_id' => $draftProfile->id,
            'title' => 'Publikasi Profil Draft',
            'slug' => 'publikasi-profil-draft',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->get('/id/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertSee('Profil Akademik Belum Dipublikasikan')
            ->assertDontSee('Dr. Draft CV')
            ->assertDontSee('Publikasi Profil Draft');
    }

    public function test_teaching_anti_duplication_and_course_fallback_with_featured_priority(): void
    {
        $profile = $this->createPrimaryProfile();
        $otherProfile = Profile::create([
            'full_name' => 'Dr. Lain Pengajaran',
            'slug' => 'dr-lain-pengajaran',
            'is_primary' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // Published TeachingActivity belonging to another profile must NOT hide primary profile's Course fallback.
        TeachingActivity::create([
            'profile_id' => $otherProfile->id,
            'course_title' => 'Kuliah Profil Lain',
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        for ($i = 1; $i <= 8; $i++) {
            Course::create([
                'profile_id' => $profile->id,
                'name' => "Mata Kuliah {$i}",
                'slug' => "mata-kuliah-{$i}",
                'featured_in_brief_cv' => $i === 8,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        $service = app(CurriculumVitaeService::class);

        // When no TeachingActivity exists for primary profile, Course fallback is used and respects featured + limit 6.
        $briefFallback = $service->build(CurriculumVitaeService::MODE_BRIEF);
        $this->assertTrue($briefFallback['teachingActivities']->isEmpty());
        $this->assertCount(6, $briefFallback['courses']);
        $this->assertSame('Mata Kuliah 8', $briefFallback['courses']->first()->name);
        $this->assertFalse($briefFallback['teachingActivities']->contains('course_title', 'Kuliah Profil Lain'));

        // Add published TeachingActivity -> Course must no longer be included (no duplication).
        TeachingActivity::create([
            'profile_id' => $profile->id,
            'course_title' => 'Pengajaran Aktif',
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $briefWithTeaching = $service->build(CurriculumVitaeService::MODE_BRIEF);
        $this->assertCount(1, $briefWithTeaching['teachingActivities']);
        $this->assertTrue($briefWithTeaching['courses']->isEmpty());

        $fullWithTeaching = $service->build(CurriculumVitaeService::MODE_FULL);
        $this->assertCount(1, $fullWithTeaching['teachingActivities']);
        $this->assertTrue($fullWithTeaching['courses']->isEmpty());
    }

    public function test_bilingual_cv_modes_print_layout_and_static_cv_endpoint_regression(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('local')->put('private/profiles/cv/secret.pdf', '%PDF-1.4 secret');
        Storage::disk('public')->put('profiles/cv-public/public.pdf', '%PDF-1.4 public');

        $profile = Profile::create([
            'full_name' => 'Dr. Bilingual CV',
            'slug' => 'dr-bilingual-cv',
            'short_bio' => 'Ringkasan Indonesia.',
            'public_cv_path' => 'profiles/cv-public/public.pdf',
            'private_cv_path' => 'private/profiles/cv/secret.pdf',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $pub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Judul Asli Publikasi',
            'slug' => 'judul-asli-publikasi',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'featured_in_brief_cv' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        ContentTranslation::create([
            'translatable_type' => Publication::class,
            'translatable_id' => $pub->id,
            'locale' => 'en',
            'field' => 'translated_title',
            'value' => 'Translated Companion Title',
            'status' => TranslationStatus::Reviewed,
            'translated_at' => now(),
        ]);

        // Indonesian Brief & Full CV
        $idBrief = $this->get('/id/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertSee('CV Ringkas')
            ->assertSee('CV Lengkap')
            ->assertDontSee('Curriculum Vitae Ringkas')
            ->assertSee('window.print()', false)
            ->assertSee('cv-sheet', false)
            ->assertSee('no-print', false)
            ->assertSee('/en/curriculum-vitae?mode=brief', false)
            ->assertSee('/id/curriculum-vitae?mode=full', false)
            ->assertDontSee('secret.pdf');
        $idBrief->assertSee('Judul Asli Publikasi');

        // English Brief & Full CV
        $this->get('/en/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertSee('Brief CV')
            ->assertSee('Full CV')
            ->assertDontSee('Brief Curriculum Vitae')
            ->assertSee('Translated Companion Title')
            ->assertSee('/id/curriculum-vitae?mode=brief', false)
            ->assertSee('/en/curriculum-vitae?mode=full', false);

        $this->get('/en/curriculum-vitae?mode=full')
            ->assertOk()
            ->assertDontSee('Brief Curriculum Vitae');

        // Print A4 CSS rules remain intact in resources/css/app.css.
        $css = file_get_contents(resource_path('css/app.css'));
        $this->assertIsString($css);
        $this->assertStringContainsString('size: A4 portrait', $css);
        $this->assertStringContainsString('.no-print', $css);

        // /cv endpoint serves generated PDF and never exposes private_cv_path.
        app(CvPdfGeneratorService::class)->sync(CurriculumVitaeService::MODE_FULL);
        $this->get('/cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_both_brief_and_full_cv_display_academic_statistics_matching_home_logic(): void
    {
        $profile = $this->createPrimaryProfile();
        $otherProfile = Profile::create([
            'full_name' => 'Other Academic',
            'slug' => 'other-academic-stats',
            'is_primary' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // 2 published primary publications + 1 draft + 1 other-profile
        for ($i = 1; $i <= 2; $i++) {
            Publication::create([
                'profile_id' => $profile->id,
                'title' => "Stat Pub {$i}",
                'slug' => "stat-pub-{$i}",
                'publication_type' => PublicationType::JournalArticle,
                'publication_year' => 2026,
                'status' => ContentStatus::Published,
                'published_at' => now()->subHour(),
            ]);
        }

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Draft Stat Pub',
            'slug' => 'draft-stat-pub',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Draft,
        ]);

        Publication::create([
            'profile_id' => $otherProfile->id,
            'title' => 'Other Profile Stat Pub',
            'slug' => 'other-profile-stat-pub',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // 1 awarded grant + 1 proposal grant (excluded)
        FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Awarded Stat Grant',
            'slug' => 'awarded-stat-grant',
            'grant_type' => GrantType::Research,
            'grant_status' => GrantStatus::Awarded,
            'funding_agency' => 'Kemdikbud',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Proposal Stat Grant',
            'slug' => 'proposal-stat-grant',
            'grant_type' => GrantType::Research,
            'grant_status' => GrantStatus::ProposalSubmitted,
            'funding_agency' => 'Kemdikbud',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        // 1 public digital project + 1 private digital project (excluded)
        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Public Stat App',
            'slug' => 'public-stat-app',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Public summary.',
            'portfolio_visibility' => PortfolioVisibility::Public,
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Private Stat App',
            'slug' => 'private-stat-app',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Private summary.',
            'portfolio_visibility' => PortfolioVisibility::Private,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $briefData = app(CurriculumVitaeService::class)->build(CurriculumVitaeService::MODE_BRIEF);
        $this->assertTrue($briefData['hasAcademicStats']);
        $counts = collect($briefData['academicStats'])->pluck('count', 'key');
        $this->assertSame(2, $counts['publications']);
        $this->assertSame(1, $counts['awarded_grants']);
        $this->assertSame(1, $counts['digital_works']);
        $this->assertSame(0, $counts['researches']);

        $fullData = app(CurriculumVitaeService::class)->build(CurriculumVitaeService::MODE_FULL);
        $this->assertTrue($fullData['hasAcademicStats']);
        $fullCounts = collect($fullData['academicStats'])->pluck('count', 'key');
        $this->assertSame(2, $fullCounts['publications']);
        $this->assertSame(1, $fullCounts['awarded_grants']);
        $this->assertSame(1, $fullCounts['digital_works']);
        $this->assertSame(0, $fullCounts['researches']);

        // Brief CV renders statistics in Indonesian and English
        $this->get('/id/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertSee(__('cv.sections.academic_stats', [], 'id'))
            ->assertSee(__('pages.home.stats.publications', [], 'id'))
            ->assertSee(__('pages.home.stats.digital_works', [], 'id'));

        $this->get('/en/curriculum-vitae?mode=brief')
            ->assertOk()
            ->assertSee(__('cv.sections.academic_stats', [], 'en'))
            ->assertSee(__('pages.home.stats.publications', [], 'en'))
            ->assertSee(__('pages.home.stats.digital_works', [], 'en'));

        // Full CV also renders the exact same academic statistics summary block in ID and EN
        $this->get('/id/curriculum-vitae?mode=full')
            ->assertOk()
            ->assertSee(__('cv.sections.academic_stats', [], 'id'))
            ->assertSee(__('pages.home.stats.publications', [], 'id'))
            ->assertSee(__('pages.home.stats.digital_works', [], 'id'));

        $this->get('/en/curriculum-vitae?mode=full')
            ->assertOk()
            ->assertSee(__('cv.sections.academic_stats', [], 'en'))
            ->assertSee(__('pages.home.stats.publications', [], 'en'))
            ->assertSee(__('pages.home.stats.digital_works', [], 'en'));
    }

    public function test_admin_can_sync_generated_cv_pdf_in_brief_or_full_mode_and_public_pages_show_last_updated_date(): void
    {
        Storage::fake('public');

        $profile = $this->createPrimaryProfile();
        $settings = SiteSetting::create([
            'site_name' => 'Academic Site',
            'download_cv_mode' => 'full',
        ]);

        // Before sync, /cv returns 404.
        $this->get('/cv')->assertNotFound();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        // Manual public_cv_path upload is removed from ProfileResource.
        Livewire::test(EditProfile::class, ['record' => $profile->getRouteKey()])
            ->assertFormFieldDoesNotExist('public_cv_path')
            ->assertFormFieldExists('private_cv_path');

        // Admin selects brief mode and clicks Sync CV PDF header action in EditSiteSetting.
        Livewire::test(EditSiteSetting::class, ['record' => $settings->getRouteKey()])
            ->fillForm(['download_cv_mode' => 'brief'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->callAction('sync_cv_pdf')
            ->assertNotified();

        $settings->refresh();
        $this->assertSame('brief', $settings->download_cv_mode);
        $this->assertNotNull($settings->generated_cv_updated_at);
        $this->assertNotNull($settings->generated_cv_id_path);
        $this->assertNotNull($settings->generated_cv_en_path);
        Storage::disk('public')->assertExists($settings->generated_cv_id_path);
        Storage::disk('public')->assertExists($settings->generated_cv_en_path);

        // /cv serves generated PDFs for both ID and EN.
        $this->get('/cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->get('/cv?locale=en')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Public CV pages show the formatted date directly inside the download button without "Terakhir diperbarui"/"Last updated".
        app()->setLocale('id');
        $expectedIdDate = $settings->generated_cv_updated_at->translatedFormat('j M Y');
        app()->setLocale('en');
        $expectedEnDate = $settings->generated_cv_updated_at->translatedFormat('j M Y');

        $this->get('/id/curriculum-vitae')
            ->assertOk()
            ->assertSee($expectedIdDate)
            ->assertDontSee('Terakhir diperbarui');

        $this->get('/en/curriculum-vitae')
            ->assertOk()
            ->assertSee($expectedEnDate)
            ->assertDontSee('Last updated');
    }
}

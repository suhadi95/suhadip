<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DevelopmentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\EditorialRole;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Models\AcademicPosition;
use App\Models\Article;
use App\Models\Author;
use App\Models\Award;
use App\Models\Category;
use App\Models\Certification;
use App\Models\CommunityService;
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
use App\Models\SocialLink;
use App\Models\Tag;
use App\Models\TeachingActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_canonical_routes_render_when_empty(): void
    {
        foreach ([
            '/',
            '/profil',
            '/profil/pendidikan',
            '/profil/pengalaman',
            '/profil/jabatan-akademik',
            '/profil/keahlian',
            '/tridarma',
            '/tridarma/pengajaran',
            '/tridarma/penelitian',
            '/tridarma/pengabdian',
            '/tridarma/hibah',
            '/publikasi',
            '/portofolio-profesional',
            '/portofolio-profesional/editor-reviewer',
            '/portofolio-profesional/hki',
            '/portofolio-profesional/sertifikasi',
            '/portofolio-profesional/penghargaan',
            '/karya-digital',
            '/artikel',
            '/kontak',
        ] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertDontSee('&amp;amp;', false);
        }
    }

    public function test_cv_endpoint_handles_missing_public_cv_gracefully_and_never_serves_private_cv(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Storage::disk('local')->put('private/profiles/cv/private-only.pdf', '%PDF-1.4 private');

        $profile = Profile::create([
            'full_name' => 'Dr. Contoh CV',
            'slug' => 'dr-contoh-cv',
            'private_cv_path' => 'private/profiles/cv/private-only.pdf',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->get('/cv')
            ->assertNotFound()
            ->assertSee('CV Publik Belum Tersedia');

        Storage::disk('public')->put('profiles/cv-public/public-cv.pdf', '%PDF-1.4 public');
        $profile->update(['public_cv_path' => 'profiles/cv-public/public-cv.pdf']);

        $this->get('/cv')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_published_visibility_privacy_and_filtering_on_public_pages(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi Terverifikasi',
            'slug' => 'dr-akademisi-terverifikasi',
            'headline' => 'Peneliti Rekayasa Perangkat Lunak',
            'affiliation' => 'Universitas Nusantara',
            'short_bio' => 'Fokus pada rekayasa perangkat lunak dan sistem informasi.',
            'public_email' => 'kontak@example.test',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        SiteSetting::create([
            'site_name' => 'Portofolio Dr. Akademisi',
            'public_contact_email' => 'publik@example.test',
        ]);

        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'orcid',
            'label' => 'ORCID Resmi',
            'url' => 'https://orcid.org/0000-0001-0000-0000',
            'is_verified' => true,
            'is_visible' => true,
            'show_in_contact' => true,
            'show_in_footer' => true,
        ]);

        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'other',
            'label' => 'Tautan Privat',
            'url' => 'https://private.example.invalid',
            'is_verified' => false,
            'is_visible' => false,
            'show_in_contact' => true,
        ]);

        Education::create([
            'profile_id' => $profile->id,
            'degree_level' => 'S3',
            'field_of_study' => 'Ilmu Komputer',
            'institution' => 'Institut Teknologi Contoh',
            'start_year' => 2018,
            'end_year' => 2022,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'title' => 'Peneliti Utama',
            'organization' => 'Pusat Studi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        AcademicPosition::create([
            'profile_id' => $profile->id,
            'position_title' => 'Lektor',
            'institution' => 'Universitas Nusantara',
            'tmt_date' => '2024-01-01',
            'is_current' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Expertise::create([
            'profile_id' => $profile->id,
            'name' => 'Arsitektur Perangkat Lunak',
            'slug' => 'arsitektur-perangkat-lunak',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $course = Course::create([
            'profile_id' => $profile->id,
            'code' => 'IF401',
            'name' => 'Rekayasa Kebutuhan',
            'slug' => 'rekayasa-kebutuhan',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        TeachingActivity::create([
            'profile_id' => $profile->id,
            'course_id' => $course->id,
            'course_title' => 'Rekayasa Kebutuhan',
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'role' => 'Pengampu',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $researchPub = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Publik Terverifikasi',
            'slug' => 'riset-publik-terverifikasi',
            'role' => 'Ketua',
            'start_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $researchDraft = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Draft Rahasia',
            'slug' => 'riset-draft-rahasia',
            'role' => 'Ketua',
            'status' => ContentStatus::Draft,
        ]);

        $servicePub = CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Pengabdian Publik',
            'slug' => 'pengabdian-publik',
            'role' => 'Ketua',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $grantHiddenAmount = FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Hibah Privat Nominal',
            'slug' => 'hibah-privat-nominal',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'award_year' => 2025,
            'role' => 'Ketua',
            'amount' => 99000000,
            'show_amount_publicly' => false,
            'grant_status' => GrantStatus::Awarded,
            'private_contract_number' => 'KONTRAK-RAHASIA-001',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $author1 = Author::create(['full_name' => 'Penulis Satu', 'slug' => 'penulis-satu']);
        $author2 = Author::create(['full_name' => 'Penulis Dua', 'slug' => 'penulis-dua']);

        $pub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Artikel Ilmiah Terbit',
            'slug' => 'artikel-ilmiah-terbit',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'journal_or_publisher' => 'Jurnal Sistem',
            'indexing_label' => 'SINTA 2',
            'is_indexing_verified' => true,
            'abstract' => 'Abstrak rahasia tidak tampil.',
            'show_abstract_publicly' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $pub->authors()->attach([
            $author2->id => ['author_order' => 2],
            $author1->id => ['author_order' => 1],
        ]);

        $pubScheduled = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Jadwal Masa Depan',
            'slug' => 'publikasi-jadwal-masa-depan',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'status' => ContentStatus::Published,
            'published_at' => now()->addDays(2),
        ]);

        EditorialExperience::create([
            'profile_id' => $profile->id,
            'journal_name' => 'Jurnal Editorial Publik',
            'role' => EditorialRole::Reviewer,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'Hak Cipta Perangkat Lunak Publik',
            'slug' => 'hak-cipta-perangkat-lunak-publik',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Registered,
            'creator' => 'Dr. Akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Certification::create([
            'profile_id' => $profile->id,
            'record_type' => CertificationRecordType::Training,
            'title' => 'Pelatihan Arsitektur Bersih',
            'issuer' => 'Lembaga Sertifikasi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Award::create([
            'profile_id' => $profile->id,
            'title' => 'Penghargaan Karya Riset',
            'slug' => 'penghargaan-karya-riset',
            'awarding_body' => 'Asosiasi Akademik',
            'award_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $localProject = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Alat Desktop Lokal',
            'slug' => 'alat-desktop-lokal',
            'project_type' => DigitalProjectType::DesktopApp,
            'summary' => 'Berjalan lokal tanpa URL demo.',
            'development_status' => DevelopmentStatus::Completed,
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'app_url' => 'https://should-not-show-button.example.test',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $unlistedProject = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Unlisted',
            'slug' => 'proyek-unlisted',
            'project_type' => DigitalProjectType::Prototype,
            'summary' => 'Hanya lewat tautan langsung.',
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Restricted,
            'portfolio_visibility' => PortfolioVisibility::Unlisted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $privateProject = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Privat',
            'slug' => 'proyek-privat',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Tidak boleh tampil publik.',
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Internal,
            'portfolio_visibility' => PortfolioVisibility::Private,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $category = Category::create(['name' => 'Teknologi', 'slug' => 'teknologi']);
        $tag = Tag::create(['name' => 'Arsitektur', 'slug' => 'arsitektur']);

        $article = Article::create([
            'profile_id' => $profile->id,
            'category_id' => $category->id,
            'title' => 'Artikel Publik Aman',
            'slug' => 'artikel-publik-aman',
            'excerpt' => 'Ringkasan artikel.',
            'content' => '<p>Konten aman.</p><script>alert(1)</script>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $article->tags()->attach($tag);

        $this->get('/')
            ->assertOk()
            ->assertSee('Dr. Akademisi Terverifikasi')
            ->assertDontSee('Riset Draft Rahasia')
            ->assertDontSee('Publikasi Jadwal Masa Depan');

        $this->get('/tridarma/penelitian/'.$researchPub->slug)->assertOk();
        $this->get('/tridarma/penelitian/'.$researchDraft->slug)->assertNotFound();
        $this->get('/tridarma/pengabdian/'.$servicePub->slug)->assertOk();

        $this->get('/tridarma/hibah/'.$grantHiddenAmount->slug)
            ->assertOk()
            ->assertDontSee('99.000.000')
            ->assertDontSee('KONTRAK-RAHASIA-001');

        $this->get('/publikasi?q=Artikel')
            ->assertOk()
            ->assertSee('Artikel Ilmiah Terbit')
            ->assertSee('Penulis Satu, Penulis Dua')
            ->assertDontSee('Publikasi Jadwal Masa Depan');

        $this->get('/publikasi/'.$pub->slug)
            ->assertOk()
            ->assertSee('SINTA 2')
            ->assertDontSee('Abstrak rahasia tidak tampil.');

        $this->get('/publikasi/'.$pubScheduled->slug)->assertNotFound();

        $this->get('/karya-digital')
            ->assertOk()
            ->assertSee('Alat Desktop Lokal')
            ->assertDontSee('Proyek Unlisted')
            ->assertDontSee('Proyek Privat')
            ->assertDontSee('Buka Aplikasi');

        $this->get('/karya-digital/'.$localProject->slug)
            ->assertOk()
            ->assertDontSee('Buka Aplikasi');
        $this->get('/karya-digital/'.$unlistedProject->slug)->assertOk();
        $this->get('/karya-digital/'.$privateProject->slug)->assertNotFound();

        $this->get('/artikel?category=teknologi')
            ->assertOk()
            ->assertSee('Artikel Publik Aman');

        $this->get('/artikel/'.$article->slug)
            ->assertOk()
            ->assertSee('Konten aman.')
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('publik@example.test')
            ->assertSee('ORCID Resmi')
            ->assertDontSee('Tautan Privat')
            ->assertDontSee('<form', false);
    }
}

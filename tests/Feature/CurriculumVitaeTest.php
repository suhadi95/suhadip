<?php

namespace Tests\Feature;

use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\EditorialRole;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Enums\PublicationType;
use App\Enums\SocialMediaPlatform;
use App\Models\AcademicPosition;
use App\Models\Author;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\EditorialExperience;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SocialLink;
use App\Models\SocialMediaAccount;
use App\Models\TeachingActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumVitaeTest extends TestCase
{
    use RefreshDatabase;

    public function test_curriculum_vitae_renders_cleanly_when_empty_and_without_login(): void
    {
        $this->get(route('cv.show'))
            ->assertOk()
            ->assertSee('Curriculum Vitae')
            ->assertSee('Profil Akademik Belum Dipublikasikan')
            ->assertDontSee('Riwayat Pendidikan')
            ->assertDontSee('Publikasi Ilmiah');
    }

    public function test_curriculum_vitae_renders_only_published_public_data_and_hides_private_or_draft_records(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi CV',
            'academic_suffix' => 'M.Kom.',
            'slug' => 'dr-akademisi-cv',
            'headline' => 'Dosen Ilmu Komputer',
            'affiliation' => 'Universitas Contoh',
            'faculty' => 'Fakultas Teknik',
            'department' => 'Informatika',
            'short_bio' => 'Peneliti di bidang rekayasa perangkat lunak.',
            'public_email' => 'cv@contoh.ac.id',
            'orcid_id' => '0000-0001-2345-6789',
            'private_cv_path' => 'private/profiles/cv/secret-cv.pdf',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Expertise::create([
            'profile_id' => $profile->id,
            'name' => 'Rekayasa Perangkat Lunak',
            'slug' => 'rekayasa-perangkat-lunak',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Education::create([
            'profile_id' => $profile->id,
            'degree_level' => 'S3',
            'field_of_study' => 'Ilmu Komputer',
            'institution' => 'Institut Teknologi Contoh',
            'start_year' => 2018,
            'end_year' => 2022,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Education::create([
            'profile_id' => $profile->id,
            'degree_level' => 'S2',
            'field_of_study' => 'Pendidikan Draft Rahasia',
            'institution' => 'Universitas Draft',
            'status' => ContentStatus::Draft,
        ]);

        AcademicPosition::create([
            'profile_id' => $profile->id,
            'position_title' => 'Lektor',
            'rank_grade' => 'III/c',
            'institution' => 'Universitas Contoh',
            'tmt_date' => '2023-01-01',
            'is_current' => true,
            'decree_number' => 'SK-RAHASIA-999',
            'private_decree_path' => 'private/positions/sk-rahasia.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Experience::create([
            'profile_id' => $profile->id,
            'title' => 'Kepala Laboratorium',
            'organization' => 'Universitas Contoh',
            'experience_type' => 'academic',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        EditorialExperience::create([
            'profile_id' => $profile->id,
            'journal_name' => 'Jurnal Informatika Nusantara',
            'publisher' => 'Penerbit Akademik',
            'role' => EditorialRole::Reviewer,
            'start_year' => 2024,
            'is_current' => true,
            'private_evidence_path' => 'private/editorial/surat-tugas.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $course = Course::create([
            'profile_id' => $profile->id,
            'code' => 'IF301',
            'name' => 'Arsitektur Perangkat Lunak',
            'slug' => 'arsitektur-perangkat-lunak',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        TeachingActivity::create([
            'profile_id' => $profile->id,
            'course_id' => $course->id,
            'course_title' => 'Arsitektur Perangkat Lunak',
            'academic_year' => '2025/2026',
            'semester' => 'Ganjil',
            'program_study' => 'Informatika',
            'institution' => 'Universitas Contoh',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Research::create([
            'profile_id' => $profile->id,
            'title' => 'Penelitian Sistem Cerdas Terapan',
            'slug' => 'penelitian-sistem-cerdas',
            'role' => 'Ketua Peneliti',
            'start_year' => 2024,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Pendampingan Digitalisasi Sekolah',
            'slug' => 'pendampingan-digitalisasi-sekolah',
            'role' => 'Ketua Tim',
            'start_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $author = Author::create([
            'full_name' => 'Akademisi CV',
            'slug' => 'akademisi-cv',
            'is_owner' => true,
        ]);

        $pub = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Model Evaluasi Kualitas Perangkat Lunak',
            'slug' => 'model-evaluasi-kualitas',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'journal_or_publisher' => 'Jurnal Rekayasa Sistem',
            'doi' => '10.1234/jrs.2025.01',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);
        $pub->authors()->attach($author->id, ['author_order' => 1]);

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Draft Tidak Boleh Tampil',
            'slug' => 'publikasi-draft',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2025,
            'status' => ContentStatus::Draft,
        ]);

        FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Hibah Penelitian Terapan Diterima',
            'slug' => 'hibah-terapan-diterima',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'award_year' => 2025,
            'amount' => 150000000,
            'show_amount_publicly' => false,
            'grant_status' => GrantStatus::Awarded,
            'private_contract_number' => 'KONTRAK-RAHASIA-777',
            'private_contract_path' => 'private/grants/kontrak.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Proposal Hibah Masih Diajukan',
            'slug' => 'proposal-hibah-diajukan',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'award_year' => 2026,
            'grant_status' => GrantStatus::ProposalSubmitted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'Sistem Informasi Portofolio Akademik',
            'slug' => 'sistem-portofolio-akademik',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Granted,
            'creator' => 'Dr. Akademisi CV',
            'certificate_number' => 'EC00202512345',
            'private_certificate_path' => 'private/ip/sertifikat.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Certification::create([
            'profile_id' => $profile->id,
            'record_type' => CertificationRecordType::Certification,
            'title' => 'Sertifikasi Cloud Architecture',
            'issuer' => 'Lembaga Sertifikasi Nasional',
            'issue_date' => '2024-06-01',
            'private_certificate_path' => 'private/cert/sertifikat.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        Award::create([
            'profile_id' => $profile->id,
            'title' => 'Peneliti Terbaik Fakultas',
            'slug' => 'peneliti-terbaik-fakultas',
            'awarding_body' => 'Universitas Contoh',
            'award_year' => 2025,
            'private_evidence_path' => 'private/awards/piagam.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'google_scholar',
            'label' => 'Google Scholar',
            'url' => 'https://scholar.google.com/citations?user=cvtest',
            'is_verified' => true,
            'is_visible' => true,
            'show_in_footer' => true,
            'show_in_contact' => true,
            'sort_order' => 1,
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::LinkedIn,
            'label' => 'Dr. Akademisi CV',
            'url' => 'https://www.linkedin.com/in/akademisi-cv',
            'icon' => 'linkedin',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::Instagram,
            'label' => 'IG Nonaktif',
            'url' => 'https://instagram.com/nonaktif_cv',
            'icon' => 'instagram',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $response = $this->get(route('cv.show'));

        $response->assertOk()
            ->assertSee('Dr. Akademisi CV, M.Kom.')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('window.print()', false)
            ->assertSee('cv-sheet', false)
            ->assertSee('Ilmu Komputer')
            ->assertSee('Lektor (III/c)')
            ->assertSee('Kepala Laboratorium')
            ->assertSee('Jurnal Informatika Nusantara')
            ->assertSee('Arsitektur Perangkat Lunak')
            ->assertSee('Penelitian Sistem Cerdas Terapan')
            ->assertSee('Pendampingan Digitalisasi Sekolah')
            ->assertSee('Model Evaluasi Kualitas Perangkat Lunak')
            ->assertSee('10.1234/jrs.2025.01')
            ->assertSee('Hibah Penelitian Terapan Diterima')
            ->assertSee('Sistem Informasi Portofolio Akademik')
            ->assertSee('Sertifikasi Cloud Architecture')
            ->assertSee('Peneliti Terbaik Fakultas')
            ->assertSee('https://scholar.google.com/citations?user=cvtest')
            ->assertSee('https://www.linkedin.com/in/akademisi-cv')
            ->assertDontSee('Pendidikan Draft Rahasia')
            ->assertDontSee('Publikasi Draft Tidak Boleh Tampil')
            ->assertDontSee('Proposal Hibah Masih Diajukan')
            ->assertDontSee('https://instagram.com/nonaktif_cv')
            ->assertDontSee('SK-RAHASIA-999')
            ->assertDontSee('KONTRAK-RAHASIA-777')
            ->assertDontSee('150000000')
            ->assertDontSee('secret-cv.pdf')
            ->assertDontSee('sk-rahasia.pdf');
    }

    public function test_curriculum_vitae_renders_clickable_external_identity_links_and_print_scholar_url(): void
    {
        Profile::create([
            'full_name' => 'Suhadi Parman',
            'academic_suffix' => 'M.Kom.',
            'slug' => 'suhadi-parman',
            'orcid_id' => '0009-0005-3159-4002',
            'scopus_id' => '57190000001',
            'sinta_id' => '6794456',
            'google_scholar_url' => 'https://scholar.google.com/citations?hl=id&user=0N4FFn0AAAAJ&view_op=list_works&sortby=pubdate',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('cv.show'))
            ->assertOk()
            ->assertSee('href="https://orcid.org/0009-0005-3159-4002"', false)
            ->assertSee('href="https://www.scopus.com/authid/detail.uri?authorId=57190000001"', false)
            ->assertSee('href="https://sinta.kemdiktisaintek.go.id/authors/profile/6794456"', false)
            ->assertSee('href="https://scholar.google.com/citations?hl=id&amp;user=0N4FFn0AAAAJ&amp;view_op=list_works&amp;sortby=pubdate"', false)
            ->assertSee('>0N4FFn0AAAAJ</a>', false);
    }
}

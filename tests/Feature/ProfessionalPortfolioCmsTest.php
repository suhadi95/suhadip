<?php

namespace Tests\Feature;

use App\Enums\CertificationRecordType;
use App\Enums\ContentStatus;
use App\Enums\EditorialRole;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Filament\Resources\AwardResource;
use App\Filament\Resources\CertificationResource;
use App\Filament\Resources\CertificationResource\Pages\CreateCertification;
use App\Filament\Resources\EditorialExperienceResource;
use App\Filament\Resources\IntellectualPropertyResource;
use App\Models\Award;
use App\Models\Certification;
use App\Models\EditorialExperience;
use App\Models\IntellectualProperty;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfessionalPortfolioCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_professional_portfolio_models_and_enums(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $editorial = EditorialExperience::create([
            'profile_id' => $profile->id,
            'journal_name' => 'Jurnal Sistem Informasi',
            'publisher' => 'Penerbit Akademik',
            'role' => EditorialRole::Reviewer,
            'start_year' => 2024,
            'is_current' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $ip = IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'Aplikasi Katalog Riset',
            'slug' => 'aplikasi-katalog-riset',
            'ip_type' => IpType::Copyright,
            'legal_status' => IpLegalStatus::Registered,
            'creator' => 'Dr. Akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $cert = Certification::create([
            'profile_id' => $profile->id,
            'record_type' => CertificationRecordType::Training,
            'title' => 'Pelatihan Audit Keamanan Aplikasi',
            'issuer' => 'Lembaga Pelatihan',
            'issue_date' => '2025-07-10',
            'does_not_expire' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $award = Award::create([
            'profile_id' => $profile->id,
            'title' => 'Pemakalah Terbaik',
            'slug' => 'pemakalah-terbaik',
            'awarding_body' => 'Konferensi Nasional',
            'award_year' => 2025,
            'status' => ContentStatus::Draft,
        ]);

        $this->assertTrue($editorial->profile->is($profile));
        $this->assertSame(IpLegalStatus::Registered, $ip->legal_status);
        $this->assertSame(CertificationRecordType::Training, $cert->record_type);
        $this->assertFalse($award->isPublished());
        $this->assertCount(1, $profile->editorialExperiences);
        $this->assertCount(1, $profile->intellectualProperties);
        $this->assertCount(1, $profile->certifications);
        $this->assertCount(1, $profile->awards);
    }

    public function test_admin_can_access_and_create_certifications_and_private_evidence_is_protected(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/ip/certificates/hki.pdf', '%PDF-1.4 hki');

        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi-2',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $ip = IntellectualProperty::create([
            'profile_id' => $profile->id,
            'title' => 'Sistem Uji HKI',
            'slug' => 'sistem-uji-hki',
            'ip_type' => IpType::Patent,
            'legal_status' => IpLegalStatus::SubstantiveExamination,
            'creator' => 'Dr. Akademisi',
            'private_certificate_path' => 'private/ip/certificates/hki.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();

        $this->actingAs($admin);

        foreach ([
            EditorialExperienceResource::getUrl('index'),
            IntellectualPropertyResource::getUrl('index'),
            CertificationResource::getUrl('index'),
            AwardResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        Livewire::test(CreateCertification::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'record_type' => CertificationRecordType::Workshop->value,
                'title' => 'Lokakarya Kurikulum OBE',
                'issuer' => 'Asosiasi Prodi',
                'does_not_expire' => true,
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('certifications', [
            'title' => 'Lokakarya Kurikulum OBE',
            'record_type' => CertificationRecordType::Workshop->value,
        ]);

        $ipFileUrl = route('admin.private-files.ip-certificate', $ip);
        $this->actingAs($admin)->get($ipFileUrl)->assertOk();
        $this->actingAs($nonAdmin)->get($ipFileUrl)->assertForbidden();
        $this->actingAs($nonAdmin)->get(IntellectualPropertyResource::getUrl('index'))->assertForbidden();
    }
}

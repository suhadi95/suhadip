<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Filament\Resources\AcademicPositionResource;
use App\Filament\Resources\EducationResource;
use App\Filament\Resources\ExperienceResource;
use App\Filament\Resources\ExpertiseResource;
use App\Filament\Resources\ProfileResource;
use App\Filament\Resources\ProfileResource\Pages\CreateProfile;
use App\Filament\Resources\ProfileResource\Pages\ListProfiles;
use App\Models\AcademicPosition;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_relationships_and_published_scope(): void
    {
        $admin = User::factory()->admin()->create();

        $publishedProfile = Profile::create([
            'user_id' => $admin->id,
            'full_name' => 'Dr. Contoh Akademisi',
            'slug' => 'contoh-akademisi',
            'affiliation' => 'Universitas Contoh',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);

        $futureProfile = Profile::create([
            'full_name' => 'Profil Terjadwal',
            'slug' => 'profil-terjadwal',
            'status' => ContentStatus::Published,
            'published_at' => now()->addDay(),
        ]);

        $draftProfile = Profile::create([
            'full_name' => 'Profil Draft',
            'slug' => 'profil-draft',
            'status' => ContentStatus::Draft,
        ]);

        $archivedProfile = Profile::create([
            'full_name' => 'Profil Arsip',
            'slug' => 'profil-arsip',
            'status' => ContentStatus::Archived,
            'published_at' => now()->subDay(),
        ]);

        Education::create([
            'profile_id' => $publishedProfile->id,
            'degree_level' => 'S3',
            'field_of_study' => 'Ilmu Komputer',
            'institution' => 'Institut Contoh',
            'start_year' => 2018,
            'end_year' => 2022,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Experience::create([
            'profile_id' => $publishedProfile->id,
            'title' => 'Dosen Tetap',
            'organization' => 'Fakultas Teknik',
            'experience_type' => 'academic',
            'status' => ContentStatus::Draft,
        ]);

        AcademicPosition::create([
            'profile_id' => $publishedProfile->id,
            'position_title' => 'Lektor',
            'institution' => 'Universitas Contoh',
            'tmt_date' => '2023-01-01',
            'is_current' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        Expertise::create([
            'profile_id' => $publishedProfile->id,
            'name' => 'Rekayasa Perangkat Lunak',
            'slug' => 'rekayasa-perangkat-lunak',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->assertSame([$publishedProfile->id], Profile::published()->pluck('id')->all());
        $this->assertFalse($futureProfile->isPublished());
        $this->assertFalse($draftProfile->isPublished());
        $this->assertFalse($archivedProfile->isPublished());

        $this->assertCount(1, $publishedProfile->educations);
        $this->assertCount(1, $publishedProfile->experiences);
        $this->assertCount(1, $publishedProfile->academicPositions);
        $this->assertCount(1, $publishedProfile->expertises);
        $this->assertSame(0, $publishedProfile->experiences()->published()->count());
        $this->assertTrue($publishedProfile->user->is($admin));
    }

    public function test_admin_can_access_and_create_profile_resources(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        foreach ([
            ProfileResource::getUrl('index'),
            EducationResource::getUrl('index'),
            ExperienceResource::getUrl('index'),
            AcademicPositionResource::getUrl('index'),
            ExpertiseResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        Livewire::test(CreateProfile::class)
            ->fillForm([
                'full_name' => 'Budi Akademik',
                'slug' => 'budi-akademik',
                'affiliation' => 'Universitas Nusantara',
                'is_primary' => true,
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = Profile::where('slug', 'budi-akademik')->first();
        $this->assertNotNull($created);

        Livewire::test(ListProfiles::class)
            ->assertCanSeeTableRecords([$created]);
    }

    public function test_non_admin_cannot_access_profile_resources_or_private_files(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/profiles/cv/cv-rahasia.pdf', '%PDF-1.4 test');
        Storage::disk('local')->put('private/academic-positions/sk-jabatan.pdf', '%PDF-1.4 sk');

        $profile = Profile::create([
            'full_name' => 'Pemilik Portofolio',
            'slug' => 'pemilik-portofolio',
            'private_cv_path' => 'private/profiles/cv/cv-rahasia.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);

        $position = AcademicPosition::create([
            'profile_id' => $profile->id,
            'position_title' => 'Lektor',
            'institution' => 'Universitas Contoh',
            'tmt_date' => '2024-01-01',
            'private_decree_path' => 'private/academic-positions/sk-jabatan.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);

        $nonAdmin = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $cvRoute = route('admin.private-files.profile-cv', $profile);
        $decreeRoute = route('admin.private-files.position-decree', $position);

        $this->get($cvRoute)->assertRedirect('/admin/login');
        $this->get($decreeRoute)->assertRedirect('/admin/login');

        $this->actingAs($nonAdmin)->get($cvRoute)->assertForbidden();
        $this->actingAs($nonAdmin)->get($decreeRoute)->assertForbidden();
        $this->actingAs($nonAdmin)->get(ProfileResource::getUrl('index'))->assertForbidden();

        $this->actingAs($admin)->get($cvRoute)->assertOk();
        $this->actingAs($admin)->get($decreeRoute)->assertOk();
    }
}

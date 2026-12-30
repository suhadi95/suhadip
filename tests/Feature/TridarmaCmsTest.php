<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Filament\Resources\CommunityServiceResource;
use App\Filament\Resources\CommunityServiceResource\Pages\EditCommunityService;
use App\Filament\Resources\CommunityServiceResource\RelationManagers\MembersRelationManager as ServiceMembersRelationManager;
use App\Filament\Resources\CourseResource;
use App\Filament\Resources\FundingGrantResource;
use App\Filament\Resources\FundingGrantResource\Pages\CreateFundingGrant;
use App\Filament\Resources\ResearchResource;
use App\Filament\Resources\ResearchResource\Pages\EditResearch;
use App\Filament\Resources\ResearchResource\RelationManagers\MembersRelationManager as ResearchMembersRelationManager;
use App\Filament\Resources\TeachingActivityResource;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\FundingGrant;
use App\Models\Profile;
use App\Models\Research;
use App\Models\ResearchMember;
use App\Models\ServiceMember;
use App\Models\TeachingActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TridarmaCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tridarma_relationships_and_grant_status_separation(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $course = Course::create([
            'profile_id' => $profile->id,
            'code' => 'IF301',
            'name' => 'Arsitektur Perangkat Lunak',
            'slug' => 'arsitektur-perangkat-lunak',
            'level' => 'S1',
            'credits' => 3,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $teaching = TeachingActivity::create([
            'profile_id' => $profile->id,
            'course_id' => $course->id,
            'course_title' => $course->name,
            'academic_year' => '2025/2026',
            'semester' => 'ganjil',
            'role' => 'Koordinator',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $research = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Sistem Informasi Akademik Terpercaya',
            'slug' => 'sistem-informasi-akademik-terpercaya',
            'role' => 'Ketua',
            'start_year' => 2025,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $memberTwo = ResearchMember::create([
            'research_id' => $research->id,
            'name' => 'Anggota Kedua',
            'role' => 'Anggota',
            'sort_order' => 2,
        ]);

        $memberOne = ResearchMember::create([
            'research_id' => $research->id,
            'name' => 'Anggota Pertama',
            'role' => 'Ketua',
            'sort_order' => 1,
        ]);

        $service = CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Pendampingan Literasi Digital Sekolah',
            'slug' => 'pendampingan-literasi-digital-sekolah',
            'role' => 'Ketua',
            'partner' => 'SMK Contoh',
            'start_year' => 2025,
            'status' => ContentStatus::Draft,
        ]);

        ServiceMember::create([
            'community_service_id' => $service->id,
            'name' => 'Tim Pengabdian 1',
            'role' => 'Anggota',
            'sort_order' => 1,
        ]);

        $proposalGrant = FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Proposal Hibah Dasar 2026',
            'slug' => 'proposal-hibah-dasar-2026',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'award_year' => 2026,
            'role' => 'Ketua',
            'proposal_submitted_at' => '2026-02-01',
            'amount' => 150000000,
            'show_amount_publicly' => false,
            'grant_status' => GrantStatus::ProposalSubmitted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $awardedGrant = FundingGrant::create([
            'profile_id' => $profile->id,
            'research_id' => $research->id,
            'title' => 'Hibah Penelitian Terapan 2025',
            'slug' => 'hibah-penelitian-terapan-2025',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'Kemendikbudristek',
            'award_year' => 2025,
            'role' => 'Ketua',
            'awarded_at' => '2025-05-01',
            'amount' => 120000000,
            'show_amount_publicly' => true,
            'grant_status' => GrantStatus::Awarded,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->assertTrue($teaching->course->is($course));
        $this->assertSame([$memberOne->id, $memberTwo->id], $research->members->pluck('id')->all());
        $this->assertCount(1, $service->members);

        $this->assertFalse($proposalGrant->isAwarded());
        $this->assertTrue($awardedGrant->isAwarded());
        $this->assertSame([$proposalGrant->id], FundingGrant::proposal()->pluck('id')->all());
        $this->assertSame([$awardedGrant->id], FundingGrant::awarded()->pluck('id')->all());
        $this->assertNull($proposalGrant->visibleAmount());
        $this->assertSame('IDR 120.000.000', $awardedGrant->visibleAmount());
        $this->assertTrue($awardedGrant->research->is($research));

        $this->assertSame(0, CommunityService::published()->count());

        $research->delete();
        $this->assertNull($awardedGrant->fresh()->research_id);
        $this->assertDatabaseMissing('research_members', ['id' => $memberOne->id]);
    }

    public function test_admin_can_manage_tridarma_resources_and_member_relations(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = Profile::create([
            'full_name' => 'Dr. Peneliti',
            'slug' => 'dr-peneliti',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $research = Research::create([
            'profile_id' => $profile->id,
            'title' => 'Riset Keamanan Siber',
            'slug' => 'riset-keamanan-siber',
            'role' => 'Ketua',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $service = CommunityService::create([
            'profile_id' => $profile->id,
            'title' => 'Pelatihan Data Sekolah',
            'slug' => 'pelatihan-data-sekolah',
            'role' => 'Ketua',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->actingAs($admin);

        foreach ([
            CourseResource::getUrl('index'),
            TeachingActivityResource::getUrl('index'),
            ResearchResource::getUrl('index'),
            CommunityServiceResource::getUrl('index'),
            FundingGrantResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        Livewire::test(ResearchMembersRelationManager::class, [
            'ownerRecord' => $research,
            'pageClass' => EditResearch::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Anggota Riset Baru',
                'role' => 'Anggota',
                'affiliation' => 'Prodi Informatika',
                'sort_order' => 1,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('research_members', [
            'research_id' => $research->id,
            'name' => 'Anggota Riset Baru',
        ]);

        Livewire::test(ServiceMembersRelationManager::class, [
            'ownerRecord' => $service,
            'pageClass' => EditCommunityService::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Anggota Pengabdian Baru',
                'role' => 'Anggota',
                'sort_order' => 1,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('service_members', [
            'community_service_id' => $service->id,
            'name' => 'Anggota Pengabdian Baru',
        ]);

        Livewire::test(CreateFundingGrant::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'grant_type' => GrantType::CommunityService->value,
                'title' => 'Proposal Hibah Abdimas 2026',
                'slug' => 'proposal-hibah-abdimas-2026',
                'funding_agency' => 'LPPM',
                'role' => 'Ketua',
                'grant_status' => GrantStatus::ProposalSubmitted->value,
                'currency' => 'IDR',
                'show_amount_publicly' => false,
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('funding_grants', [
            'slug' => 'proposal-hibah-abdimas-2026',
            'grant_status' => GrantStatus::ProposalSubmitted->value,
            'show_amount_publicly' => false,
        ]);
    }

    public function test_non_admin_cannot_access_tridarma_resources_or_private_grant_contracts(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/grants/contracts/kontrak-hibah.pdf', '%PDF-1.4 grant');

        $profile = Profile::create([
            'full_name' => 'Pemilik Hibah',
            'slug' => 'pemilik-hibah',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $grant = FundingGrant::create([
            'profile_id' => $profile->id,
            'title' => 'Hibah Privat Kontrak',
            'slug' => 'hibah-privat-kontrak',
            'grant_type' => GrantType::Research,
            'funding_agency' => 'DRTPM',
            'role' => 'Ketua',
            'grant_status' => GrantStatus::Awarded,
            'private_contract_path' => 'private/grants/contracts/kontrak-hibah.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $nonAdmin = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $contractUrl = route('admin.private-files.grant-contract', $grant);

        $this->get($contractUrl)->assertRedirect('/admin/login');
        $this->actingAs($nonAdmin)->get($contractUrl)->assertForbidden();
        $this->actingAs($nonAdmin)->get(FundingGrantResource::getUrl('index'))->assertForbidden();
        $this->actingAs($admin)->get($contractUrl)->assertOk();
    }
}

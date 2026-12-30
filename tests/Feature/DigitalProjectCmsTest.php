<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DevelopmentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\PortfolioVisibility;
use App\Filament\Resources\DigitalProjectResource;
use App\Filament\Resources\DigitalProjectResource\Pages\CreateDigitalProject;
use App\Filament\Resources\DigitalProjectResource\Pages\EditDigitalProject;
use App\Filament\Resources\DigitalProjectResource\RelationManagers\MembersRelationManager;
use App\Models\DigitalProject;
use App\Models\DigitalProjectMedia;
use App\Models\DigitalProjectMember;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DigitalProjectCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_digital_project_separates_visibility_deployment_access_and_publication_status(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $localOnlyApp = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Aplikasi Analisis Lab Lokal',
            'slug' => 'aplikasi-analisis-lab-lokal',
            'project_type' => DigitalProjectType::DesktopApp,
            'summary' => 'Aplikasi analisis data eksperimen berbasis lokal.',
            'team_description' => 'Kolaborasi bersama tim laboratorium.',
            'platforms' => ['Windows', 'Linux'],
            'technology_stack' => ['Python', 'SQLite'],
            'development_status' => DevelopmentStatus::Completed,
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Internal,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'app_url' => 'https://example.invalid/should-not-infer-online',
            'repository_url' => 'https://github.com/example/private-repo',
            'is_repository_public' => false,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $onlinePublicApp = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Portal Repositori Terbuka',
            'slug' => 'portal-repositori-terbuka',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Aplikasi web publik untuk repositori materi kuliah.',
            'platforms' => ['Web'],
            'technology_stack' => ['Laravel', 'Tailwind CSS'],
            'development_status' => DevelopmentStatus::Active,
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'app_url' => 'https://example.org/app',
            'repository_url' => 'https://github.com/example/public-repo',
            'is_repository_public' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $unlistedApp = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Prototipe Unlisted',
            'slug' => 'prototipe-unlisted',
            'project_type' => DigitalProjectType::Prototype,
            'summary' => 'Prototipe untuk tinjauan terbatas.',
            'deployment_environment' => DeploymentEnvironment::StagingOnline,
            'access_mode' => AccessMode::Restricted,
            'portfolio_visibility' => PortfolioVisibility::Unlisted,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $privatePortfolioApp = DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Aplikasi Internal Privat',
            'slug' => 'aplikasi-internal-privat',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Hanya untuk arsip privat admin.',
            'deployment_environment' => DeploymentEnvironment::LocalOnly,
            'access_mode' => AccessMode::Internal,
            'portfolio_visibility' => PortfolioVisibility::Private,
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        DigitalProjectMember::create([
            'digital_project_id' => $localOnlyApp->id,
            'name' => 'Lead Developer',
            'role' => 'Arsitek Sistem',
            'sort_order' => 1,
        ]);

        DigitalProjectMedia::create([
            'digital_project_id' => $localOnlyApp->id,
            'title' => 'Tampilan Utama',
            'alt_text' => 'Antarmuka utama aplikasi analisis lab',
            'file_path' => 'digital-projects/gallery/sample.png',
            'media_type' => 'screenshot',
            'sort_order' => 1,
        ]);

        $this->assertFalse($localOnlyApp->isOnlineDeployment());
        $this->assertFalse($localOnlyApp->canShowOpenAppButton());
        $this->assertNull($localOnlyApp->publicRepositoryUrl());

        $this->assertTrue($onlinePublicApp->isOnlineDeployment());
        $this->assertTrue($onlinePublicApp->canShowOpenAppButton());
        $this->assertSame('https://github.com/example/public-repo', $onlinePublicApp->publicRepositoryUrl());

        $this->assertSame(
            [$localOnlyApp->id, $onlinePublicApp->id],
            DigitalProject::publiclyListed()->orderBy('id')->pluck('id')->all(),
        );
        $this->assertSame(
            [$localOnlyApp->id, $onlinePublicApp->id, $unlistedApp->id],
            DigitalProject::accessibleBySlug()->orderBy('id')->pluck('id')->all(),
        );
        $this->assertFalse(DigitalProject::accessibleBySlug()->whereKey($privatePortfolioApp->id)->exists());

        $this->assertCount(1, $localOnlyApp->members);
        $this->assertCount(1, $localOnlyApp->mediaItems);
    }

    public function test_admin_can_manage_digital_projects_and_members_via_filament(): void
    {
        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi-dp',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($admin);
        $this->get(DigitalProjectResource::getUrl('index'))->assertOk();

        Livewire::test(CreateDigitalProject::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'project_type' => DigitalProjectType::CliTool->value,
                'title' => 'CLI Pemeriksa Sitasi',
                'slug' => 'cli-pemeriksa-sitasi',
                'summary' => 'Alat baris perintah untuk validasi metadata sitasi.',
                'team_description' => 'Dikembangkan secara mandiri dengan masukan kolega.',
                'development_status' => DevelopmentStatus::Active->value,
                'deployment_environment' => DeploymentEnvironment::LocalOnly->value,
                'access_mode' => AccessMode::Public->value,
                'portfolio_visibility' => PortfolioVisibility::Public->value,
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = DigitalProject::where('slug', 'cli-pemeriksa-sitasi')->firstOrFail();

        Livewire::test(MembersRelationManager::class, [
            'ownerRecord' => $project,
            'pageClass' => EditDigitalProject::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Kontributor Pengujian',
                'role' => 'QA Tester',
                'sort_order' => 1,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('digital_project_members', [
            'digital_project_id' => $project->id,
            'name' => 'Kontributor Pengujian',
        ]);

        $this->actingAs($nonAdmin)->get(DigitalProjectResource::getUrl('index'))->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Profile;
use App\Models\SlugRedirect;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_public_registration_routes_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_admin_can_view_login_authenticate_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'secret-pass-123',
        ]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Academic Portfolio CMS');

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'admin@example.test',
                'password' => 'secret-pass-123',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect(Filament::getUrl());

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dasbor Admin')
            ->assertSee('Status Operasional CMS')
            ->assertSee('Ringkasan Data Akademik')
            ->assertSee('Resource Aktif')
            ->assertDontSee('Menunggu Phase 2')
            ->assertSee('Lihat Situs Publik');
    }

    public function test_admin_panel_renders_topbar_theme_switcher(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('data-admin-theme-switcher', false)
            ->assertSee('data-theme-option="light"', false)
            ->assertSee('data-theme-option="dark"', false)
            ->assertSee('data-theme-option="system"', false);
    }

    public function test_admin_can_logout_and_cannot_access_admin_afterwards(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_is_forbidden_from_admin_panel(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'reader@example.test',
            'password' => 'secret-pass-123',
        ]);

        $this->actingAs($regularUser)
            ->get('/admin')
            ->assertForbidden();

        $this->assertFalse(Gate::forUser($regularUser)->allows('access-admin'));
        $this->assertFalse($regularUser->can('viewAny', User::class));
    }

    public function test_non_admin_cannot_authenticate_via_admin_login_form(): void
    {
        User::factory()->create([
            'email' => 'nonadmin@example.test',
            'password' => 'secret-pass-123',
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'nonadmin@example.test',
                'password' => 'secret-pass-123',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest();
    }

    public function test_admin_authorizations_and_mass_assignment_protection(): void
    {
        $admin = User::factory()->admin()->create();
        $otherUser = User::factory()->create();

        $massAssigned = User::create([
            'name' => 'Attempted Admin',
            'email' => 'attempt@example.test',
            'password' => 'secret-pass-123',
            'is_admin' => true,
        ]);

        $this->assertFalse($massAssigned->isAdmin());
        $this->assertTrue(Gate::forUser($admin)->allows('access-admin'));
        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertTrue($admin->can('delete', $otherUser));
        $this->assertFalse($admin->can('delete', $admin));
    }

    public function test_create_admin_command_creates_admin_user(): void
    {
        $this->artisan('app:create-admin', [
            '--name' => 'Site Admin',
            '--email' => 'owner@example.test',
            '--password' => 'strong-password-123',
        ])->assertSuccessful();

        $created = User::where('email', 'owner@example.test')->first();

        $this->assertNotNull($created);
        $this->assertTrue($created->isAdmin());
    }

    public function test_admin_can_view_private_file_download_action_and_slug_redirects_resource(): void
    {
        $admin = User::factory()->admin()->create();
        $regularUser = User::factory()->create();

        $profile = Profile::create([
            'full_name' => 'Dr. Suhadi',
            'slug' => 'dr-suhadi',
            'private_cv_path' => 'private/cv/cv-privat.pdf',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        SlugRedirect::create([
            'redirectable_type' => Profile::class,
            'redirectable_id' => $profile->id,
            'old_slug' => 'lama',
            'new_slug' => 'dr-suhadi',
            'old_path' => '/artikel/lama',
            'new_path' => '/artikel/baru',
            'status_code' => 301,
        ]);

        $this->actingAs($regularUser)
            ->get('/admin/slug-redirects')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/slug-redirects')
            ->assertOk()
            ->assertSee('/artikel/lama')
            ->assertSee('/artikel/baru');

        $this->actingAs($admin)
            ->get("/admin/profiles/{$profile->id}/edit")
            ->assertOk()
            ->assertSee('Unduh CV Privat')
            ->assertSee(route('admin.private-files.profile-cv', ['profile' => $profile]));
    }
}

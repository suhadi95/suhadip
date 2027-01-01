<?php

namespace Tests\Feature;

use App\Enums\AccessMode;
use App\Enums\ContentStatus;
use App\Enums\DeploymentEnvironment;
use App\Enums\DigitalProjectType;
use App\Enums\PortfolioVisibility;
use App\Enums\PublicationType;
use App\Models\DigitalProject;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\SocialLink;
use App\Models\User;
use App\Support\HtmlSanitizer;
use App\Support\SafeUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_and_health_endpoint_are_present(): void
    {
        $this->get('/up')->assertOk();

        $response = $this->get('/id');
        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_safe_url_and_html_sanitizer_block_unsafe_schemes_and_xss(): void
    {
        $this->assertSame('https://example.org/doc', SafeUrl::httpUrl('https://example.org/doc'));
        $this->assertNull(SafeUrl::httpUrl('javascript:alert(1)'));
        $this->assertNull(SafeUrl::httpUrl('data:text/html,<script>alert(1)</script>'));
        $this->assertNull(SafeUrl::httpUrl('/relative-path'));

        $cleaned = HtmlSanitizer::clean('<p onclick="alert(1)">Teks aman</p><a href="javascript:alert(1)">klik</a><script>evil()</script>');
        $this->assertStringContainsString('<p>Teks aman</p>', $cleaned);
        $this->assertStringNotContainsString('onclick', $cleaned);
        $this->assertStringNotContainsString('javascript:', $cleaned);
        $this->assertStringNotContainsString('<script>', $cleaned);

        $profile = Profile::create([
            'full_name' => 'Dr. Aman',
            'slug' => 'dr-aman',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'website',
            'label' => 'Unsafe Link',
            'url' => 'javascript:alert(1)',
            'is_verified' => true,
            'is_visible' => true,
            'show_in_contact' => true,
            'show_in_footer' => true,
        ]);

        Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Publikasi Link Aman',
            'slug' => 'publikasi-link-aman',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'official_url' => 'javascript:alert(2)',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        DigitalProject::create([
            'profile_id' => $profile->id,
            'title' => 'Proyek Link Aman',
            'slug' => 'proyek-link-aman',
            'project_type' => DigitalProjectType::WebApp,
            'summary' => 'Uji tautan aman.',
            'deployment_environment' => DeploymentEnvironment::ProductionOnline,
            'access_mode' => AccessMode::Public,
            'portfolio_visibility' => PortfolioVisibility::Public,
            'app_url' => 'javascript:alert(3)',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);

        $this->get('/id/kontak')->assertOk()->assertDontSee('javascript:alert(1)', false);
        $this->get('/id/publikasi/publikasi-link-aman')->assertOk()->assertDontSee('javascript:alert(2)', false);
        $this->get('/id/karya-digital/proyek-link-aman')->assertOk()->assertDontSee('javascript:alert(3)', false);
    }

    public function test_private_media_enforces_local_disk_and_nosniff_download_header(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/media/rahasia.pdf', '%PDF-1.4 secret');

        $media = Media::create([
            'title' => 'Berkas Privat Dipaksa Local',
            'disk' => 'public',
            'file_path' => 'private/media/rahasia.pdf',
            'visibility' => 'private',
        ]);

        $this->assertSame('local', $media->disk);
        $this->assertTrue($media->isPrivate());

        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();
        $downloadUrl = route('admin.private-files.media-download', $media);

        $this->get($downloadUrl)->assertRedirect('/admin/login');
        $this->actingAs($nonAdmin)->get($downloadUrl)->assertForbidden();
        $this->actingAs($admin)
            ->get($downloadUrl)
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_verify_production_command_reports_warnings_locally_and_fails_in_strict_mode(): void
    {
        $this->artisan('app:verify-production')->assertSuccessful();
        $this->artisan('app:verify-production', ['--strict' => true])->assertFailed();
    }
}

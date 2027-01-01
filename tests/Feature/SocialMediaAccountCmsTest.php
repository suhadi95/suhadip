<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\SocialMediaPlatform;
use App\Filament\Resources\SocialMediaAccountResource;
use App\Filament\Resources\SocialMediaAccountResource\Pages\CreateSocialMediaAccount;
use App\Filament\Resources\SocialMediaAccountResource\Pages\EditSocialMediaAccount;
use App\Filament\Resources\SocialMediaAccountResource\Pages\ListSocialMediaAccounts;
use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\SocialMediaAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SocialMediaAccountCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_media_model_relationship_active_scope_and_safe_url(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi Uji',
            'slug' => 'dr-akademisi-uji',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $second = SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::GitHub,
            'label' => 'GitHub Lab',
            'url' => 'https://github.com/akademisi-uji',
            'icon' => 'github',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $first = SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::LinkedIn,
            'label' => 'LinkedIn Resmi',
            'url' => 'https://www.linkedin.com/in/akademisi-uji',
            'icon' => 'linkedin',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::Instagram,
            'label' => 'Instagram Nonaktif',
            'url' => 'https://instagram.com/akademisi_uji',
            'icon' => 'instagram',
            'sort_order' => 0,
            'is_active' => false,
        ]);

        $other = SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::Other,
            'label' => 'Website Pribadi',
            'url' => 'https://akademisi-uji.example.com',
            'icon' => 'globe',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->assertSame(4, $profile->socialMediaAccounts()->count());
        $this->assertSame(
            [$first->id, $second->id, $other->id],
            $profile->socialMediaAccounts()->active()->pluck('id')->all(),
        );
        $this->assertSame('linkedin', $first->resolvedIcon());
        $this->assertSame('globe', $other->resolvedIcon());
        $this->assertSame('https://www.linkedin.com/in/akademisi-uji', $first->safeUrl());
    }

    public function test_admin_can_create_edit_toggle_and_delete_social_media_accounts(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = Profile::create([
            'user_id' => $admin->id,
            'full_name' => 'Prof. Contoh',
            'slug' => 'prof-contoh',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $this->actingAs($admin);

        $this->get(SocialMediaAccountResource::getUrl('index'))->assertOk();
        $this->get(SocialMediaAccountResource::getUrl('create'))->assertOk();

        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::YouTube->value,
                'label' => 'Kanal Riset',
                'url' => 'https://www.youtube.com/@kanalriset',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $account = SocialMediaAccount::where('platform', SocialMediaPlatform::YouTube->value)->firstOrFail();
        $this->assertSame('youtube', $account->icon);

        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::Other->value,
                'label' => 'Blog Riset Pribadi',
                'url' => 'https://blog.contoh.ac.id',
                'icon' => 'rss',
                'sort_order' => 2,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $otherAccount = SocialMediaAccount::where('platform', SocialMediaPlatform::Other->value)->firstOrFail();
        $this->assertSame('rss', $otherAccount->icon);

        Livewire::test(EditSocialMediaAccount::class, ['record' => $account->getRouteKey()])
            ->fillForm([
                'label' => 'Kanal Riset Akademik',
                'is_active' => false,
                'sort_order' => 5,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $account->refresh();
        $this->assertSame('Kanal Riset Akademik', $account->label);
        $this->assertFalse($account->is_active);
        $this->assertSame(5, $account->sort_order);

        Livewire::test(ListSocialMediaAccounts::class)
            ->assertCanSeeTableRecords([$account, $otherAccount])
            ->callTableAction('delete', $account);

        $this->assertDatabaseMissing('social_media_accounts', ['id' => $account->id]);
        $this->assertDatabaseHas('profiles', ['id' => $profile->id]);
    }

    public function test_social_media_validation_prevents_invalid_urls_and_duplicates(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = Profile::create([
            'user_id' => $admin->id,
            'full_name' => 'Dr. Validasi',
            'slug' => 'dr-validasi',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::X,
            'label' => 'X Resmi',
            'url' => 'https://x.com/dr_validasi',
            'icon' => 'x',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        // Missing required fields & invalid URL scheme
        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::Instagram->value,
                'label' => 'IG',
                'url' => 'ftp://instagram.com/dr_validasi',
            ])
            ->call('create')
            ->assertHasFormErrors(['url']);

        // Duplicate platform for same profile (non-Other)
        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::X->value,
                'label' => 'X Duplikat',
                'url' => 'https://x.com/dr_validasi_2',
            ])
            ->call('create')
            ->assertHasFormErrors(['platform']);

        // Duplicate URL
        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::Other->value,
                'label' => 'Tautan Sama',
                'url' => 'https://x.com/dr_validasi',
                'icon' => 'link',
            ])
            ->call('create')
            ->assertHasFormErrors(['url']);

        // Multiple Other platforms with unique URLs are allowed
        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::Other->value,
                'label' => 'Website Satu',
                'url' => 'https://satu.example.com',
                'icon' => 'globe',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateSocialMediaAccount::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'platform' => SocialMediaPlatform::Other->value,
                'label' => 'Website Dua',
                'url' => 'https://dua.example.com',
                'icon' => 'link',
            ])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    public function test_non_admin_cannot_access_social_media_resource(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(SocialMediaAccountResource::getUrl('index'))
            ->assertForbidden();
    }

    public function test_public_profile_and_footer_hide_section_when_empty_and_render_only_active_accounts_alongside_academic_links(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Publik Uji',
            'slug' => 'dr-publik-uji',
            'is_primary' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        // Existing academic platform link remains intact
        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'google_scholar',
            'label' => 'Google Scholar',
            'url' => 'https://scholar.google.com/citations?user=uji',
            'is_verified' => true,
            'is_visible' => true,
            'show_in_footer' => true,
            'show_in_contact' => true,
            'sort_order' => 1,
        ]);

        // 1. No social media accounts yet: Profile & Footer must not render empty social media section
        $this->get(route('profile.index'))
            ->assertOk()
            ->assertDontSee('id="profile-social-media-heading"', false)
            ->assertDontSee('aria-label="Media sosial"', false)
            ->assertSee('Google Scholar');

        // 2. Add active + inactive + unsafe social media accounts
        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::LinkedIn,
            'label' => 'Dr. Publik Uji',
            'url' => 'https://www.linkedin.com/in/publik-uji',
            'icon' => 'linkedin',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::TikTok,
            'label' => '@publik_nonaktif',
            'url' => 'https://www.tiktok.com/@publik_nonaktif',
            'icon' => 'tiktok',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        SocialMediaAccount::create([
            'profile_id' => $profile->id,
            'platform' => SocialMediaPlatform::Other,
            'label' => 'Website Pribadi',
            'url' => 'https://publik-uji.example.com',
            'icon' => 'globe',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $response = $this->get(route('profile.index'));
        $response->assertOk()
            ->assertSee('id="profile-social-media-heading"', false)
            ->assertSee('Media Sosial')
            ->assertSee('https://www.linkedin.com/in/publik-uji')
            ->assertSee('Website Pribadi')
            ->assertSee('https://publik-uji.example.com')
            ->assertSee('aria-label="Media sosial"', false)
            ->assertSee('Google Scholar')
            ->assertDontSee('https://www.tiktok.com/@publik_nonaktif');
    }
}

<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\SiteSettingResource;
use App\Filament\Resources\SocialLinkResource;
use App\Filament\Resources\TagResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ArticleMediaSettingsCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_category_tag_media_and_settings_relationships(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi-art',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $category = Category::create([
            'name' => 'Rekayasa Perangkat Lunak',
            'slug' => 'rekayasa-perangkat-lunak',
            'sort_order' => 1,
        ]);

        $tagOne = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $tagTwo = Tag::create(['name' => 'Akademik', 'slug' => 'akademik']);

        $publishedArticle = Article::create([
            'profile_id' => $profile->id,
            'category_id' => $category->id,
            'title' => 'Catatan Arsitektur Web Akademik',
            'slug' => 'catatan-arsitektur-web-akademik',
            'content' => '<p>Isi artikel uji coba.</p>',
            'status' => ContentStatus::Published,
            'published_at' => now()->subHour(),
        ]);
        $publishedArticle->tags()->sync([$tagOne->id, $tagTwo->id]);

        $draftArticle = Article::create([
            'profile_id' => $profile->id,
            'title' => 'Draft Catatan',
            'slug' => 'draft-catatan',
            'content' => '<p>Draft</p>',
            'status' => ContentStatus::Draft,
        ]);

        $setting = SiteSetting::create([
            'site_name' => 'Academic Portfolio CMS',
            'robots_index_enabled' => true,
        ]);

        $visibleLink = SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'orcid',
            'label' => 'ORCID',
            'url' => 'https://orcid.org/0000-0000-0000-0000',
            'is_verified' => true,
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        SocialLink::create([
            'profile_id' => $profile->id,
            'platform' => 'other',
            'label' => 'Unverified Link',
            'url' => 'https://example.invalid',
            'is_verified' => false,
            'is_visible' => true,
            'sort_order' => 2,
        ]);

        $this->assertTrue($publishedArticle->category->is($category));
        $this->assertCount(2, $publishedArticle->tags);
        $this->assertSame([$publishedArticle->id], Article::published()->pluck('id')->all());
        $this->assertFalse($draftArticle->isPublished());
        $this->assertSame('Academic Portfolio CMS', $setting->site_name);
        $this->assertSame([$visibleLink->id], SocialLink::visible()->pluck('id')->all());
    }

    public function test_admin_can_manage_articles_media_settings_and_private_media_is_protected(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('private/media/dokumen-internal.pdf', '%PDF-1.4 internal');

        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi-media',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $category = Category::create([
            'name' => 'Opini Akademik',
            'slug' => 'opini-akademik',
        ]);

        $tag = Tag::create([
            'name' => 'Riset',
            'slug' => 'riset',
        ]);

        $media = Media::create([
            'profile_id' => $profile->id,
            'title' => 'Dokumen Internal',
            'disk' => 'local',
            'file_path' => 'private/media/dokumen-internal.pdf',
            'visibility' => 'private',
        ]);

        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();

        $this->actingAs($admin);

        foreach ([
            ArticleResource::getUrl('index'),
            CategoryResource::getUrl('index'),
            TagResource::getUrl('index'),
            MediaResource::getUrl('index'),
            SiteSettingResource::getUrl('index'),
            SocialLinkResource::getUrl('index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        Livewire::test(CreateArticle::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'category_id' => $category->id,
                'title' => 'Artikel Uji Coba Filament',
                'slug' => 'artikel-uji-coba-filament',
                'tags' => [$tag->id],
                'content' => '<p>Konten artikel uji coba.</p>',
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $article = Article::where('slug', 'artikel-uji-coba-filament')->firstOrFail();
        $this->assertTrue($article->tags->contains($tag));

        $mediaDownloadUrl = route('admin.private-files.media-download', $media);
        $this->assertTrue($media->isPrivate());
        $this->actingAs($admin)->get($mediaDownloadUrl)->assertOk();
        $this->actingAs($nonAdmin)->get($mediaDownloadUrl)->assertForbidden();
        $this->actingAs($nonAdmin)->get(ArticleResource::getUrl('index'))->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Filament\Resources\AuthorResource;
use App\Filament\Resources\PublicationResource;
use App\Filament\Resources\PublicationResource\Pages\CreatePublication;
use App\Filament\Resources\PublicationResource\Pages\EditPublication;
use App\Filament\Resources\PublicationResource\RelationManagers\AuthorsRelationManager;
use App\Models\Author;
use App\Models\Profile;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PublicationCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_publication_author_ordering_and_published_scope(): void
    {
        $profile = Profile::create([
            'full_name' => 'Dr. Penulis Utama',
            'slug' => 'dr-penulis-utama',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $authorSecond = Author::create([
            'full_name' => 'Penulis Kedua',
            'slug' => 'penulis-kedua',
            'affiliation' => 'Universitas B',
        ]);

        $authorFirst = Author::create([
            'full_name' => 'Penulis Pertama',
            'slug' => 'penulis-pertama',
            'affiliation' => 'Universitas A',
            'is_owner' => true,
        ]);

        $authorThird = Author::create([
            'full_name' => 'Penulis Ketiga',
            'slug' => 'penulis-ketiga',
            'affiliation' => 'Universitas C',
        ]);

        $published = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Evaluasi Arsitektur CMS Akademik',
            'slug' => 'evaluasi-arsitektur-cms-akademik',
            'publication_type' => PublicationType::JournalArticle,
            'publication_year' => 2026,
            'journal_or_publisher' => 'Jurnal Rekayasa Sistem',
            'indexing_label' => 'SINTA 2',
            'is_indexing_verified' => true,
            'status' => ContentStatus::Published,
            'published_at' => now()->subMinute(),
        ]);

        $draft = Publication::create([
            'profile_id' => $profile->id,
            'title' => 'Naskah Draft Publikasi',
            'slug' => 'naskah-draft-publikasi',
            'publication_type' => PublicationType::ConferencePaper,
            'publication_year' => 2026,
            'status' => ContentStatus::Draft,
        ]);

        $published->authors()->attach([
            $authorThird->id => ['author_order' => 3, 'author_role' => 'Co-Author', 'is_corresponding' => false],
            $authorFirst->id => ['author_order' => 1, 'author_role' => 'First Author', 'is_corresponding' => true],
            $authorSecond->id => ['author_order' => 2, 'author_role' => 'Co-Author', 'is_corresponding' => false],
        ]);

        $loaded = Publication::with('authors')->findOrFail($published->id);

        $this->assertSame(
            ['Penulis Pertama', 'Penulis Kedua', 'Penulis Ketiga'],
            $loaded->authors->pluck('full_name')->all(),
        );
        $this->assertSame('Penulis Pertama, Penulis Kedua, Penulis Ketiga', $loaded->formattedAuthorList());
        $this->assertTrue((bool) $loaded->authors->first()->pivot->is_corresponding);
        $this->assertSame([$published->id], Publication::published()->pluck('id')->all());
        $this->assertFalse($draft->isPublished());
        $this->assertCount(1, $authorFirst->publications);
    }

    public function test_admin_can_manage_publications_authors_and_author_order_via_filament(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = Profile::create([
            'full_name' => 'Dr. Akademisi',
            'slug' => 'dr-akademisi',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $existingAuthor = Author::create([
            'full_name' => 'Dr. Mitra Riset',
            'slug' => 'dr-mitra-riset',
            'affiliation' => 'Institut Mitra',
        ]);

        $this->actingAs($admin);

        $this->get(PublicationResource::getUrl('index'))->assertOk();
        $this->get(AuthorResource::getUrl('index'))->assertOk();

        Livewire::test(CreatePublication::class)
            ->fillForm([
                'profile_id' => $profile->id,
                'publication_type' => PublicationType::JournalArticle->value,
                'title' => 'Publikasi Uji Coba Relasi',
                'slug' => 'publikasi-uji-coba-relasi',
                'publication_year' => 2026,
                'journal_or_publisher' => 'Jurnal Informatika',
                'status' => ContentStatus::Published->value,
                'published_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $publication = Publication::where('slug', 'publikasi-uji-coba-relasi')->firstOrFail();

        Livewire::test(AuthorsRelationManager::class, [
            'ownerRecord' => $publication,
            'pageClass' => EditPublication::class,
        ])
            ->callTableAction('attach', data: [
                'recordId' => $existingAuthor->id,
                'author_order' => 2,
                'author_role' => 'Co-Author',
                'is_corresponding' => false,
            ])
            ->assertHasNoTableActionErrors()
            ->callTableAction('create', data: [
                'full_name' => 'Dr. Akademisi',
                'slug' => 'dr-akademisi-author',
                'affiliation' => 'Universitas Utama',
                'author_order' => 1,
                'author_role' => 'First Author',
                'is_corresponding' => true,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertSame(
            ['Dr. Akademisi', 'Dr. Mitra Riset'],
            $publication->fresh()->authors->pluck('full_name')->all(),
        );
    }

    public function test_non_admin_cannot_access_publication_or_author_resources(): void
    {
        $nonAdmin = User::factory()->create();

        $this->actingAs($nonAdmin)->get(PublicationResource::getUrl('index'))->assertForbidden();
        $this->actingAs($nonAdmin)->get(AuthorResource::getUrl('index'))->assertForbidden();
    }
}

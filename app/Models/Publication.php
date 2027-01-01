<?php

namespace App\Models;

use App\Enums\PublicationType;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsSlugRedirects;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publication extends Model
{
    use HasFactory;
    use HasPublicationStatus;
    use HasTranslations;
    use RecordsSlugRedirects;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'translated_title',
            'abstract',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function sourceOutdateMap(): array
    {
        return [
            'title' => 'translated_title',
        ];
    }

    protected $fillable = [
        'profile_id',
        'title',
        'slug',
        'publication_type',
        'publication_year',
        'publication_date',
        'journal_or_publisher',
        'volume',
        'issue',
        'pages',
        'doi',
        'isbn_issn',
        'indexing_label',
        'is_indexing_verified',
        'official_url',
        'pdf_url',
        'abstract',
        'show_abstract_publicly',
        'featured',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_type' => PublicationType::class,
            'publication_year' => 'integer',
            'publication_date' => 'date',
            'is_indexing_verified' => 'boolean',
            'show_abstract_publicly' => 'boolean',
            'featured' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'publication_authors')
            ->using(PublicationAuthor::class)
            ->withPivot(['id', 'author_order', 'author_role', 'is_corresponding'])
            ->orderByPivot('author_order')
            ->orderByPivot('id')
            ->withTimestamps();
    }

    public function publicationAuthors(): HasMany
    {
        return $this->hasMany(PublicationAuthor::class)->orderBy('author_order')->orderBy('id');
    }

    public function formattedAuthorList(): string
    {
        $authors = $this->relationLoaded('authors')
            ? $this->authors->sortBy(fn (Author $author): int => (int) ($author->pivot?->author_order ?? 0))
            : $this->authors()->get();

        return $authors->pluck('full_name')->implode(', ');
    }

    public function publicRoutePath(string $slug): string
    {
        return '/publikasi/'.$slug;
    }
}

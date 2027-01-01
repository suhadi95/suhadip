<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsSlugRedirects;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Research extends Model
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
            'title',
            'research_type',
            'scheme',
            'role',
            'funding_source',
            'partner',
            'summary',
            'description',
            'outputs',
        ];
    }

    protected $table = 'researches';

    protected $fillable = [
        'profile_id',
        'title',
        'slug',
        'research_type',
        'scheme',
        'role',
        'start_year',
        'end_year',
        'start_date',
        'end_date',
        'is_ongoing',
        'funding_source',
        'partner',
        'summary',
        'description',
        'outputs',
        'public_url',
        'featured',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_ongoing' => 'boolean',
            'featured' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(ResearchMember::class)->orderBy('sort_order')->orderBy('id');
    }

    public function fundingGrants(): HasMany
    {
        return $this->hasMany(FundingGrant::class);
    }

    public function publicRoutePath(string $slug): string
    {
        return '/tridarma/penelitian/'.$slug;
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Award extends Model
{
    use HasFactory;
    use HasPublicationStatus;
    use HasTranslations;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'title',
            'awarding_body',
            'award_level',
            'description',
        ];
    }

    protected $fillable = [
        'profile_id',
        'title',
        'slug',
        'awarding_body',
        'award_level',
        'award_year',
        'award_date',
        'description',
        'evidence_url',
        'private_evidence_path',
        'featured',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'award_year' => 'integer',
            'award_date' => 'date',
            'featured' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}

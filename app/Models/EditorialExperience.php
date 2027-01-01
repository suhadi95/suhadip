<?php

namespace App\Models;

use App\Enums\EditorialRole;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EditorialExperience extends Model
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
            'period_label',
            'description',
        ];
    }

    protected $fillable = [
        'profile_id',
        'journal_name',
        'publisher',
        'role',
        'issn',
        'journal_url',
        'start_year',
        'end_year',
        'is_current',
        'period_label',
        'description',
        'evidence_url',
        'private_evidence_path',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'role' => EditorialRole::class,
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_current' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}

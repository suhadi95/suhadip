<?php

namespace App\Models;

use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntellectualProperty extends Model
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
            'contribution',
        ];
    }

    protected $fillable = [
        'profile_id',
        'title',
        'slug',
        'ip_type',
        'application_number',
        'certificate_number',
        'application_date',
        'grant_date',
        'legal_status',
        'creator',
        'rights_holder',
        'contribution',
        'official_url',
        'public_certificate_path',
        'private_certificate_path',
        'show_certificate_publicly',
        'featured',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'ip_type' => IpType::class,
            'legal_status' => IpLegalStatus::class,
            'application_date' => 'date',
            'grant_date' => 'date',
            'show_certificate_publicly' => 'boolean',
            'featured' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}

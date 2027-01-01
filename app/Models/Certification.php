<?php

namespace App\Models;

use App\Enums\CertificationRecordType;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certification extends Model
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
            'issuer',
            'description',
        ];
    }

    protected $fillable = [
        'profile_id',
        'record_type',
        'title',
        'issuer',
        'credential_number',
        'credential_url',
        'issue_date',
        'expiry_date',
        'does_not_expire',
        'description',
        'private_certificate_path',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'record_type' => CertificationRecordType::class,
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'does_not_expire' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}

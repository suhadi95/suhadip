<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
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
            'name',
            'description',
        ];
    }

    protected $fillable = [
        'profile_id',
        'code',
        'name',
        'slug',
        'level',
        'credits',
        'description',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function teachingActivities(): HasMany
    {
        return $this->hasMany(TeachingActivity::class)->orderByDesc('academic_year');
    }
}

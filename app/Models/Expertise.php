<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expertise extends Model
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
            'category',
            'description',
        ];
    }

    protected $table = 'expertises';

    protected $fillable = [
        'profile_id',
        'name',
        'slug',
        'category',
        'description',
        'sort_order',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}

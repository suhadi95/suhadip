<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends Model
{
    use HasFactory;
    use HasTranslations;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'label',
        ];
    }

    protected $fillable = [
        'profile_id',
        'platform',
        'label',
        'url',
        'is_verified',
        'is_visible',
        'show_in_footer',
        'show_in_contact',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_visible' => 'boolean',
            'show_in_footer' => 'boolean',
            'show_in_contact' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('is_visible', true)
            ->where('is_verified', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}

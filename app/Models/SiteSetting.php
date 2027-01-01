<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;
    use HasTranslations;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'site_name',
            'site_tagline',
            'meta_description',
            'footer_text',
            'public_contact_note',
        ];
    }

    protected $fillable = [
        'site_name',
        'site_tagline',
        'meta_description',
        'footer_text',
        'public_contact_email',
        'public_contact_note',
        'robots_index_enabled',
        'show_home_statistics',
        'default_cv_mode',
        'download_cv_mode',
        'generated_cv_id_path',
        'generated_cv_en_path',
        'generated_cv_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'robots_index_enabled' => 'boolean',
            'show_home_statistics' => 'boolean',
            'generated_cv_updated_at' => 'datetime',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_tagline',
        'meta_description',
        'footer_text',
        'public_contact_email',
        'public_contact_note',
        'robots_index_enabled',
    ];

    protected function casts(): array
    {
        return [
            'robots_index_enabled' => 'boolean',
        ];
    }
}

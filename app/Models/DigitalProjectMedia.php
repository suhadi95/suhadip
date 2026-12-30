<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalProjectMedia extends Model
{
    use HasFactory;

    protected $table = 'digital_project_media';

    protected $fillable = [
        'digital_project_id',
        'title',
        'caption',
        'alt_text',
        'file_path',
        'media_type',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function digitalProject(): BelongsTo
    {
        return $this->belongsTo(DigitalProject::class);
    }
}

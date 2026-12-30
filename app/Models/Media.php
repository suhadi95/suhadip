<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'profile_id',
        'title',
        'disk',
        'file_path',
        'mime_type',
        'size_bytes',
        'alt_text',
        'caption',
        'visibility',
        'collection',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Media $media): void {
            if ($media->visibility === 'private') {
                $media->disk = 'local';
            }
        });
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function isPrivate(): bool
    {
        return $this->visibility === 'private' || $this->disk === 'local';
    }
}

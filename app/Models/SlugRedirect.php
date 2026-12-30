<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SlugRedirect extends Model
{
    use HasFactory;

    protected $fillable = [
        'redirectable_type',
        'redirectable_id',
        'old_slug',
        'new_slug',
        'old_path',
        'new_path',
        'status_code',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
        ];
    }

    public function redirectable(): MorphTo
    {
        return $this->morphTo();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PublicationAuthor extends Pivot
{
    protected $table = 'publication_authors';

    public $incrementing = true;

    protected $fillable = [
        'publication_id',
        'author_id',
        'author_order',
        'author_role',
        'is_corresponding',
    ];

    protected function casts(): array
    {
        return [
            'author_order' => 'integer',
            'is_corresponding' => 'boolean',
        ];
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }
}

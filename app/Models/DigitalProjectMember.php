<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalProjectMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'digital_project_id',
        'name',
        'role',
        'affiliation',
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

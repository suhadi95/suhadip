<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'community_service_id',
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

    public function communityService(): BelongsTo
    {
        return $this->belongsTo(CommunityService::class);
    }
}

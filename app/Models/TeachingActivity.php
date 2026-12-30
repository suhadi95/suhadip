<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingActivity extends Model
{
    use HasFactory;
    use HasPublicationStatus;

    protected $fillable = [
        'profile_id',
        'course_id',
        'course_title',
        'academic_year',
        'semester',
        'role',
        'program_study',
        'institution',
        'description',
        'status',
        'published_at',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}

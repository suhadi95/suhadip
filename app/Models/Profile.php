<?php

namespace App\Models;

use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use App\Services\AcademicStatsService;
use App\Support\SafeUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory;
    use HasPublicationStatus;
    use HasTranslations;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'headline',
            'affiliation',
            'department',
            'faculty',
            'short_bio',
            'biography',
            'office_location',
        ];
    }

    protected $fillable = [
        'user_id',
        'full_name',
        'academic_prefix',
        'academic_suffix',
        'slug',
        'headline',
        'affiliation',
        'department',
        'faculty',
        'short_bio',
        'biography',
        'public_email',
        'office_location',
        'orcid_id',
        'scopus_id',
        'sinta_id',
        'google_scholar_url',
        'photo_path',
        'public_cv_path',
        'private_cv_path',
        'is_primary',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(static function (self $profile): void {
            AcademicStatsService::forgetForProfile((int) $profile->getKey());
        });

        static::deleted(static function (self $profile): void {
            AcademicStatsService::forgetForProfile((int) $profile->getKey());
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderBy('sort_order')->orderByDesc('start_year');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderBy('sort_order')->orderByDesc('start_date');
    }

    public function academicPositions(): HasMany
    {
        return $this->hasMany(AcademicPosition::class)->orderBy('sort_order')->orderByDesc('tmt_date');
    }

    public function expertises(): HasMany
    {
        return $this->hasMany(Expertise::class)->orderBy('sort_order')->orderBy('name');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('name');
    }

    public function teachingActivities(): HasMany
    {
        return $this->hasMany(TeachingActivity::class)->orderByDesc('academic_year');
    }

    public function researches(): HasMany
    {
        return $this->hasMany(Research::class)->orderByDesc('start_year');
    }

    public function communityServices(): HasMany
    {
        return $this->hasMany(CommunityService::class)->orderByDesc('start_year');
    }

    public function fundingGrants(): HasMany
    {
        return $this->hasMany(FundingGrant::class)->orderByDesc('award_year');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class)->orderByDesc('publication_year');
    }

    public function editorialExperiences(): HasMany
    {
        return $this->hasMany(EditorialExperience::class)->orderByDesc('start_year');
    }

    public function intellectualProperties(): HasMany
    {
        return $this->hasMany(IntellectualProperty::class)->orderByDesc('grant_date');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)->orderByDesc('issue_date');
    }

    public function awards(): HasMany
    {
        return $this->hasMany(Award::class)->orderByDesc('award_year');
    }

    public function digitalProjects(): HasMany
    {
        return $this->hasMany(DigitalProject::class)->orderByDesc('release_year');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class)->orderByDesc('published_at');
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('sort_order');
    }

    public function socialMediaAccounts(): HasMany
    {
        return $this->hasMany(SocialMediaAccount::class)->orderBy('sort_order')->orderBy('id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function getDisplayNameAttribute(): string
    {
        $parts = array_filter([
            $this->academic_prefix,
            $this->full_name,
        ]);

        $base = implode(' ', $parts);

        return filled($this->academic_suffix)
            ? "{$base}, {$this->academic_suffix}"
            : $base;
    }

    public function orcidUrl(): ?string
    {
        if (blank($this->orcid_id)) {
            return null;
        }

        $value = trim($this->orcid_id);

        return SafeUrl::httpUrl($value)
            ?? SafeUrl::httpUrl('https://orcid.org/'.ltrim($value, '/'));
    }

    public function scopusUrl(): ?string
    {
        if (blank($this->scopus_id)) {
            return null;
        }

        $value = trim($this->scopus_id);

        return SafeUrl::httpUrl($value)
            ?? SafeUrl::httpUrl('https://www.scopus.com/authid/detail.uri?authorId='.rawurlencode($value));
    }

    public function sintaUrl(): ?string
    {
        if (blank($this->sinta_id)) {
            return null;
        }

        $value = trim($this->sinta_id);

        return SafeUrl::httpUrl($value)
            ?? SafeUrl::httpUrl('https://sinta.kemdiktisaintek.go.id/authors/profile/'.rawurlencode($value));
    }

    public function googleScholarId(): ?string
    {
        if (blank($this->google_scholar_url)) {
            return null;
        }

        $value = trim($this->google_scholar_url);

        if (str_contains($value, '://')) {
            $query = parse_url($value, PHP_URL_QUERY);
            if (is_string($query)) {
                parse_str($query, $params);
                if (isset($params['user']) && is_string($params['user']) && trim($params['user']) !== '') {
                    return trim($params['user']);
                }
            }

            return null;
        }

        return preg_match('/^[A-Za-z0-9_-]{4,64}$/', $value) === 1 ? $value : null;
    }

    public function googleScholarUrl(): ?string
    {
        if (blank($this->google_scholar_url)) {
            return null;
        }

        $value = trim($this->google_scholar_url);

        if ($url = SafeUrl::httpUrl($value)) {
            return $url;
        }

        if ($id = $this->googleScholarId()) {
            return SafeUrl::httpUrl('https://scholar.google.com/citations?user='.rawurlencode($id));
        }

        return null;
    }
}

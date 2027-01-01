<?php

namespace App\Models;

use App\Enums\AccessMode;
use App\Enums\DeploymentEnvironment;
use App\Enums\DevelopmentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\PortfolioVisibility;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsSlugRedirects;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DigitalProject extends Model
{
    use HasFactory;
    use HasPublicationStatus;
    use HasTranslations;
    use RecordsSlugRedirects;

    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [
            'title',
            'summary',
            'description',
            'role',
            'team_description',
        ];
    }

    protected $fillable = [
        'profile_id',
        'title',
        'slug',
        'project_type',
        'summary',
        'description',
        'role',
        'team_description',
        'start_date',
        'end_date',
        'release_year',
        'version',
        'platforms',
        'technology_stack',
        'development_status',
        'deployment_environment',
        'access_mode',
        'portfolio_visibility',
        'app_url',
        'demo_url',
        'repository_url',
        'is_repository_public',
        'documentation_url',
        'featured_image_path',
        'featured',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'project_type' => DigitalProjectType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'release_year' => 'integer',
            'platforms' => 'array',
            'technology_stack' => 'array',
            'development_status' => DevelopmentStatus::class,
            'deployment_environment' => DeploymentEnvironment::class,
            'access_mode' => AccessMode::class,
            'portfolio_visibility' => PortfolioVisibility::class,
            'is_repository_public' => 'boolean',
            'featured' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(DigitalProjectMember::class)->orderBy('sort_order')->orderBy('id');
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(DigitalProjectMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePubliclyListed(Builder $query): Builder
    {
        return $query
            ->published()
            ->where('portfolio_visibility', PortfolioVisibility::Public->value);
    }

    public function scopeAccessibleBySlug(Builder $query): Builder
    {
        return $query
            ->published()
            ->whereIn('portfolio_visibility', [
                PortfolioVisibility::Public->value,
                PortfolioVisibility::Unlisted->value,
            ]);
    }

    public function isOnlineDeployment(): bool
    {
        return $this->deployment_environment?->isOnline() ?? false;
    }

    public function canShowOpenAppButton(): bool
    {
        return $this->isPublished()
            && $this->portfolio_visibility !== PortfolioVisibility::Private
            && $this->isOnlineDeployment()
            && $this->access_mode !== AccessMode::Internal
            && filled($this->app_url);
    }

    public function publicRepositoryUrl(): ?string
    {
        return $this->is_repository_public && filled($this->repository_url)
            ? $this->repository_url
            : null;
    }

    public function publicRoutePath(string $slug): string
    {
        return '/karya-digital/'.$slug;
    }
}

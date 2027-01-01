<?php

namespace App\Models;

use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsSlugRedirects;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundingGrant extends Model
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
            'funding_agency',
            'scheme',
            'role',
            'outputs',
        ];
    }

    protected $fillable = [
        'profile_id',
        'research_id',
        'community_service_id',
        'title',
        'slug',
        'grant_type',
        'funding_agency',
        'scheme',
        'award_year',
        'role',
        'proposal_submitted_at',
        'awarded_at',
        'start_date',
        'end_date',
        'amount',
        'currency',
        'show_amount_publicly',
        'grant_status',
        'outputs',
        'private_contract_number',
        'private_contract_path',
        'featured',
        'featured_in_brief_cv',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'grant_type' => GrantType::class,
            'grant_status' => GrantStatus::class,
            'award_year' => 'integer',
            'proposal_submitted_at' => 'date',
            'awarded_at' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'amount' => 'decimal:2',
            'show_amount_publicly' => 'boolean',
            'featured' => 'boolean',
            'featured_in_brief_cv' => 'boolean',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function research(): BelongsTo
    {
        return $this->belongsTo(Research::class);
    }

    public function communityService(): BelongsTo
    {
        return $this->belongsTo(CommunityService::class);
    }

    public function scopeAwarded(Builder $query): Builder
    {
        return $query->whereIn('grant_status', [
            GrantStatus::Awarded->value,
            GrantStatus::Completed->value,
        ]);
    }

    public function scopeProposal(Builder $query): Builder
    {
        return $query->whereIn('grant_status', [
            GrantStatus::ProposalSubmitted->value,
            GrantStatus::UnderReview->value,
            GrantStatus::Rejected->value,
        ]);
    }

    public function isAwarded(): bool
    {
        return $this->grant_status?->isAwarded() ?? false;
    }

    public function visibleAmount(): ?string
    {
        if (! $this->show_amount_publicly || $this->amount === null) {
            return null;
        }

        return ($this->currency ?: 'IDR').' '.number_format((float) $this->amount, 0, ',', '.');
    }

    public function publicRoutePath(string $slug): string
    {
        return '/tridarma/hibah/'.$slug;
    }
}

<?php

namespace App\Services;

use App\Models\AcademicPosition;
use App\Models\Article;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\EditorialExperience;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\Research;
use App\Models\TeachingActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GlobalSearchService
{
    public const MIN_QUERY_LENGTH = 2;

    public const MAX_QUERY_LENGTH = 100;

    public const CATEGORY_ALL = 'all';

    /**
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'publications',
        'articles',
        'digital_works',
        'tridarma',
        'professional',
        'profile',
    ];

    /**
     * Search across all published public content grouped by category.
     *
     * @return array{
     *     query: string,
     *     active_category: string,
     *     total: int,
     *     counts: array<string, int>,
     *     groups: array<string, array<int, array<string, mixed>>>
     * }
     */
    public function search(string $rawQuery, ?string $category = null, ?string $locale = null): array
    {
        $query = $this->normalizeQuery($rawQuery);
        $activeCategory = in_array($category, self::CATEGORIES, true) ? $category : self::CATEGORY_ALL;
        $locale = $locale ?: app()->getLocale();

        $emptyCounts = array_fill_keys(self::CATEGORIES, 0);
        $emptyGroups = array_fill_keys(self::CATEGORIES, []);

        if (mb_strlen($query) < self::MIN_QUERY_LENGTH) {
            return [
                'query' => $query,
                'active_category' => $activeCategory,
                'total' => 0,
                'counts' => $emptyCounts,
                'groups' => $emptyGroups,
            ];
        }

        $likePattern = '%'.$this->escapeLike($query).'%';
        $defaultLocale = config('localization.default_locale', 'id');

        $allGroups = [
            'publications' => $this->searchPublications($likePattern, $locale, $defaultLocale),
            'articles' => $this->searchArticles($likePattern, $locale, $defaultLocale),
            'digital_works' => $this->searchDigitalWorks($likePattern, $locale, $defaultLocale),
            'tridarma' => $this->searchTridarma($likePattern, $locale, $defaultLocale),
            'professional' => $this->searchProfessional($likePattern, $locale, $defaultLocale),
            'profile' => $this->searchProfile($likePattern, $locale, $defaultLocale),
        ];

        $counts = [];
        foreach (self::CATEGORIES as $key) {
            $counts[$key] = $allGroups[$key]->count();
        }

        $total = array_sum($counts);

        $filteredGroups = [];
        foreach (self::CATEGORIES as $key) {
            if ($activeCategory !== self::CATEGORY_ALL && $activeCategory !== $key) {
                $filteredGroups[$key] = [];

                continue;
            }

            $filteredGroups[$key] = $allGroups[$key]->values()->all();
        }

        return [
            'query' => $query,
            'active_category' => $activeCategory,
            'total' => $total,
            'counts' => $counts,
            'groups' => $filteredGroups,
        ];
    }

    public function normalizeQuery(string $rawQuery): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($rawQuery)) ?? '';

        return mb_substr($collapsed, 0, self::MAX_QUERY_LENGTH);
    }

    protected function escapeLike(string $term): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $translatableFields
     */
    protected function applyLocalizedLike(
        Builder $query,
        array $columns,
        string $likePattern,
        string $locale,
        string $defaultLocale,
        array $translatableFields = []
    ): void {
        $query->where(function (Builder $inner) use ($columns, $likePattern, $locale, $defaultLocale, $translatableFields): void {
            foreach ($columns as $column) {
                $inner->orWhere($column, 'like', $likePattern);
            }

            if ($locale !== $defaultLocale && $translatableFields !== []) {
                $inner->orWhereHas('translations', function (Builder $transQuery) use ($locale, $translatableFields, $likePattern): void {
                    $transQuery
                        ->where('locale', $locale)
                        ->whereIn('field', $translatableFields)
                        ->where('value', 'like', $likePattern);
                });
            }
        });
    }

    protected function makeSnippet(?string ...$candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (! filled($candidate)) {
                continue;
            }

            $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $candidate)) ?? '');
            if ($plain !== '') {
                return Str::limit($plain, 180);
            }
        }

        return null;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchPublications(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        return Publication::published()
            ->withTranslationsForLocale($locale)
            ->with('authors')
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'abstract', 'journal_or_publisher', 'doi'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'translated_title', 'abstract', 'journal_or_publisher']
                );

                $query->orWhereHas('authors', fn (Builder $authorQuery) => $authorQuery->where('full_name', 'like', $likePattern));
            })
            ->orderByDesc('publication_year')
            ->orderByDesc('published_at')
            ->limit(25)
            ->get()
            ->map(function (Publication $publication): array {
                $authors = $publication->authors->pluck('full_name')->filter()->implode(', ');
                $metaParts = array_filter([
                    $publication->publication_year ? (string) $publication->publication_year : null,
                    $publication->publication_type?->getLabel(),
                    $publication->t('journal_or_publisher'),
                ]);

                return [
                    'title' => (string) $publication->t('title'),
                    'type_label' => __('pages.search.item_types.publication'),
                    'meta' => implode(' · ', $metaParts),
                    'snippet' => $this->makeSnippet($publication->t('abstract'), $authors),
                    'url' => route('publications.show', ['slug' => $publication->slug]),
                    'badge' => $publication->is_indexing_verified && filled($publication->indexing_label)
                        ? ['label' => $publication->indexing_label, 'tone' => 'info']
                        : null,
                ];
            });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchArticles(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        return Article::published()
            ->withTranslationsForLocale($locale)
            ->with([
                'category' => fn ($q) => $q->withTranslationsForLocale($locale),
                'tags' => fn ($q) => $q->withTranslationsForLocale($locale),
            ])
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'excerpt', 'content'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'excerpt', 'content']
                );

                $query->orWhereHas('category', function (Builder $catQuery) use ($likePattern, $locale, $defaultLocale): void {
                    $this->applyLocalizedLike($catQuery, ['name'], $likePattern, $locale, $defaultLocale, ['name']);
                });

                $query->orWhereHas('tags', function (Builder $tagQuery) use ($likePattern, $locale, $defaultLocale): void {
                    $this->applyLocalizedLike($tagQuery, ['name'], $likePattern, $locale, $defaultLocale, ['name']);
                });
            })
            ->orderByDesc('published_at')
            ->limit(25)
            ->get()
            ->map(function (Article $article): array {
                $metaParts = array_filter([
                    $article->category?->t('name'),
                    $article->published_at?->translatedFormat('d M Y'),
                ]);

                return [
                    'title' => (string) $article->t('title'),
                    'type_label' => __('pages.search.item_types.article'),
                    'meta' => implode(' · ', $metaParts),
                    'snippet' => $this->makeSnippet($article->t('excerpt'), $article->t('content')),
                    'url' => route('articles.show', ['slug' => $article->slug]),
                    'badge' => null,
                ];
            });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchDigitalWorks(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        return DigitalProject::publiclyListed()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'summary', 'description', 'role', 'platforms', 'technology_stack'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'summary', 'description', 'role']
                );
            })
            ->orderByDesc('featured')
            ->orderByDesc('release_year')
            ->limit(25)
            ->get()
            ->map(function (DigitalProject $project): array {
                $metaParts = array_filter([
                    $project->release_year ? (string) $project->release_year : null,
                    $project->project_type?->getLabel(),
                    $project->deployment_environment?->getLabel(),
                ]);

                return [
                    'title' => (string) $project->t('title'),
                    'type_label' => __('pages.search.item_types.digital_work'),
                    'meta' => implode(' · ', $metaParts),
                    'snippet' => $this->makeSnippet($project->t('summary'), $project->t('description')),
                    'url' => route('digital-works.show', ['slug' => $project->slug]),
                    'badge' => null,
                ];
            });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchTridarma(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        $items = collect();

        $researches = Research::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'scheme', 'role', 'funding_source', 'partner', 'summary', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'scheme', 'role', 'funding_source', 'partner', 'summary', 'description']
                );
            })
            ->orderByDesc('start_year')
            ->limit(15)
            ->get()
            ->map(fn (Research $research): array => [
                'title' => (string) $research->t('title'),
                'type_label' => __('pages.search.item_types.research'),
                'meta' => implode(' · ', array_filter([
                    $research->start_year ? (string) $research->start_year : null,
                    $research->t('scheme'),
                    $research->t('role'),
                ])),
                'snippet' => $this->makeSnippet($research->t('summary'), $research->t('description')),
                'url' => route('tridarma.research.show', ['slug' => $research->slug]),
                'badge' => null,
            ]);

        $services = CommunityService::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'scheme', 'role', 'partner', 'location', 'funding_source', 'summary', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'scheme', 'role', 'partner', 'location', 'funding_source', 'summary', 'description']
                );
            })
            ->orderByDesc('start_year')
            ->limit(15)
            ->get()
            ->map(fn (CommunityService $service): array => [
                'title' => (string) $service->t('title'),
                'type_label' => __('pages.search.item_types.community_service'),
                'meta' => implode(' · ', array_filter([
                    $service->start_year ? (string) $service->start_year : null,
                    $service->t('partner'),
                    $service->t('location'),
                ])),
                'snippet' => $this->makeSnippet($service->t('summary'), $service->t('description')),
                'url' => route('tridarma.service.show', ['slug' => $service->slug]),
                'badge' => null,
            ]);

        $grants = FundingGrant::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'funding_agency', 'scheme', 'role', 'outputs'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'funding_agency', 'scheme', 'role', 'outputs']
                );
            })
            ->orderByDesc('award_year')
            ->limit(15)
            ->get()
            ->map(fn (FundingGrant $grant): array => [
                'title' => (string) $grant->t('title'),
                'type_label' => __('pages.search.item_types.funding_grant'),
                'meta' => implode(' · ', array_filter([
                    $grant->award_year ? (string) $grant->award_year : null,
                    $grant->t('funding_agency'),
                    $grant->t('scheme'),
                ])),
                'snippet' => $this->makeSnippet($grant->t('outputs'), $grant->t('role')),
                'url' => route('tridarma.grants.show', ['slug' => $grant->slug]),
                'badge' => $grant->grant_status ? [
                    'label' => $grant->grant_status->getLabel(),
                    'tone' => $grant->grant_status->value === 'awarded' ? 'success' : 'warning',
                ] : null,
            ]);

        $courses = Course::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['code', 'name', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['name', 'description']
                );
            })
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn (Course $course): array => [
                'title' => trim(($course->code ? $course->code.' — ' : '').(string) $course->t('name')),
                'type_label' => __('pages.search.item_types.course'),
                'meta' => __('nav.teaching'),
                'snippet' => $this->makeSnippet($course->t('description')),
                'url' => route('tridarma.teaching'),
                'badge' => null,
            ]);

        $teachings = TeachingActivity::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['course_title', 'academic_year', 'program_study', 'institution', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['course_title', 'program_study', 'institution', 'description']
                );
            })
            ->orderByDesc('academic_year')
            ->limit(10)
            ->get()
            ->map(fn (TeachingActivity $activity): array => [
                'title' => (string) $activity->t('course_title'),
                'type_label' => __('pages.search.item_types.teaching_activity'),
                'meta' => implode(' · ', array_filter([
                    $activity->academic_year,
                    $activity->t('program_study'),
                    $activity->t('institution'),
                ])),
                'snippet' => $this->makeSnippet($activity->t('description')),
                'url' => route('tridarma.teaching'),
                'badge' => null,
            ]);

        return $items
            ->merge($researches)
            ->merge($services)
            ->merge($grants)
            ->merge($courses)
            ->merge($teachings);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchProfessional(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        $items = collect();

        $editorial = EditorialExperience::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['journal_name', 'publisher', 'role', 'issn', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['period_label', 'description']
                );
            })
            ->orderByDesc('start_year')
            ->limit(10)
            ->get()
            ->map(fn (EditorialExperience $item): array => [
                'title' => (string) $item->journal_name,
                'type_label' => __('pages.search.item_types.editorial'),
                'meta' => implode(' · ', array_filter([
                    $item->role?->getLabel(),
                    $item->publisher,
                    $item->issn ? 'ISSN '.$item->issn : null,
                ])),
                'snippet' => $this->makeSnippet($item->t('description')),
                'url' => route('professional.editorial'),
                'badge' => null,
            ]);

        $hki = IntellectualProperty::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'application_number', 'certificate_number', 'creator', 'rights_holder', 'contribution'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'contribution']
                );
            })
            ->orderByDesc('grant_date')
            ->orderByDesc('application_date')
            ->limit(10)
            ->get()
            ->map(fn (IntellectualProperty $ip): array => [
                'title' => (string) $ip->t('title'),
                'type_label' => __('pages.search.item_types.hki'),
                'meta' => implode(' · ', array_filter([
                    $ip->ip_type?->getLabel(),
                    $ip->certificate_number ?: $ip->application_number,
                ])),
                'snippet' => $this->makeSnippet($ip->t('contribution')),
                'url' => route('professional.hki'),
                'badge' => $ip->legal_status ? ['label' => $ip->legal_status->getLabel(), 'tone' => 'info'] : null,
            ]);

        $certifications = Certification::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'issuer', 'credential_number', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'issuer', 'description']
                );
            })
            ->orderByDesc('issue_date')
            ->limit(10)
            ->get()
            ->map(fn (Certification $cert): array => [
                'title' => (string) $cert->t('title'),
                'type_label' => __('pages.search.item_types.certification'),
                'meta' => implode(' · ', array_filter([
                    $cert->record_type?->getLabel(),
                    $cert->t('issuer'),
                    $cert->issue_date?->format('Y'),
                ])),
                'snippet' => $this->makeSnippet($cert->t('description')),
                'url' => route('professional.certifications'),
                'badge' => null,
            ]);

        $awards = Award::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'awarding_body', 'award_level', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'awarding_body', 'award_level', 'description']
                );
            })
            ->orderByDesc('award_year')
            ->limit(10)
            ->get()
            ->map(fn (Award $award): array => [
                'title' => (string) $award->t('title'),
                'type_label' => __('pages.search.item_types.award'),
                'meta' => implode(' · ', array_filter([
                    $award->award_year ? (string) $award->award_year : null,
                    $award->t('awarding_body'),
                    $award->t('award_level'),
                ])),
                'snippet' => $this->makeSnippet($award->t('description')),
                'url' => route('professional.awards'),
                'badge' => null,
            ]);

        return $items
            ->merge($editorial)
            ->merge($hki)
            ->merge($certifications)
            ->merge($awards);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    protected function searchProfile(string $likePattern, string $locale, string $defaultLocale): Collection
    {
        $items = collect();

        $educations = Education::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['field_of_study', 'institution', 'thesis_title', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['field_of_study', 'institution', 'thesis_title', 'description']
                );
            })
            ->orderBy('sort_order')
            ->orderByDesc('start_year')
            ->limit(10)
            ->get()
            ->map(fn (Education $edu): array => [
                'title' => trim(($edu->degree_level?->getLabel() ? $edu->degree_level->getLabel().' — ' : '').(string) $edu->t('field_of_study')),
                'type_label' => __('pages.search.item_types.education'),
                'meta' => implode(' · ', array_filter([
                    $edu->t('institution'),
                    $edu->start_year ? (string) $edu->start_year : null,
                ])),
                'snippet' => $this->makeSnippet($edu->t('thesis_title'), $edu->t('description')),
                'url' => route('profile.educations'),
                'badge' => null,
            ]);

        $experiences = Experience::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['title', 'organization', 'location', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['title', 'organization', 'location', 'description']
                );
            })
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->limit(10)
            ->get()
            ->map(fn (Experience $exp): array => [
                'title' => (string) $exp->t('title'),
                'type_label' => __('pages.search.item_types.experience'),
                'meta' => implode(' · ', array_filter([
                    $exp->t('organization'),
                    $exp->t('location'),
                ])),
                'snippet' => $this->makeSnippet($exp->t('description')),
                'url' => route('profile.experiences'),
                'badge' => null,
            ]);

        $positions = AcademicPosition::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['position_title', 'rank_grade', 'institution', 'notes'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['position_title', 'rank_grade', 'institution', 'notes']
                );
            })
            ->orderBy('sort_order')
            ->orderByDesc('tmt_date')
            ->limit(10)
            ->get()
            ->map(fn (AcademicPosition $pos): array => [
                'title' => (string) $pos->t('position_title'),
                'type_label' => __('pages.search.item_types.academic_position'),
                'meta' => implode(' · ', array_filter([
                    $pos->t('rank_grade'),
                    $pos->t('institution'),
                ])),
                'snippet' => $this->makeSnippet($pos->t('notes')),
                'url' => route('profile.positions'),
                'badge' => null,
            ]);

        $expertises = Expertise::published()
            ->withTranslationsForLocale($locale)
            ->where(function (Builder $query) use ($likePattern, $locale, $defaultLocale): void {
                $this->applyLocalizedLike(
                    $query,
                    ['name', 'category', 'description'],
                    $likePattern,
                    $locale,
                    $defaultLocale,
                    ['name', 'category', 'description']
                );
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn (Expertise $exp): array => [
                'title' => (string) $exp->t('name'),
                'type_label' => __('pages.search.item_types.expertise'),
                'meta' => (string) $exp->t('category'),
                'snippet' => $this->makeSnippet($exp->t('description')),
                'url' => route('profile.expertises'),
                'badge' => null,
            ]);

        return $items
            ->merge($educations)
            ->merge($experiences)
            ->merge($positions)
            ->merge($expertises);
    }
}

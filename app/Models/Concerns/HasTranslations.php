<?php

namespace App\Models\Concerns;

use App\Enums\TranslationStatus;
use App\Models\ContentTranslation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasTranslations
{
    /**
     * @return array<int, string>
     */
    public static function translatableFields(): array
    {
        return [];
    }

    /**
     * Additional source fields whose edits should mark a target translation field as outdated.
     *
     * @return array<string, string>
     */
    public static function sourceOutdateMap(): array
    {
        return [];
    }

    protected static function bootHasTranslations(): void
    {
        static::updated(function (Model $model): void {
            $outdatedFields = [];

            foreach (static::translatableFields() as $field) {
                if ($model->wasChanged($field)) {
                    $outdatedFields[] = $field;
                }
            }

            foreach (static::sourceOutdateMap() as $sourceField => $targetField) {
                if ($model->wasChanged($sourceField)) {
                    $outdatedFields[] = $targetField;
                }
            }

            $outdatedFields = array_values(array_unique($outdatedFields));

            if ($outdatedFields === []) {
                return;
            }

            ContentTranslation::query()
                ->where('translatable_type', $model->getMorphClass())
                ->where('translatable_id', $model->getKey())
                ->whereIn('field', $outdatedFields)
                ->update(['is_outdated' => true]);
        });

        static::deleted(function (Model $model): void {
            ContentTranslation::query()
                ->where('translatable_type', $model->getMorphClass())
                ->where('translatable_id', $model->getKey())
                ->delete();
        });
    }

    public function translations(): MorphMany
    {
        return $this->morphMany(ContentTranslation::class, 'translatable');
    }

    public function scopeWithTranslationsForLocale(Builder $query, ?string $locale = null): Builder
    {
        $locale = $locale ?: app()->getLocale();
        $defaultLocale = config('localization.default_locale', 'id');

        if ($locale === $defaultLocale) {
            return $query;
        }

        return $query->with([
            'translations' => fn (MorphMany $q) => $q->where('locale', $locale),
        ]);
    }

    public function t(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $defaultLocale = config('localization.default_locale', 'id');

        if ($locale === $defaultLocale) {
            return $this->getAttribute($field);
        }

        $translation = $this->findTranslationRecord($field, $locale);

        if ($translation !== null && filled($translation->value)) {
            return $translation->value;
        }

        return $this->getAttribute($field);
    }

    public function hasTranslation(string $locale = 'en'): bool
    {
        if ($locale === config('localization.default_locale', 'id')) {
            return true;
        }

        $records = $this->relationLoaded('translations')
            ? $this->translations->where('locale', $locale)
            : $this->translations()->where('locale', $locale)->get();

        return $records->contains(fn (ContentTranslation $item): bool => filled($item->value));
    }

    public function isTranslationOutdated(string $locale = 'en'): bool
    {
        $records = $this->relationLoaded('translations')
            ? $this->translations->where('locale', $locale)
            : $this->translations()->where('locale', $locale)->get();

        return $records->contains(fn (ContentTranslation $item): bool => (bool) $item->is_outdated);
    }

    public function translationStatus(string $locale = 'en'): ?TranslationStatus
    {
        $records = ($this->relationLoaded('translations')
            ? $this->translations->where('locale', $locale)
            : $this->translations()->where('locale', $locale)->get())
            ->filter(fn (ContentTranslation $item): bool => filled($item->value));

        if ($records->isEmpty()) {
            return null;
        }

        $allReviewed = $records->every(
            fn (ContentTranslation $item): bool => $item->status === TranslationStatus::Reviewed
        );

        return $allReviewed ? TranslationStatus::Reviewed : TranslationStatus::ManuallyTranslated;
    }

    protected function findTranslationRecord(string $field, string $locale): ?ContentTranslation
    {
        if ($this->relationLoaded('translations')) {
            return $this->translations
                ->first(fn (ContentTranslation $item): bool => $item->locale === $locale && $item->field === $field);
        }

        return $this->translations()
            ->where('locale', $locale)
            ->where('field', $field)
            ->first();
    }
}

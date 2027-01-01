<?php

namespace App\Filament\Support;

use App\Enums\TranslationStatus;
use App\Models\ContentTranslation;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class TranslatableFields
{
    /**
     * Wrap Indonesian source components and English translation components into language tabs.
     *
     * @param  array<int, mixed>  $indonesianComponents
     * @param  array<string, array{label: string, type?: string, rows?: int, source_field?: string}>  $englishFieldSpecs
     */
    public static function wrapInLanguageTabs(array $indonesianComponents, array $englishFieldSpecs): Group
    {
        return Group::make(array_merge(
            $indonesianComponents,
            [self::englishSection($englishFieldSpecs)]
        ))->columnSpanFull();
    }

    /**
     * Build the English translation section without duplicating boilerplate across resources.
     *
     * @param  array<string, array{label: string, type?: string, rows?: int, source_field?: string}>  $fieldSpecs
     */
    public static function englishSection(array $fieldSpecs): Section
    {
        return Section::make('English (Terjemahan)')
            ->description('Masukkan hasil terjemahan Bahasa Inggris secara manual (mis. dibantu ChatGPT). Kosongkan field jika ingin fallback ke Bahasa Indonesia.')
            ->collapsible()
            ->schema(self::englishComponents($fieldSpecs));
    }

    /**
     * @param  array<string, array{label: string, type?: string, rows?: int, source_field?: string}>  $fieldSpecs
     * @return array<int, mixed>
     */
    protected static function englishComponents(array $fieldSpecs): array
    {
        $components = [
            Toggle::make('translations_en_reviewed')
                ->label('Tandai Terjemahan Reviewed')
                ->default(false)
                ->dehydrated(false)
                ->helperText('Aktifkan setelah hasil terjemahan English selesai diperiksa.'),

            Checkbox::make('translations_en_mark_up_to_date')
                ->label('Sudah sesuai dengan sumber Indonesia terbaru')
                ->default(false)
                ->dehydrated(false)
                ->visible(fn (?Model $record): bool => $record !== null && method_exists($record, 'isTranslationOutdated') && $record->isTranslationOutdated('en')),
        ];

        $fieldInputs = [];

        foreach ($fieldSpecs as $field => $spec) {
            $label = $spec['label'];
            $type = $spec['type'] ?? 'text';
            $sourceField = $spec['source_field'] ?? $field;

            $sourcePreview = function (?Model $record) use ($sourceField): string {
                if ($record === null) {
                    return 'Sumber ID: (isi form Indonesia terlebih dahulu)';
                }

                $raw = (string) ($record->getAttribute($sourceField) ?? '');
                if ($raw === '') {
                    return 'Sumber ID: — (Kosong)';
                }

                return 'Sumber ID: '.Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($raw))), 280);
            };

            $component = match ($type) {
                'rich_editor' => RichEditor::make("translations_en_field_{$field}")
                    ->label("{$label} (English)")
                    ->columnSpanFull(),
                'textarea' => Textarea::make("translations_en_field_{$field}")
                    ->label("{$label} (English)")
                    ->rows($spec['rows'] ?? 4)
                    ->columnSpanFull(),
                default => TextInput::make("translations_en_field_{$field}")
                    ->label("{$label} (English)")
                    ->maxLength(255)
                    ->columnSpanFull(),
            };

            $fieldInputs[] = $component
                ->helperText($sourcePreview)
                ->dehydrated(false);
        }

        return array_merge($components, $fieldInputs);
    }

    public static function tableColumn(): TextColumn
    {
        return TextColumn::make('en_translation_status')
            ->label('EN')
            ->badge()
            ->getStateUsing(function (Model $record): string {
                if (! method_exists($record, 'hasTranslation') || ! $record->hasTranslation('en')) {
                    return 'Belum Ada';
                }

                if ($record->isTranslationOutdated('en')) {
                    return 'Perlu Tinjau';
                }

                $status = $record->translationStatus('en');

                return $status === TranslationStatus::Reviewed ? 'Reviewed' : 'Manual';
            })
            ->color(fn (string $state): string => match ($state) {
                'Reviewed' => 'success',
                'Manual' => 'info',
                'Perlu Tinjau' => 'warning',
                default => 'gray',
            });
    }

    public static function tableFilter(): SelectFilter
    {
        return SelectFilter::make('en_translation_filter')
            ->label('Status Terjemahan EN')
            ->options([
                'missing' => 'Belum Diterjemahkan',
                'outdated' => 'Perlu Tinjau (Sumber Berubah)',
                'manual' => 'Diterjemahkan Manual',
                'reviewed' => 'Reviewed',
            ])
            ->query(function (Builder $query, array $data): Builder {
                $value = $data['value'] ?? null;
                if (blank($value)) {
                    return $query;
                }

                return match ($value) {
                    'missing' => $query->whereDoesntHave('translations', fn (Builder $q) => $q->where('locale', 'en')->whereNotNull('value')->where('value', '!=', '')),
                    'outdated' => $query->whereHas('translations', fn (Builder $q) => $q->where('locale', 'en')->where('is_outdated', true)),
                    'manual' => $query->whereHas('translations', fn (Builder $q) => $q->where('locale', 'en')->where('status', TranslationStatus::ManuallyTranslated->value)),
                    'reviewed' => $query->whereHas('translations', fn (Builder $q) => $q->where('locale', 'en')->where('status', TranslationStatus::Reviewed->value)),
                    default => $query,
                };
            });
    }

    /**
     * Persist English translations from form state without ever touching Indonesian source columns.
     *
     * @param  array<string, mixed>  $formState
     */
    public static function persistEnglishTranslations(Model $record, array $formState): void
    {
        if (! method_exists($record, 'translations')) {
            return;
        }

        $allowedFields = method_exists($record, 'translatableFields')
            ? $record::translatableFields()
            : [];

        $hasAnyField = false;
        foreach ($allowedFields as $field) {
            if (array_key_exists("translations_en_field_{$field}", $formState)) {
                $hasAnyField = true;
                break;
            }
        }

        if (! $hasAnyField) {
            return;
        }

        $hasNonEmptyField = false;
        foreach ($allowedFields as $field) {
            $raw = $formState["translations_en_field_{$field}"] ?? null;
            if (is_string($raw) && trim(strip_tags($raw)) !== '') {
                $hasNonEmptyField = true;
                break;
            }
        }

        if ($record->wasRecentlyCreated && ! $hasNonEmptyField) {
            return;
        }

        $status = ! empty($formState['translations_en_reviewed'])
            ? TranslationStatus::Reviewed
            : TranslationStatus::ManuallyTranslated;
        $markUpToDate = (bool) ($formState['translations_en_mark_up_to_date'] ?? false);

        $existing = \Illuminate\Support\Facades\DB::table('content_translations')
            ->where('translatable_type', $record->getMorphClass())
            ->where('translatable_id', $record->getKey())
            ->where('locale', 'en')
            ->get()
            ->keyBy('field');

        $now = now();
        $reviewerId = auth()->id();

        foreach ($allowedFields as $field) {
            $key = "translations_en_field_{$field}";
            if (! array_key_exists($key, $formState)) {
                continue;
            }

            $rawValue = $formState[$key];
            if (is_array($rawValue)) {
                continue;
            }
            $value = is_string($rawValue) ? trim($rawValue) : $rawValue;
            $currentRecord = $existing->get($field);

            if ($value === null || $value === '') {
                if ($currentRecord !== null) {
                    $currentRecord->delete();
                }
                continue;
            }

            $valueChanged = $currentRecord === null || $currentRecord->value !== $value;
            $isOutdated = $currentRecord?->is_outdated ?? false;

            if ($markUpToDate || $valueChanged || $status === TranslationStatus::Reviewed) {
                $isOutdated = false;
            }

            ContentTranslation::query()->updateOrCreate(
                [
                    'translatable_type' => $record->getMorphClass(),
                    'translatable_id' => $record->getKey(),
                    'locale' => 'en',
                    'field' => $field,
                ],
                [
                    'value' => $value,
                    'status' => $status->value,
                    'is_outdated' => $isOutdated,
                    'translated_at' => $valueChanged ? $now : ($currentRecord?->translated_at ?? $now),
                    'reviewed_by' => $status === TranslationStatus::Reviewed ? $reviewerId : null,
                    'reviewed_at' => $status === TranslationStatus::Reviewed ? $now : null,
                ]
            );
        }
    }

    /**
     * Load existing English translations into Filament form state.
     *
     * @return array<string, mixed>
     */
    public static function loadEnglishFormState(Model $record): array
    {
        if (! method_exists($record, 'translations')) {
            return [];
        }

        $records = $record->translations()
            ->where('locale', 'en')
            ->get();

        if ($records->isEmpty()) {
            return [
                'translations_en_reviewed' => false,
                'translations_en_mark_up_to_date' => false,
            ];
        }

        $state = [
            'translations_en_reviewed' => $records->every(
                fn (ContentTranslation $item): bool => $item->status === TranslationStatus::Reviewed
            ),
            'translations_en_mark_up_to_date' => false,
        ];

        foreach ($records as $item) {
            $state["translations_en_field_{$item->field}"] = $item->value;
        }

        return $state;
    }

    protected static function tabBadge(?Model $record): ?string
    {
        if ($record === null || ! method_exists($record, 'hasTranslation')) {
            return null;
        }

        if (! $record->hasTranslation('en')) {
            return 'Kosong';
        }

        if ($record->isTranslationOutdated('en')) {
            return 'Perlu Tinjau';
        }

        return $record->translationStatus('en') === TranslationStatus::Reviewed ? 'Reviewed' : 'Manual';
    }
}

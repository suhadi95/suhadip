<?php

namespace App\Filament\Support;

use Filament\Actions\BulkAction;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Collection;

class FeaturedSchema
{
    public static function homeToggle(): Toggle
    {
        return Toggle::make('featured')
            ->label('Unggulan Beranda')
            ->default(false)
            ->helperText('Memprioritaskan konten ini untuk tampil di halaman beranda.');
    }

    public static function briefCvToggle(): Toggle
    {
        return Toggle::make('featured_in_brief_cv')
            ->label('Unggulan CV Ringkas')
            ->default(false)
            ->helperText('Memprioritaskan entri ini untuk masuk ke mode CV Ringkas.');
    }

    public static function formSection(bool $withHome = true, bool $withBriefCv = true): Section
    {
        $fields = [];

        if ($withHome) {
            $fields[] = self::homeToggle();
        }

        if ($withBriefCv) {
            $fields[] = self::briefCvToggle();
        }

        return Section::make('Kurasi Unggulan')
            ->description('Atur visibilitas prioritas untuk Beranda dan/atau CV Ringkas secara terpisah.')
            ->columns($withHome && $withBriefCv ? 2 : 1)
            ->schema($fields);
    }

    /**
     * @return array<int, IconColumn>
     */
    public static function columns(bool $withHome = true, bool $withBriefCv = true): array
    {
        $columns = [];

        if ($withHome) {
            $columns[] = IconColumn::make('featured')
                ->label('Beranda')
                ->boolean()
                ->sortable();
        }

        if ($withBriefCv) {
            $columns[] = IconColumn::make('featured_in_brief_cv')
                ->label('CV Ringkas')
                ->boolean()
                ->sortable();
        }

        return $columns;
    }

    /**
     * @return array<int, TernaryFilter>
     */
    public static function filters(bool $withHome = true, bool $withBriefCv = true): array
    {
        $filters = [];

        if ($withHome) {
            $filters[] = TernaryFilter::make('featured')
                ->label('Unggulan Beranda')
                ->trueLabel('Unggulan')
                ->falseLabel('Bukan Unggulan');
        }

        if ($withBriefCv) {
            $filters[] = TernaryFilter::make('featured_in_brief_cv')
                ->label('Unggulan CV Ringkas')
                ->trueLabel('Unggulan')
                ->falseLabel('Bukan Unggulan');
        }

        return $filters;
    }

    /**
     * @return array<int, BulkAction>
     */
    public static function bulkActions(bool $withHome = true, bool $withBriefCv = true): array
    {
        $actions = [];

        if ($withHome) {
            $actions[] = BulkAction::make('mark_featured')
                ->label('Tandai Unggulan Beranda')
                ->authorizeIndividualRecords('update')
                ->action(fn (Collection $records) => $records->each->update(['featured' => true]))
                ->deselectRecordsAfterCompletion();

            $actions[] = BulkAction::make('unmark_featured')
                ->label('Lepas Unggulan Beranda')
                ->authorizeIndividualRecords('update')
                ->action(fn (Collection $records) => $records->each->update(['featured' => false]))
                ->deselectRecordsAfterCompletion();
        }

        if ($withBriefCv) {
            $actions[] = BulkAction::make('mark_featured_in_brief_cv')
                ->label('Tandai Unggulan CV Ringkas')
                ->authorizeIndividualRecords('update')
                ->action(fn (Collection $records) => $records->each->update(['featured_in_brief_cv' => true]))
                ->deselectRecordsAfterCompletion();

            $actions[] = BulkAction::make('unmark_featured_in_brief_cv')
                ->label('Lepas Unggulan CV Ringkas')
                ->authorizeIndividualRecords('update')
                ->action(fn (Collection $records) => $records->each->update(['featured_in_brief_cv' => false]))
                ->deselectRecordsAfterCompletion();
        }

        return $actions;
    }
}

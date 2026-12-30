<?php

namespace App\Filament\Support;

use App\Enums\ContentStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class PublicationStatusSchema
{
    public static function formSection(): Section
    {
        return Section::make('Publikasi & Visibilitas')
            ->description('Konten hanya tampil di situs publik jika berstatus Published dan tanggal publikasi telah tercapai.')
            ->columns(2)
            ->schema([
                Select::make('status')
                    ->label('Status Konten')
                    ->options(ContentStatus::class)
                    ->default(ContentStatus::Draft)
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (?ContentStatus $state, Get $get, Set $set): void {
                        if ($state === ContentStatus::Published && blank($get('published_at'))) {
                            $set('published_at', now()->format('Y-m-d H:i:s'));
                        }
                    }),

                DateTimePicker::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->native(false)
                    ->seconds(false)
                    ->required(fn (Get $get): bool => $get('status') === ContentStatus::Published || $get('status') === ContentStatus::Published->value)
                    ->helperText('Wajib diisi saat status Published. Tanggal di masa depan akan menunda penayangan publik.'),
            ]);
    }

    public static function statusColumn(): TextColumn
    {
        return TextColumn::make('status')
            ->label('Status')
            ->badge()
            ->sortable();
    }

    public static function publishedAtColumn(): TextColumn
    {
        return TextColumn::make('published_at')
            ->label('Dipublikasikan')
            ->dateTime('d M Y H:i')
            ->placeholder('Belum dijadwalkan')
            ->sortable();
    }

    public static function statusFilter(): SelectFilter
    {
        return SelectFilter::make('status')
            ->label('Status')
            ->options(ContentStatus::class);
    }
}

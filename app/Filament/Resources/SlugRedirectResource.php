<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SlugRedirectResource\Pages;
use App\Models\SlugRedirect;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SlugRedirectResource extends Resource
{
    protected static ?string $model = SlugRedirect::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Redirect Slug (301)';

    protected static ?string $modelLabel = 'Redirect Slug';

    protected static ?string $pluralModelLabel = 'Redirect Slug (301)';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('old_path')
                    ->label('Path Lama')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('new_path')
                    ->label('Path Tujuan')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('redirectable_type')
                    ->label('Tipe Entitas')
                    ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '-')
                    ->badge(),

                TextColumn::make('status_code')
                    ->label('Kode HTTP')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSlugRedirects::route('/'),
        ];
    }
}

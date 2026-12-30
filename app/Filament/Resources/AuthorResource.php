<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuthorResource\Pages;
use App\Models\Author;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class AuthorResource extends Resource
{
    protected static ?string $model = Author::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Publikasi';

    protected static ?string $navigationLabel = 'Data Penulis';

    protected static ?string $modelLabel = 'Penulis';

    protected static ?string $pluralModelLabel = 'Data Penulis';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Penulis')
                ->columns(2)
                ->schema([
                    TextInput::make('full_name')
                        ->label('Nama Penulis')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (?string $state, Set $set, ?Author $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),

                    TextInput::make('affiliation')
                        ->label('Afiliasi / Institusi')
                        ->maxLength(255),

                    TextInput::make('orcid_id')
                        ->label('ORCID iD')
                        ->maxLength(100),

                    TextInput::make('scopus_id')
                        ->label('Scopus Author ID')
                        ->maxLength(100),

                    TextInput::make('google_scholar_url')
                        ->label('URL Google Scholar')
                        ->url()
                        ->maxLength(255),

                    Toggle::make('is_owner')
                        ->label('Pemilik Portofolio')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('full_name')
            ->columns([
                TextColumn::make('full_name')
                    ->label('Nama Penulis')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('affiliation')
                    ->label('Afiliasi')
                    ->searchable(),

                TextColumn::make('publications_count')
                    ->label('Publikasi')
                    ->counts('publications')
                    ->sortable(),

                IconColumn::make('is_owner')
                    ->label('Pemilik')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => Pages\ListAuthors::route('/'),
            'create' => Pages\CreateAuthor::route('/create'),
            'edit' => Pages\EditAuthor::route('/{record}/edit'),
        ];
    }
}

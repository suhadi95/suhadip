<?php

namespace App\Filament\Resources\PublicationResource\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AuthorsRelationManager extends RelationManager
{
    protected static string $relationship = 'authors';

    protected static ?string $recordTitleAttribute = 'full_name';

    protected static ?string $title = 'Daftar & Urutan Penulis';

    protected static ?string $modelLabel = 'Penulis';

    protected static ?string $pluralModelLabel = 'Penulis Publikasi';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('full_name')
                ->label('Nama Penulis')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (?string $state, Set $set, $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique('authors', 'slug', ignoreRecord: true)
                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),

            TextInput::make('affiliation')
                ->label('Afiliasi')
                ->maxLength(255),

            TextInput::make('author_order')
                ->label('Urutan Penulis')
                ->numeric()
                ->default(1)
                ->minValue(1)
                ->required(),

            TextInput::make('author_role')
                ->label('Peran Penulis (Opsional)')
                ->maxLength(100),

            Toggle::make('is_corresponding')
                ->label('Corresponding Author')
                ->default(false),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('author_order')
            ->reorderable('author_order')
            ->columns([
                TextColumn::make('author_order')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('full_name')
                    ->label('Nama Penulis')
                    ->searchable(),

                TextColumn::make('affiliation')
                    ->label('Afiliasi'),

                TextColumn::make('author_role')
                    ->label('Peran'),

                IconColumn::make('is_corresponding')
                    ->label('Corresponding')
                    ->boolean(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->preloadRecordSelect()
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect(),
                        TextInput::make('author_order')
                            ->label('Urutan Penulis')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required(),
                        TextInput::make('author_role')
                            ->label('Peran Penulis (Opsional)')
                            ->maxLength(100),
                        Toggle::make('is_corresponding')
                            ->label('Corresponding Author')
                            ->default(false),
                    ]),
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DetachAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\DigitalProjectResource\RelationManagers;

use App\Filament\Support\TranslatableFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaRelationManager extends RelationManager
{
    protected static string $relationship = 'mediaItems';

    protected static ?string $title = 'Galeri Screenshot & Media';

    protected static ?string $modelLabel = 'Media';

    protected static ?string $pluralModelLabel = 'Media Proyek';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Select::make('media_type')
                    ->label('Jenis Media')
                    ->options([
                        'screenshot' => 'Screenshot Aplikasi',
                        'diagram' => 'Diagram / Arsitektur',
                        'other' => 'Lainnya',
                    ])
                    ->default('screenshot')
                    ->required(),

                TextInput::make('title')
                    ->label('Judul (Opsional)')
                    ->maxLength(255),

                TextInput::make('alt_text')
                    ->label('Teks Alternatif (Alt Text)')
                    ->required()
                    ->maxLength(255),

                TextInput::make('caption')
                    ->label('Keterangan (Opsional)')
                    ->maxLength(255),

                FileUpload::make('file_path')
                    ->label('Gambar')
                    ->disk('public')
                    ->directory('digital-projects/gallery')
                    ->image()
                    ->required()
                    ->maxSize(4096)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
            ], [
                'title' => ['label' => 'Judul'],
                'alt_text' => ['label' => 'Teks Alternatif (Alt Text)'],
                'caption' => ['label' => 'Keterangan'],
            ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('media_type')
                    ->label('Jenis')
                    ->badge(),

                TextColumn::make('title')
                    ->label('Judul')
                    ->placeholder('Tanpa judul'),

                TextColumn::make('alt_text')
                    ->label('Alt Text')
                    ->limit(40),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TranslatableFields::tableColumn(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->after(function ($record, $livewire): void {
                        $state = $livewire->mountedActions[0]['data'] ?? null;
                        if ($record && is_array($state)) {
                            TranslatableFields::persistEnglishTranslations($record, $state);
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        return array_merge($data, TranslatableFields::loadEnglishFormState($record));
                    })
                    ->after(function ($record, $livewire): void {
                        $state = $livewire->mountedActions[0]['data'] ?? null;
                        if ($record && is_array($state)) {
                            TranslatableFields::persistEnglishTranslations($record, $state);
                        }
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

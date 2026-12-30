<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Artikel & Media';

    protected static ?string $navigationLabel = 'Media';

    protected static ?string $modelLabel = 'Media';

    protected static ?string $pluralModelLabel = 'Pustaka Media';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Berkas Media')
                ->columns(2)
                ->schema([
                    Select::make('profile_id')
                        ->label('Profil (Opsional)')
                        ->relationship('profile', 'full_name')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    TextInput::make('title')
                        ->label('Judul Berkas')
                        ->required()
                        ->maxLength(255),

                    Select::make('visibility')
                        ->label('Visibilitas')
                        ->options([
                            'private' => 'Privat (Private Storage)',
                            'public' => 'Publik (Public Storage)',
                        ])
                        ->default('private')
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (?string $state, Set $set): void {
                            $set('disk', $state === 'public' ? 'public' : 'local');
                        }),

                    Select::make('disk')
                        ->label('Disk Penyimpanan')
                        ->options([
                            'local' => 'Private Disk (local)',
                            'public' => 'Public Disk (public)',
                        ])
                        ->default('local')
                        ->disabled()
                        ->dehydrated()
                        ->helperText('Otomatis mengikuti visibilitas: Privat selalu memakai disk local.')
                        ->required(),

                    TextInput::make('collection')
                        ->label('Koleksi / Kategori Media')
                        ->maxLength(100),

                    TextInput::make('alt_text')
                        ->label('Alt Text (Untuk Gambar)')
                        ->maxLength(255),

                    TextInput::make('caption')
                        ->label('Keterangan (Opsional)')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    FileUpload::make('file_path')
                        ->label('Unggah Berkas')
                        ->disk(fn (Get $get): string => $get('visibility') === 'public' ? 'public' : 'local')
                        ->directory(fn (Get $get): string => $get('visibility') === 'public' ? 'media/public' : 'private/media')
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                        ->required()
                        ->maxSize(10240)
                        ->helperText('Format diizinkan: PDF, JPG, PNG, WebP (maks. 10 MB).')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('visibility')
                    ->label('Visibilitas')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'public' ? 'success' : 'warning'),

                TextColumn::make('disk')
                    ->label('Disk')
                    ->badge(),

                TextColumn::make('collection')
                    ->label('Koleksi')
                    ->placeholder('Umum'),

                TextColumn::make('created_at')
                    ->label('Diunggah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('visibility')
                    ->label('Visibilitas')
                    ->options([
                        'private' => 'Privat',
                        'public' => 'Publik',
                    ]),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Unduh')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('gray')
                    ->url(fn (Media $record): string => route('admin.private-files.media-download', ['media' => $record]))
                    ->openUrlInNewTab()
                    ->visible(fn (Media $record): bool => filled($record->file_path)),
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
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}

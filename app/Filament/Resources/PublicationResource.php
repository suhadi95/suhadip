<?php

namespace App\Filament\Resources;

use App\Enums\PublicationType;
use App\Filament\Resources\PublicationResource\Pages;
use App\Filament\Resources\PublicationResource\RelationManagers\AuthorsRelationManager;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Publication;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Publikasi';

    protected static ?string $navigationLabel = 'Publikasi';

    protected static ?string $modelLabel = 'Publikasi';

    protected static ?string $pluralModelLabel = 'Data Publikasi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Metadata Bibliografis')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('publication_type')
                            ->label('Jenis Publikasi')
                            ->options(PublicationType::class)
                            ->default(PublicationType::JournalArticle)
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Publikasi')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?Publication $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('publication_year')
                            ->label('Tahun Terbit')
                            ->numeric()
                            ->required()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 2),

                        DatePicker::make('publication_date')
                            ->label('Tanggal Terbit (Opsional)')
                            ->native(false),

                        TextInput::make('journal_or_publisher')
                            ->label('Nama Jurnal / Penerbit / Konferensi')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('volume')
                            ->label('Volume')
                            ->maxLength(50),

                        TextInput::make('issue')
                            ->label('Nomor / Issue')
                            ->maxLength(50),

                        TextInput::make('pages')
                            ->label('Halaman')
                            ->maxLength(50),

                        TextInput::make('isbn_issn')
                            ->label('ISSN / ISBN')
                            ->maxLength(100),

                        TextInput::make('doi')
                            ->label('DOI')
                            ->maxLength(255),

                        TextInput::make('indexing_label')
                            ->label('Label Indeksasi (Terverifikasi)')
                            ->maxLength(100)
                            ->helperText('Isi hanya berdasarkan indeksasi yang dapat diverifikasi.'),

                        Toggle::make('is_indexing_verified')
                            ->label('Indeksasi Terverifikasi'),
                    ]),

                Section::make('Tautan Sumber & Abstrak')
                    ->columns(2)
                    ->schema([
                        TextInput::make('official_url')
                            ->label('Tautan Sumber Resmi')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('pdf_url')
                            ->label('Tautan PDF Resmi (Opsional)')
                            ->url()
                            ->maxLength(255),

                        Textarea::make('abstract')
                            ->label('Abstrak')
                            ->rows(4)
                            ->columnSpanFull(),

                        Toggle::make('show_abstract_publicly')
                            ->label('Tampilkan Abstrak di Halaman Publik')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'translated_title' => ['label' => 'Judul Terjemahan (Pendamping, Opsional)', 'source_field' => 'title'],
                'abstract' => ['label' => 'Abstrak', 'type' => 'textarea', 'rows' => 5],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('publication_year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(55)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('publication_type')
                    ->label('Jenis')
                    ->badge()
                    ->sortable(),

                TextColumn::make('publication_year')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('journal_or_publisher')
                    ->label('Jurnal / Penerbit')
                    ->limit(35)
                    ->searchable(),

                TextColumn::make('authors_count')
                    ->label('Penulis')
                    ->counts('authors')
                    ->sortable(),

                ...FeaturedSchema::columns(withHome: true, withBriefCv: true),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('publication_type')
                    ->label('Jenis Publikasi')
                    ->options(PublicationType::class),
                ...FeaturedSchema::filters(withHome: true, withBriefCv: true),
                PublicationStatusSchema::statusFilter(),
                TranslatableFields::tableFilter(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ...FeaturedSchema::bulkActions(withHome: true, withBriefCv: true),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            AuthorsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPublications::route('/'),
            'create' => Pages\CreatePublication::route('/create'),
            'edit' => Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}

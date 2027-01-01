<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AwardResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Award;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class AwardResource extends Resource
{
    protected static ?string $model = Award::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static string|UnitEnum|null $navigationGroup = 'Portofolio Profesional';

    protected static ?string $navigationLabel = 'Penghargaan';

    protected static ?string $modelLabel = 'Penghargaan';

    protected static ?string $pluralModelLabel = 'Penghargaan';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Detail Penghargaan')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('award_level')
                            ->label('Tingkat Penghargaan')
                            ->options([
                                'international' => 'Internasional',
                                'national' => 'Nasional',
                                'regional' => 'Regional / Provinsi',
                                'institutional' => 'Institusi / Internal',
                                'other' => 'Lainnya',
                            ]),

                        TextInput::make('title')
                            ->label('Nama Penghargaan')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?Award $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('awarding_body')
                            ->label('Lembaga Pemberi')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('award_year')
                            ->label('Tahun')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 1),

                        DatePicker::make('award_date')
                            ->label('Tanggal Penghargaan (Opsional)')
                            ->native(false),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('evidence_url')
                            ->label('Tautan Referensi Publik (Opsional)')
                            ->url()
                            ->maxLength(255),

                        FileUpload::make('private_evidence_path')
                            ->label('Berkas Bukti / Piagam Privat (PDF)')
                            ->disk('local')
                            ->directory('private/awards')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage. Tidak ditampilkan ke publik.'),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Nama Penghargaan'],
                'awarding_body' => ['label' => 'Lembaga Pemberi'],
                'award_level' => ['label' => 'Tingkat Penghargaan'],
                'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('award_year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Penghargaan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('awarding_body')
                    ->label('Pemberi')
                    ->searchable(),

                TextColumn::make('award_year')
                    ->label('Tahun')
                    ->sortable(),

                ...FeaturedSchema::columns(withHome: true, withBriefCv: true),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAwards::route('/'),
            'create' => Pages\CreateAward::route('/create'),
            'edit' => Pages\EditAward::route('/{record}/edit'),
        ];
    }
}

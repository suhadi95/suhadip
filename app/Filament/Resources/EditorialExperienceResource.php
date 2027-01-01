<?php

namespace App\Filament\Resources;

use App\Enums\EditorialRole;
use App\Filament\Resources\EditorialExperienceResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\EditorialExperience;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class EditorialExperienceResource extends Resource
{
    protected static ?string $model = EditorialExperience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Portofolio Profesional';

    protected static ?string $navigationLabel = 'Editor & Reviewer';

    protected static ?string $modelLabel = 'Pengalaman Editorial';

    protected static ?string $pluralModelLabel = 'Editor & Reviewer';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Informasi Editor / Reviewer Jurnal')
                    ->description('Jangan menyimpan naskah manuskrip atau isi peer-review yang bersifat rahasia.')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('role')
                            ->label('Peran Editorial')
                            ->options(EditorialRole::class)
                            ->default(EditorialRole::Reviewer)
                            ->required(),

                        TextInput::make('journal_name')
                            ->label('Nama Jurnal')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('publisher')
                            ->label('Penerbit')
                            ->maxLength(255),

                        TextInput::make('issn')
                            ->label('ISSN / e-ISSN')
                            ->maxLength(100),

                        TextInput::make('journal_url')
                            ->label('URL Resmi Jurnal')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('start_year')
                            ->label('Tahun Mulai')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 1),

                        TextInput::make('end_year')
                            ->label('Tahun Selesai')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 5)
                            ->gte('start_year')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_current')),

                        Toggle::make('is_current')
                            ->label('Masih Aktif')
                            ->live(),

                        TextInput::make('period_label')
                            ->label('Keterangan Periode (Opsional)')
                            ->maxLength(100),

                        Textarea::make('description')
                            ->label('Catatan Publik (Opsional)')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('evidence_url')
                            ->label('Tautan Bukti Publik (Opsional)')
                            ->url()
                            ->maxLength(255),

                        FileUpload::make('private_evidence_path')
                            ->label('Bukti Penugasan Privat (PDF)')
                            ->disk('local')
                            ->directory('private/editorial-evidences')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage. Tidak ditampilkan ke publik.'),
                    ]),

                FeaturedSchema::formSection(withHome: false, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'period_label' => ['label' => 'Keterangan Periode'],
                'description' => ['label' => 'Catatan Publik', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_year', 'desc')
            ->columns([
                TextColumn::make('journal_name')
                    ->label('Jurnal')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->sortable(),

                TextColumn::make('publisher')
                    ->label('Penerbit')
                    ->searchable(),

                TextColumn::make('start_year')
                    ->label('Mulai')
                    ->sortable(),

                IconColumn::make('is_current')
                    ->label('Aktif')
                    ->boolean(),

                ...FeaturedSchema::columns(withHome: false, withBriefCv: true),
                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Peran')
                    ->options(EditorialRole::class),
                ...FeaturedSchema::filters(withHome: false, withBriefCv: true),
                PublicationStatusSchema::statusFilter(),
                TranslatableFields::tableFilter(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ...FeaturedSchema::bulkActions(withHome: false, withBriefCv: true),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEditorialExperiences::route('/'),
            'create' => Pages\CreateEditorialExperience::route('/create'),
            'edit' => Pages\EditEditorialExperience::route('/{record}/edit'),
        ];
    }
}

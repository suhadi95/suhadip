<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicPositionResource\Pages;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\AcademicPosition;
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
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AcademicPositionResource extends Resource
{
    protected static ?string $model = AcademicPosition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Profil & Identitas';

    protected static ?string $navigationLabel = 'Jabatan Akademik';

    protected static ?string $modelLabel = 'Jabatan Akademik';

    protected static ?string $pluralModelLabel = 'Jabatan Akademik';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Detail Jabatan Fungsional / Akademik')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('position_title')
                            ->label('Jabatan Akademik')
                            ->placeholder('Mis. Asisten Ahli, Lektor, Lektor Kepala, Guru Besar')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('rank_grade')
                            ->label('Pangkat / Golongan')
                            ->maxLength(100),

                        TextInput::make('institution')
                            ->label('Institusi')
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('tmt_date')
                            ->label('TMT Jabatan')
                            ->native(false)
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Berakhir')
                            ->native(false)
                            ->afterOrEqual('tmt_date')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_current')),

                        Toggle::make('is_current')
                            ->label('Jabatan Aktif Saat Ini')
                            ->live(),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        TextInput::make('decree_number')
                            ->label('Nomor SK (Opsional)')
                            ->maxLength(255),

                        FileUpload::make('private_decree_path')
                            ->label('Berkas SK Privat (PDF)')
                            ->disk('local')
                            ->directory('private/academic-positions')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage. Tidak ditampilkan ke publik.'),

                        Textarea::make('notes')
                            ->label('Catatan Publik (Opsional)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                PublicationStatusSchema::formSection(),
            ], [
                'position_title' => ['label' => 'Jabatan Akademik'],
                'rank_grade' => ['label' => 'Pangkat / Golongan'],
                'institution' => ['label' => 'Institusi'],
                'notes' => ['label' => 'Catatan Publik', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tmt_date', 'desc')
            ->columns([
                TextColumn::make('position_title')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('institution')
                    ->label('Institusi')
                    ->searchable(),

                TextColumn::make('tmt_date')
                    ->label('TMT')
                    ->date('d M Y')
                    ->sortable(),

                IconColumn::make('is_current')
                    ->label('Aktif')
                    ->boolean(),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                PublicationStatusSchema::statusFilter(),
                TranslatableFields::tableFilter(),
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
            'index' => Pages\ListAcademicPositions::route('/'),
            'create' => Pages\CreateAcademicPosition::route('/create'),
            'edit' => Pages\EditAcademicPosition::route('/{record}/edit'),
        ];
    }
}

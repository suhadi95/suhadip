<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EducationResource\Pages;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Education;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class EducationResource extends Resource
{
    protected static ?string $model = Education::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Profil & Identitas';

    protected static ?string $navigationLabel = 'Pendidikan';

    protected static ?string $modelLabel = 'Pendidikan';

    protected static ?string $pluralModelLabel = 'Riwayat Pendidikan';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Riwayat Pendidikan')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('degree_level')
                            ->label('Jenjang')
                            ->options([
                                'D3' => 'D3',
                                'D4' => 'D4 / Sarjana Terapan',
                                'S1' => 'S1 / Sarjana',
                                'Profesi' => 'Profesi',
                                'S2' => 'S2 / Magister',
                                'S3' => 'S3 / Doktor',
                                'Postdoc' => 'Postdoctoral',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->required(),

                        TextInput::make('field_of_study')
                            ->label('Bidang Studi / Program Studi')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('institution')
                            ->label('Institusi / Universitas')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('location')
                            ->label('Kota / Negara')
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        TextInput::make('start_year')
                            ->label('Tahun Masuk')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 1),

                        TextInput::make('end_year')
                            ->label('Tahun Lulus')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 10)
                            ->gte('start_year')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_current')),

                        Toggle::make('is_current')
                            ->label('Sedang Berlangsung')
                            ->live()
                            ->columnSpanFull(),

                        TextInput::make('thesis_title')
                            ->label('Judul Tugas Akhir / Tesis / Disertasi')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Keterangan Tambahan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                PublicationStatusSchema::formSection(),
            ], [
                'field_of_study' => ['label' => 'Bidang Studi / Program Studi'],
                'institution' => ['label' => 'Institusi / Universitas'],
                'location' => ['label' => 'Kota / Negara'],
                'thesis_title' => ['label' => 'Judul Tugas Akhir / Tesis / Disertasi'],
                'description' => ['label' => 'Keterangan Tambahan', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('degree_level')
                    ->label('Jenjang')
                    ->badge()
                    ->sortable(),

                TextColumn::make('field_of_study')
                    ->label('Bidang Studi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('institution')
                    ->label('Institusi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('start_year')
                    ->label('Mulai')
                    ->sortable(),

                TextColumn::make('end_year')
                    ->label('Lulus')
                    ->placeholder('Berlangsung')
                    ->sortable(),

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
            'index' => Pages\ListEducations::route('/'),
            'create' => Pages\CreateEducation::route('/create'),
            'edit' => Pages\EditEducation::route('/{record}/edit'),
        ];
    }
}

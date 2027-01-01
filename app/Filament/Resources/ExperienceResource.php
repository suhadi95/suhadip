<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExperienceResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Experience;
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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Profil & Identitas';

    protected static ?string $navigationLabel = 'Pengalaman';

    protected static ?string $modelLabel = 'Pengalaman';

    protected static ?string $pluralModelLabel = 'Riwayat Pengalaman';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Detail Pengalaman')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('experience_type')
                            ->label('Kategori Pengalaman')
                            ->options([
                                'academic' => 'Akademik / Struktural Kampus',
                                'industry' => 'Industri / Praktisi',
                                'organization' => 'Organisasi Profesi',
                                'consulting' => 'Konsultansi / Tenaga Ahli',
                                'other' => 'Lainnya',
                            ])
                            ->default('academic')
                            ->required(),

                        TextInput::make('title')
                            ->label('Jabatan / Peran')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('organization')
                            ->label('Institusi / Organisasi')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('location')
                            ->label('Lokasi')
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->native(false),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->native(false)
                            ->afterOrEqual('start_date')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_current')),

                        Toggle::make('is_current')
                            ->label('Masih Menjabat / Aktif')
                            ->live()
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi Tugas & Kontribusi')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                FeaturedSchema::formSection(withHome: false, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Jabatan / Peran'],
                'organization' => ['label' => 'Institusi / Organisasi'],
                'location' => ['label' => 'Lokasi'],
                'description' => ['label' => 'Deskripsi Tugas & Kontribusi', 'type' => 'textarea', 'rows' => 4],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Jabatan / Peran')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('organization')
                    ->label('Organisasi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('experience_type')
                    ->label('Kategori')
                    ->badge(),

                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date('M Y')
                    ->sortable(),

                ...FeaturedSchema::columns(withHome: false, withBriefCv: true),
                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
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
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}

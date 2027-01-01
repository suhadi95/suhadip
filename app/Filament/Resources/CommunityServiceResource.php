<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommunityServiceResource\Pages;
use App\Filament\Resources\CommunityServiceResource\RelationManagers\MembersRelationManager;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\CommunityService;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class CommunityServiceResource extends Resource
{
    protected static ?string $model = CommunityService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Tridarma';

    protected static ?string $navigationLabel = 'Pengabdian Masyarakat';

    protected static ?string $modelLabel = 'Pengabdian Masyarakat';

    protected static ?string $pluralModelLabel = 'Pengabdian kepada Masyarakat';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Informasi Pengabdian kepada Masyarakat')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('role')
                            ->label('Peran')
                            ->default('Ketua')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('title')
                            ->label('Judul Kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?CommunityService $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('service_type')
                            ->label('Jenis Pengabdian')
                            ->maxLength(100),

                        TextInput::make('scheme')
                            ->label('Skema')
                            ->maxLength(255),

                        TextInput::make('start_year')
                            ->label('Tahun Mulai')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 5),

                        TextInput::make('end_year')
                            ->label('Tahun Selesai')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 10)
                            ->gte('start_year')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_ongoing')),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->native(false),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->native(false)
                            ->afterOrEqual('start_date')
                            ->disabled(fn (Get $get): bool => (bool) $get('is_ongoing')),

                        Toggle::make('is_ongoing')
                            ->label('Sedang Berjalan')
                            ->live(),

                        TextInput::make('partner')
                            ->label('Mitra Pengabdian')
                            ->maxLength(255),

                        TextInput::make('location')
                            ->label('Lokasi Kegiatan')
                            ->maxLength(255),

                        TextInput::make('funding_source')
                            ->label('Sumber Dana Publik (Opsional)')
                            ->maxLength(255),

                        TextInput::make('public_url')
                            ->label('Tautan Publik (Opsional)')
                            ->url()
                            ->maxLength(255),
                    ]),

                Section::make('Ringkasan & Luaran')
                    ->schema([
                        Textarea::make('summary')
                            ->label('Ringkasan')
                            ->rows(3),

                        RichEditor::make('description')
                            ->label('Uraian Kegiatan'),

                        Textarea::make('outputs')
                            ->label('Luaran Kegiatan')
                            ->rows(3),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Judul Kegiatan'],
                'service_type' => ['label' => 'Jenis Pengabdian'],
                'scheme' => ['label' => 'Skema'],
                'role' => ['label' => 'Peran'],
                'partner' => ['label' => 'Mitra Pengabdian'],
                'location' => ['label' => 'Lokasi Kegiatan'],
                'funding_source' => ['label' => 'Sumber Dana Publik'],
                'summary' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
                'description' => ['label' => 'Uraian Kegiatan', 'type' => 'rich_editor'],
                'outputs' => ['label' => 'Luaran Kegiatan', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(60)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('partner')
                    ->label('Mitra')
                    ->searchable(),

                TextColumn::make('start_year')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('members_count')
                    ->label('Anggota')
                    ->counts('members')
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

    public static function getRelations(): array
    {
        return [
            MembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCommunityServices::route('/'),
            'create' => Pages\CreateCommunityService::route('/create'),
            'edit' => Pages\EditCommunityService::route('/{record}/edit'),
        ];
    }
}

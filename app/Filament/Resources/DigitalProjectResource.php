<?php

namespace App\Filament\Resources;

use App\Enums\AccessMode;
use App\Enums\DeploymentEnvironment;
use App\Enums\DevelopmentStatus;
use App\Enums\DigitalProjectType;
use App\Enums\PortfolioVisibility;
use App\Filament\Resources\DigitalProjectResource\Pages;
use App\Filament\Resources\DigitalProjectResource\RelationManagers\MediaRelationManager;
use App\Filament\Resources\DigitalProjectResource\RelationManagers\MembersRelationManager;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\DigitalProject;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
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

class DigitalProjectResource extends Resource
{
    protected static ?string $model = DigitalProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCommandLine;

    protected static string|UnitEnum|null $navigationGroup = 'Karya Digital';

    protected static ?string $navigationLabel = 'Karya Digital';

    protected static ?string $modelLabel = 'Karya Digital';

    protected static ?string $pluralModelLabel = 'Karya Digital';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Identitas Karya Digital')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('project_type')
                            ->label('Jenis Aplikasi / Karya')
                            ->options(DigitalProjectType::class)
                            ->default(DigitalProjectType::WebApp)
                            ->required(),

                        TextInput::make('title')
                            ->label('Nama Aplikasi / Proyek')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?DigitalProject $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('role')
                            ->label('Peran Pemilik')
                            ->maxLength(150),

                        TextInput::make('version')
                            ->label('Versi (Opsional)')
                            ->maxLength(50),

                        TextInput::make('release_year')
                            ->label('Tahun Rilis')
                            ->numeric()
                            ->minValue(1990)
                            ->maxValue((int) now()->year + 2),

                        Select::make('development_status')
                            ->label('Status Pengembangan')
                            ->options(DevelopmentStatus::class)
                            ->default(DevelopmentStatus::Active)
                            ->required(),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->native(false),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->native(false)
                            ->afterOrEqual('start_date'),

                        TagsInput::make('platforms')
                            ->label('Platform')
                            ->placeholder('Mis. Web, Android, Windows')
                            ->helperText('Tekan Enter untuk menambah platform.'),

                        TagsInput::make('technology_stack')
                            ->label('Tech Stack')
                            ->placeholder('Mis. Laravel, PostgreSQL, Tailwind CSS')
                            ->helperText('Tekan Enter untuk menambah teknologi.'),

                        Textarea::make('summary')
                            ->label('Ringkasan Proyek')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label('Deskripsi & Fitur Utama')
                            ->columnSpanFull(),

                        Textarea::make('team_description')
                            ->label('Keterangan Umum Kolaborasi (Opsional)')
                            ->rows(2)
                            ->helperText('Catatan umum kolaborasi. Data anggota terstruktur tetap dikelola melalui tab Anggota Tim.')
                            ->columnSpanFull(),

                        FileUpload::make('featured_image_path')
                            ->label('Gambar Utama / Screenshot Publik')
                            ->disk('public')
                            ->directory('digital-projects/featured')
                            ->image()
                            ->maxSize(4096),
                    ]),

                Section::make('Status Visibilitas, Deployment & Akses')
                    ->description('Tiga atribut ini terpisah. Proyek Local Only dapat ditampilkan tanpa URL demo, dan URL tidak menentukan status online.')
                    ->columns(3)
                    ->schema([
                        Select::make('portfolio_visibility')
                            ->label('Visibilitas Portofolio')
                            ->options(PortfolioVisibility::class)
                            ->default(PortfolioVisibility::Public)
                            ->required(),

                        Select::make('deployment_environment')
                            ->label('Lingkungan Deployment')
                            ->options(DeploymentEnvironment::class)
                            ->default(DeploymentEnvironment::LocalOnly)
                            ->required(),

                        Select::make('access_mode')
                            ->label('Mode Akses')
                            ->options(AccessMode::class)
                            ->default(AccessMode::Public)
                            ->required(),
                    ]),

                Section::make('Tautan Publik (Opsional)')
                    ->description('Jangan memasukkan URL intranet, IP lokal, kredensial, atau repository privat.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('app_url')
                            ->label('URL Aplikasi Publik')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('demo_url')
                            ->label('URL Demo Publik')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('documentation_url')
                            ->label('URL Dokumentasi')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('repository_url')
                            ->label('URL Repository Publik')
                            ->url()
                            ->maxLength(255),

                        Toggle::make('is_repository_public')
                            ->label('Repository Bersifat Publik dan Boleh Ditampilkan')
                            ->default(false)
                            ->columnSpanFull(),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: false),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Nama Karya'],
                'summary' => ['label' => 'Ringkasan Singkat', 'type' => 'textarea', 'rows' => 3],
                'description' => ['label' => 'Deskripsi Lengkap', 'type' => 'rich_editor'],
                'role' => ['label' => 'Peran'],
                'team_description' => ['label' => 'Keterangan Umum Kolaborasi', 'type' => 'textarea', 'rows' => 2],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('release_year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Karya')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('project_type')
                    ->label('Jenis')
                    ->badge(),

                TextColumn::make('portfolio_visibility')
                    ->label('Visibilitas')
                    ->badge(),

                TextColumn::make('deployment_environment')
                    ->label('Deployment')
                    ->badge(),

                TextColumn::make('access_mode')
                    ->label('Akses')
                    ->badge(),

                ...FeaturedSchema::columns(withHome: true, withBriefCv: false),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('project_type')
                    ->label('Jenis')
                    ->options(DigitalProjectType::class),
                SelectFilter::make('portfolio_visibility')
                    ->label('Visibilitas')
                    ->options(PortfolioVisibility::class),
                SelectFilter::make('deployment_environment')
                    ->label('Deployment')
                    ->options(DeploymentEnvironment::class),
                SelectFilter::make('access_mode')
                    ->label('Akses')
                    ->options(AccessMode::class),
                ...FeaturedSchema::filters(withHome: true, withBriefCv: false),
                PublicationStatusSchema::statusFilter(),
                TranslatableFields::tableFilter(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ...FeaturedSchema::bulkActions(withHome: true, withBriefCv: false),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            MembersRelationManager::class,
            MediaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDigitalProjects::route('/'),
            'create' => Pages\CreateDigitalProject::route('/create'),
            'edit' => Pages\EditDigitalProject::route('/{record}/edit'),
        ];
    }
}

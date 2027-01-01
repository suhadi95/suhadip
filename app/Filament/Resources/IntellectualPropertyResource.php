<?php

namespace App\Filament\Resources;

use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Filament\Resources\IntellectualPropertyResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\IntellectualProperty;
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
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class IntellectualPropertyResource extends Resource
{
    protected static ?string $model = IntellectualProperty::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Portofolio Profesional';

    protected static ?string $navigationLabel = 'HKI';

    protected static ?string $modelLabel = 'HKI';

    protected static ?string $pluralModelLabel = 'Hak Kekayaan Intelektual (HKI)';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Data HKI & Status Hukum')
                    ->description('Status hukum wajib mengikuti proses resmi dan jenis HKI yang sebenarnya.')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('ip_type')
                            ->label('Jenis HKI')
                            ->options(IpType::class)
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Karya / Invensi')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?IntellectualProperty $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        Select::make('legal_status')
                            ->label('Status Hukum')
                            ->options(IpLegalStatus::class)
                            ->default(IpLegalStatus::Filed)
                            ->required(),

                        TextInput::make('application_number')
                            ->label('Nomor Permohonan')
                            ->maxLength(120),

                        TextInput::make('certificate_number')
                            ->label('Nomor Pencatatan / Sertifikat')
                            ->maxLength(120),

                        DatePicker::make('application_date')
                            ->label('Tanggal Permohonan')
                            ->native(false),

                        DatePicker::make('grant_date')
                            ->label('Tanggal Pencatatan / Granted')
                            ->native(false)
                            ->afterOrEqual('application_date'),

                        TextInput::make('creator')
                            ->label('Pencipta / Inventor')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('rights_holder')
                            ->label('Pemegang Hak')
                            ->maxLength(255),

                        TextInput::make('official_url')
                            ->label('Tautan Basis Data Resmi (PDKI / DJKI)')
                            ->url()
                            ->maxLength(255),

                        Textarea::make('contribution')
                            ->label('Ringkasan Karya / Kontribusi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Dokumen Sertifikat HKI')
                    ->columns(2)
                    ->schema([
                        Toggle::make('show_certificate_publicly')
                            ->label('Izinkan Tampilkan Sertifikat Publik')
                            ->default(false)
                            ->columnSpanFull(),

                        FileUpload::make('public_certificate_path')
                            ->label('Sertifikat HKI Publik (Opsional)')
                            ->disk('public')
                            ->directory('ip/certificates-public')
                            ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg'])
                            ->maxSize(5120),

                        FileUpload::make('private_certificate_path')
                            ->label('Sertifikat HKI Privat (PDF)')
                            ->disk('local')
                            ->directory('private/ip/certificates')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage untuk arsip internal.'),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Judul Karya / Invensi'],
                'contribution' => ['label' => 'Ringkasan Karya / Kontribusi', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('grant_date', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(50)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('ip_type')
                    ->label('Jenis HKI')
                    ->badge()
                    ->sortable(),

                TextColumn::make('legal_status')
                    ->label('Status Hukum')
                    ->badge()
                    ->sortable(),

                TextColumn::make('certificate_number')
                    ->label('No. Sertifikat')
                    ->searchable(),

                ...FeaturedSchema::columns(withHome: true, withBriefCv: true),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('ip_type')
                    ->label('Jenis HKI')
                    ->options(IpType::class),
                SelectFilter::make('legal_status')
                    ->label('Status Hukum')
                    ->options(IpLegalStatus::class),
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
            'index' => Pages\ListIntellectualProperties::route('/'),
            'create' => Pages\CreateIntellectualProperty::route('/create'),
            'edit' => Pages\EditIntellectualProperty::route('/{record}/edit'),
        ];
    }
}

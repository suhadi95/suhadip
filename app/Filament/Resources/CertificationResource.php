<?php

namespace App\Filament\Resources;

use App\Enums\CertificationRecordType;
use App\Filament\Resources\CertificationResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Certification;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class CertificationResource extends Resource
{
    protected static ?string $model = Certification::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Portofolio Profesional';

    protected static ?string $navigationLabel = 'Sertifikasi & Pelatihan';

    protected static ?string $modelLabel = 'Sertifikasi / Pelatihan';

    protected static ?string $pluralModelLabel = 'Sertifikasi & Pelatihan';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Detail Sertifikasi / Pengembangan Profesional')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('record_type')
                            ->label('Jenis Catatan')
                            ->options(CertificationRecordType::class)
                            ->default(CertificationRecordType::Certification)
                            ->required(),

                        TextInput::make('title')
                            ->label('Nama Sertifikasi / Pelatihan / Kursus')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('issuer')
                            ->label('Lembaga Penerbit / Penyelenggara')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('credential_number')
                            ->label('Nomor Kredensial (Opsional)')
                            ->maxLength(150),

                        TextInput::make('credential_url')
                            ->label('Tautan Verifikasi Kredensial (Opsional)')
                            ->url()
                            ->maxLength(255),

                        DatePicker::make('issue_date')
                            ->label('Tanggal Terbit / Pelaksanaan')
                            ->native(false),

                        DatePicker::make('expiry_date')
                            ->label('Tanggal Berlaku Hingga')
                            ->native(false)
                            ->afterOrEqual('issue_date')
                            ->disabled(fn (Get $get): bool => (bool) $get('does_not_expire')),

                        Toggle::make('does_not_expire')
                            ->label('Berlaku Seumur Hidup / Tidak Kedaluwarsa')
                            ->live()
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('private_certificate_path')
                            ->label('Berkas Sertifikat Privat (PDF)')
                            ->disk('local')
                            ->directory('private/certifications')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage. Tidak ditampilkan ke publik.')
                            ->columnSpanFull(),
                    ]),

                FeaturedSchema::formSection(withHome: false, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Nama Sertifikasi / Pelatihan / Kursus'],
                'issuer' => ['label' => 'Lembaga Penerbit / Penyelenggara'],
                'description' => ['label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('issue_date', 'desc')
            ->columns([
                TextColumn::make('record_type')
                    ->label('Jenis')
                    ->badge()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('issuer')
                    ->label('Penerbit')
                    ->searchable(),

                TextColumn::make('issue_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                ...FeaturedSchema::columns(withHome: false, withBriefCv: true),
                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('record_type')
                    ->label('Jenis Catatan')
                    ->options(CertificationRecordType::class),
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
            'index' => Pages\ListCertifications::route('/'),
            'create' => Pages\CreateCertification::route('/create'),
            'edit' => Pages\EditCertification::route('/{record}/edit'),
        ];
    }
}

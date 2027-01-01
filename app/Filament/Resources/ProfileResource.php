<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Profile;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Profil & Identitas';

    protected static ?string $navigationLabel = 'Profil Akademik';

    protected static ?string $modelLabel = 'Profil';

    protected static ?string $pluralModelLabel = 'Profil Akademik';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Identitas Utama')
                ->columns(2)
                ->schema([
                    TextInput::make('full_name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (?string $state, Set $set, ?Profile $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                        ->helperText('Huruf kecil, angka, dan tanda hubung.'),

                    TextInput::make('academic_prefix')
                        ->label('Gelar Depan')
                        ->maxLength(100),

                    TextInput::make('academic_suffix')
                        ->label('Gelar Belakang')
                        ->maxLength(100),

                    TextInput::make('headline')
                        ->label('Posisi / Ringkasan Peran')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    TextInput::make('affiliation')
                        ->label('Institusi / Afiliasi')
                        ->maxLength(255),

                    TextInput::make('faculty')
                        ->label('Fakultas')
                        ->maxLength(255),

                    TextInput::make('department')
                        ->label('Program Studi / Departemen')
                        ->maxLength(255),

                    Select::make('user_id')
                        ->label('Akun Pemilik')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    Toggle::make('is_primary')
                        ->label('Profil Utama Website')
                        ->helperText('Menandai profil utama yang ditampilkan di beranda dan halaman profil.'),
                ]),

            Section::make('Biografi & Kontak Publik')
                ->schema([
                    Textarea::make('short_bio')
                        ->label('Ringkasan Singkat')
                        ->rows(3)
                        ->maxLength(1000),

                    RichEditor::make('biography')
                        ->label('Biografi Lengkap'),

                    TextInput::make('public_email')
                        ->label('Email Publik')
                        ->email()
                        ->maxLength(255)
                        ->helperText('Hanya isi email yang memang diizinkan tampil di halaman publik.'),

                    TextInput::make('office_location')
                        ->label('Lokasi Kantor / Ruang Kerja')
                        ->maxLength(255),
                ]),

            Section::make('Identitas Akademik Eksternal')
                ->columns(2)
                ->schema([
                    TextInput::make('orcid_id')
                        ->label('ORCID iD')
                        ->placeholder('0000-0000-0000-0000')
                        ->helperText('Masukkan ID ORCID; tautan ke orcid.org dibuat otomatis.')
                        ->maxLength(100),

                    TextInput::make('scopus_id')
                        ->label('Scopus Author ID')
                        ->placeholder('57190000000')
                        ->helperText('Masukkan Author ID Scopus; tautan ke scopus.com dibuat otomatis.')
                        ->maxLength(100),

                    TextInput::make('sinta_id')
                        ->label('SINTA ID')
                        ->placeholder('6794456')
                        ->helperText('Masukkan ID SINTA; tautan ke sinta.kemdiktisaintek.go.id dibuat otomatis.')
                        ->maxLength(100),

                    TextInput::make('google_scholar_url')
                        ->label('Google Scholar (ID atau URL)')
                        ->placeholder('0N4FFn0AAAAJ atau https://scholar.google.com/citations?user=...')
                        ->helperText('Bisa diisi ID Google Scholar saja atau URL profil lengkap; tautan dan ID cetak diproses otomatis.')
                        ->maxLength(255),
                ]),

            Section::make('Berkas Foto & CV')
                ->columns(2)
                ->schema([
                    FileUpload::make('photo_path')
                        ->label('Foto Profil Publik')
                        ->disk('public')
                        ->directory('profiles/photos')
                        ->image()
                        ->maxSize(2048),

                    FileUpload::make('public_cv_path')
                        ->label('CV PDF Publik (/cv)')
                        ->disk('public')
                        ->directory('profiles/cv-public')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(5120)
                        ->helperText('File ini dapat diunduh publik melalui endpoint /cv.'),

                    FileUpload::make('private_cv_path')
                        ->label('CV Lengkap Privat')
                        ->disk('local')
                        ->directory('private/profiles/cv')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(10240)
                        ->helperText('Disimpan di private storage. Tidak pernah diekspos melalui /cv.')
                        ->columnSpanFull(),
                ]),

            PublicationStatusSchema::formSection(),
        ], [
            'headline' => ['label' => 'Posisi / Ringkasan Peran'],
            'affiliation' => ['label' => 'Institusi / Afiliasi'],
            'faculty' => ['label' => 'Fakultas'],
            'department' => ['label' => 'Program Studi / Departemen'],
            'short_bio' => ['label' => 'Ringkasan Singkat', 'type' => 'textarea', 'rows' => 3],
            'biography' => ['label' => 'Biografi Lengkap', 'type' => 'rich_editor'],
            'office_location' => ['label' => 'Lokasi Kantor / Ruang Kerja'],
        ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('affiliation')
                    ->label('Afiliasi')
                    ->searchable()
                    ->toggleable(),

                IconColumn::make('is_primary')
                    ->label('Utama')
                    ->boolean(),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
                PublicationStatusSchema::publishedAtColumn(),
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
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}

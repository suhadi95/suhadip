<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Support\TranslatableFields;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $modelLabel = 'Pengaturan Situs';

    protected static ?string $pluralModelLabel = 'Pengaturan Situs';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Identitas & SEO Dasar Situs')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Situs')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('site_tagline')
                            ->label('Tagline / Deskripsi Singkat')
                            ->maxLength(255),

                        Textarea::make('meta_description')
                            ->label('Meta Description Default')
                            ->rows(3)
                            ->maxLength(500),

                        Textarea::make('footer_text')
                            ->label('Teks Ringkas Footer')
                            ->rows(2)
                            ->maxLength(500),

                        Toggle::make('robots_index_enabled')
                            ->label('Izinkan Indeks Mesin Pencari (robots.txt)')
                            ->default(true),
                    ]),

                Section::make('Pengaturan Tampilan Beranda & CV')
                    ->schema([
                        Toggle::make('show_home_statistics')
                            ->label('Tampilkan Statistik Aktivitas Akademik di Beranda')
                            ->default(true)
                            ->helperText('Menampilkan ringkasan angka aktivitas akademik faktual dari database pada halaman beranda.'),

                        Select::make('default_cv_mode')
                            ->label('Mode Default Halaman CV Online')
                            ->options([
                                'full' => 'CV Lengkap (Full CV)',
                                'brief' => 'CV Ringkas (Brief CV)',
                            ])
                            ->default('full')
                            ->required()
                            ->in(['full', 'brief'])
                            ->helperText('Mode awal saat halaman Curriculum Vitae dibuka tanpa parameter ?mode=.'),

                        Select::make('download_cv_mode')
                            ->label('Mode CV untuk Unduhan PDF (/cv)')
                            ->options([
                                'full' => 'CV Lengkap (Full CV)',
                                'brief' => 'CV Ringkas (Brief CV)',
                            ])
                            ->default('full')
                            ->required()
                            ->in(['full', 'brief'])
                            ->helperText('Menentukan isi CV yang dihasilkan ke file PDF saat Anda menekan tombol "Sinkronkan CV PDF".'),

                        Placeholder::make('generated_cv_status')
                            ->label('Status Sinkronisasi File CV PDF (/cv)')
                            ->content(function (?SiteSetting $record): string {
                                if (! $record || ! $record->generated_cv_updated_at) {
                                    return 'Belum pernah disinkronkan. Klik tombol "Sinkronkan CV PDF" di kanan atas untuk membuat file PDF.';
                                }

                                $modeLabel = $record->download_cv_mode === 'brief' ? 'CV Ringkas' : 'CV Lengkap';

                                return sprintf(
                                    'Terakhir disinkronkan: %s (%s)',
                                    $record->generated_cv_updated_at->translatedFormat('j M Y H:i'),
                                    $modeLabel
                                );
                            }),
                    ]),

                Section::make('Informasi Kontak Publik')
                    ->description('Hanya masukkan kontak profesional yang diizinkan tampil publik (tanpa alamat rumah atau nomor telepon pribadi).')
                    ->schema([
                        TextInput::make('public_contact_email')
                            ->label('Email Kontak Publik')
                            ->email()
                            ->maxLength(255),

                        Textarea::make('public_contact_note')
                            ->label('Catatan Halaman Kontak')
                            ->rows(3),
                    ]),
            ], [
                'site_name' => ['label' => 'Nama Situs'],
                'site_tagline' => ['label' => 'Tagline / Deskripsi Singkat'],
                'meta_description' => ['label' => 'Meta Description Default', 'type' => 'textarea', 'rows' => 3],
                'footer_text' => ['label' => 'Teks Ringkas Footer', 'type' => 'textarea', 'rows' => 2],
                'public_contact_note' => ['label' => 'Catatan Halaman Kontak', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')
                    ->label('Nama Situs'),

                TextColumn::make('public_contact_email')
                    ->label('Email Publik')
                    ->placeholder('Belum diisi'),

                IconColumn::make('robots_index_enabled')
                    ->label('Indeks SEO')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i'),

                TranslatableFields::tableColumn(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}

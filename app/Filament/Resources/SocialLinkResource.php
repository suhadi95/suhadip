<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Filament\Support\TranslatableFields;
use App\Models\SocialLink;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Tautan Akademik & Sosial';

    protected static ?string $modelLabel = 'Tautan Eksternal';

    protected static ?string $pluralModelLabel = 'Tautan Akademik & Sosial';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Tautan Profil Akademik & Kanal Profesional')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil (Opsional)')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('platform')
                            ->label('Platform')
                            ->options([
                                'orcid' => 'ORCID',
                                'google_scholar' => 'Google Scholar',
                                'scopus' => 'Scopus',
                                'sinta' => 'SINTA',
                                'linkedin' => 'LinkedIn',
                                'github' => 'GitHub',
                                'website' => 'Situs Pribadi / Lab',
                                'other' => 'Lainnya',
                            ])
                            ->required(),

                        TextInput::make('label')
                            ->label('Label Tampil')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('url')
                            ->label('URL Resmi')
                            ->url()
                            ->required()
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('is_verified')
                            ->label('Terverifikasi')
                            ->default(true),

                        Toggle::make('is_visible')
                            ->label('Tampilkan di Publik')
                            ->default(true),

                        Toggle::make('show_in_footer')
                            ->label('Tampilkan di Footer')
                            ->default(true),

                        Toggle::make('show_in_contact')
                            ->label('Tampilkan di Halaman Kontak')
                            ->default(true),
                    ]),
            ], [
                'label' => ['label' => 'Label Tampil'],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('platform')
                    ->label('Platform')
                    ->badge()
                    ->sortable(),

                TextColumn::make('label')
                    ->label('Label')
                    ->searchable(),

                IconColumn::make('is_verified')
                    ->label('Terverifikasi')
                    ->boolean(),

                IconColumn::make('is_visible')
                    ->label('Publik')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TranslatableFields::tableColumn(),
            ])
            ->filters([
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
            'index' => Pages\ListSocialLinks::route('/'),
            'create' => Pages\CreateSocialLink::route('/create'),
            'edit' => Pages\EditSocialLink::route('/{record}/edit'),
        ];
    }
}

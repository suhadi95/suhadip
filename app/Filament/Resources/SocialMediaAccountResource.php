<?php

namespace App\Filament\Resources;

use App\Enums\SocialMediaPlatform;
use App\Filament\Resources\SocialMediaAccountResource\Pages;
use App\Models\Profile;
use App\Models\SocialMediaAccount;
use App\Support\SafeUrl;
use BackedEnum;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class SocialMediaAccountResource extends Resource
{
    protected static ?string $model = SocialMediaAccount::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|UnitEnum|null $navigationGroup = 'Profil & Identitas';

    protected static ?string $navigationLabel = 'Media Sosial';

    protected static ?string $modelLabel = 'Akun Media Sosial';

    protected static ?string $pluralModelLabel = 'Media Sosial';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Akun Media Sosial')
                ->description('Kelola akun media sosial pribadi yang terpisah dari tautan platform akademik (Google Scholar, ORCID, SINTA, Scopus).')
                ->columns(2)
                ->schema([
                    Select::make('profile_id')
                        ->label('Profil (Opsional)')
                        ->relationship('profile', 'full_name')
                        ->default(fn () => Profile::query()->orderByDesc('is_primary')->value('id'))
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Pilih profil akademik terkait atau kosongkan jika berlaku umum.'),

                    Select::make('platform')
                        ->label('Platform')
                        ->options(SocialMediaPlatform::class)
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                            $platform = $state instanceof SocialMediaPlatform
                                ? $state
                                : SocialMediaPlatform::tryFrom((string) $state);

                            if (! $platform) {
                                return;
                            }

                            if ($platform === SocialMediaPlatform::Other) {
                                if (blank($get('icon'))) {
                                    $set('icon', 'globe');
                                }

                                return;
                            }

                            $set('icon', $platform->defaultIcon());

                            if (blank($get('label'))) {
                                $set('label', $platform->getLabel());
                            }
                        })
                        ->rules([
                            fn (Get $get, ?SocialMediaAccount $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($get, $record): void {
                                $platformValue = $value instanceof SocialMediaPlatform
                                    ? $value->value
                                    : (string) $value;

                                if ($platformValue === SocialMediaPlatform::Other->value) {
                                    return;
                                }

                                $profileId = $get('profile_id');

                                $exists = SocialMediaAccount::query()
                                    ->where('platform', $platformValue)
                                    ->when(
                                        filled($profileId),
                                        fn ($query) => $query->where('profile_id', $profileId),
                                        fn ($query) => $query->whereNull('profile_id'),
                                    )
                                    ->when($record, fn ($query) => $query->whereKeyNot($record->id))
                                    ->exists();

                                if ($exists) {
                                    $fail('Platform ini sudah terdaftar untuk profil yang dipilih.');
                                }
                            },
                        ]),

                    TextInput::make('label')
                        ->label('Nama Tampilan / Label')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Contoh: LinkedIn, @username, atau Website Pribadi')
                        ->helperText('Untuk platform Other, isi nama platform atau nama tampilan akun.'),

                    TextInput::make('url')
                        ->label('URL Akun')
                        ->url()
                        ->required()
                        ->maxLength(255)
                        ->placeholder('https://...')
                        ->unique(ignoreRecord: true)
                        ->rules([
                            fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                                if (SafeUrl::httpUrl((string) $value) === null) {
                                    $fail('URL wajib menggunakan protokol HTTP atau HTTPS yang valid.');
                                }
                            },
                        ]),

                    Select::make('icon')
                        ->label('Ikon')
                        ->options(SocialMediaPlatform::otherIconOptions())
                        ->default('globe')
                        ->visible(function (Get $get): bool {
                            $platform = $get('platform') instanceof SocialMediaPlatform
                                ? $get('platform')
                                : SocialMediaPlatform::tryFrom((string) $get('platform'));

                            return $platform === SocialMediaPlatform::Other;
                        })
                        ->dehydrateStateUsing(function ($state, Get $get): ?string {
                            $platform = $get('platform') instanceof SocialMediaPlatform
                                ? $get('platform')
                                : SocialMediaPlatform::tryFrom((string) $get('platform'));

                            if ($platform === SocialMediaPlatform::Other) {
                                return filled($state) ? (string) $state : 'globe';
                            }

                            return $platform?->defaultIcon();
                        }),

                    TextInput::make('sort_order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->minValue(0),

                    Toggle::make('is_active')
                        ->label('Aktif di Publik')
                        ->default(true)
                        ->helperText('Hanya akun aktif yang ditampilkan pada halaman Profil dan Footer.'),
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
                    ->label('Nama Tampilan')
                    ->searchable(),

                TextColumn::make('url')
                    ->label('URL')
                    ->limit(45)
                    ->searchable(),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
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
            'index' => Pages\ListSocialMediaAccounts::route('/'),
            'create' => Pages\CreateSocialMediaAccount::route('/create'),
            'edit' => Pages\EditSocialMediaAccount::route('/{record}/edit'),
        ];
    }
}

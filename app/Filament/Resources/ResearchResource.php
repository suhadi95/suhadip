<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResearchResource\Pages;
use App\Filament\Resources\ResearchResource\RelationManagers\MembersRelationManager;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Research;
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

class ResearchResource extends Resource
{
    protected static ?string $model = Research::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static string|UnitEnum|null $navigationGroup = 'Tridarma';

    protected static ?string $navigationLabel = 'Penelitian';

    protected static ?string $modelLabel = 'Penelitian';

    protected static ?string $pluralModelLabel = 'Penelitian';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Informasi Penelitian')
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
                            ->label('Judul Penelitian')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?Research $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('research_type')
                            ->label('Jenis Penelitian')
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

                        TextInput::make('funding_source')
                            ->label('Sumber Dana Publik (Opsional)')
                            ->maxLength(255),

                        TextInput::make('partner')
                            ->label('Mitra Publik (Opsional)')
                            ->maxLength(255),

                        TextInput::make('public_url')
                            ->label('Tautan Publik (Opsional)')
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Section::make('Ringkasan & Luaran')
                    ->schema([
                        Textarea::make('summary')
                            ->label('Ringkasan')
                            ->rows(3),

                        RichEditor::make('description')
                            ->label('Uraian Penelitian'),

                        Textarea::make('outputs')
                            ->label('Luaran Penelitian')
                            ->rows(3),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Judul Penelitian'],
                'research_type' => ['label' => 'Jenis Penelitian'],
                'scheme' => ['label' => 'Skema'],
                'role' => ['label' => 'Peran'],
                'funding_source' => ['label' => 'Sumber Dana Publik'],
                'partner' => ['label' => 'Mitra Publik'],
                'summary' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
                'description' => ['label' => 'Uraian Penelitian', 'type' => 'rich_editor'],
                'outputs' => ['label' => 'Luaran Penelitian', 'type' => 'textarea', 'rows' => 3],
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

                TextColumn::make('role')
                    ->label('Peran')
                    ->sortable(),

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
            'index' => Pages\ListResearches::route('/'),
            'create' => Pages\CreateResearch::route('/create'),
            'edit' => Pages\EditResearch::route('/{record}/edit'),
        ];
    }
}

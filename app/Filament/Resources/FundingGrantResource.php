<?php

namespace App\Filament\Resources;

use App\Enums\GrantStatus;
use App\Enums\GrantType;
use App\Filament\Resources\FundingGrantResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\FundingGrant;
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
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class FundingGrantResource extends Resource
{
    protected static ?string $model = FundingGrant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Tridarma';

    protected static ?string $navigationLabel = 'Hibah & Pendanaan';

    protected static ?string $modelLabel = 'Hibah & Pendanaan';

    protected static ?string $pluralModelLabel = 'Hibah & Pendanaan';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Informasi Hibah & Pendanaan')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('grant_type')
                            ->label('Jenis Hibah')
                            ->options(GrantType::class)
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Hibah / Proposal')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set, ?FundingGrant $record) => $record === null ? $set('slug', Str::slug((string) $state)) : null)
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->columnSpanFull(),

                        TextInput::make('funding_agency')
                            ->label('Pemberi Dana / Lembaga')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('scheme')
                            ->label('Skema Hibah')
                            ->maxLength(255),

                        TextInput::make('award_year')
                            ->label('Tahun Pendanaan / Pengajuan')
                            ->numeric()
                            ->minValue(1950)
                            ->maxValue((int) now()->year + 5),

                        TextInput::make('role')
                            ->label('Peran')
                            ->default('Ketua')
                            ->required()
                            ->maxLength(100),

                        Select::make('research_id')
                            ->label('Terkait Penelitian (Opsional)')
                            ->relationship('research', 'title')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('community_service_id')
                            ->label('Terkait Pengabdian (Opsional)')
                            ->relationship('communityService', 'title')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Section::make('Status Proposal vs Pendanaan Diberikan')
                    ->description('Bedakan dengan tegas antara pengajuan proposal dan hibah yang telah didanai.')
                    ->columns(2)
                    ->schema([
                        Select::make('grant_status')
                            ->label('Status Hibah')
                            ->options(GrantStatus::class)
                            ->default(GrantStatus::ProposalSubmitted)
                            ->required(),

                        DatePicker::make('proposal_submitted_at')
                            ->label('Tanggal Pengajuan Proposal')
                            ->native(false),

                        DatePicker::make('awarded_at')
                            ->label('Tanggal Penetapan Pendanaan')
                            ->native(false)
                            ->helperText('Diisi hanya jika hibah telah ditetapkan/didanai.'),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai Pelaksanaan')
                            ->native(false),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai Pelaksanaan')
                            ->native(false)
                            ->afterOrEqual('start_date'),

                        Textarea::make('outputs')
                            ->label('Luaran Hibah (Publik)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Nominal & Dokumen Kontrak Privat')
                    ->description('Nominal dan kontrak tidak dipublikasikan secara default.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('currency')
                            ->label('Mata Uang')
                            ->default('IDR')
                            ->maxLength(10)
                            ->required(),

                        TextInput::make('amount')
                            ->label('Nominal Dana (Opsional)')
                            ->numeric()
                            ->minValue(0),

                        Toggle::make('show_amount_publicly')
                            ->label('Tampilkan Nominal ke Publik')
                            ->default(false)
                            ->helperText('Nonaktif secara default demi privasi kontrak.')
                            ->columnSpanFull(),

                        TextInput::make('private_contract_number')
                            ->label('Nomor Kontrak (Privat)')
                            ->maxLength(255),

                        FileUpload::make('private_contract_path')
                            ->label('Berkas Kontrak / SK Hibah (Privat PDF)')
                            ->disk('local')
                            ->directory('private/grants/contracts')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->helperText('Disimpan di private storage. Tidak pernah diekspos ke publik.'),
                    ]),

                FeaturedSchema::formSection(withHome: true, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'title' => ['label' => 'Judul Hibah / Proposal'],
                'funding_agency' => ['label' => 'Pemberi Dana / Lembaga'],
                'scheme' => ['label' => 'Skema Hibah'],
                'role' => ['label' => 'Peran'],
                'outputs' => ['label' => 'Luaran Hibah (Publik)', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('award_year', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(55)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('grant_type')
                    ->label('Jenis')
                    ->badge(),

                TextColumn::make('funding_agency')
                    ->label('Pemberi Dana')
                    ->searchable(),

                TextColumn::make('grant_status')
                    ->label('Status Hibah')
                    ->badge()
                    ->sortable(),

                TextColumn::make('award_year')
                    ->label('Tahun')
                    ->sortable(),

                IconColumn::make('show_amount_publicly')
                    ->label('Dana Publik')
                    ->boolean(),

                ...FeaturedSchema::columns(withHome: true, withBriefCv: true),

                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('grant_type')
                    ->label('Jenis Hibah')
                    ->options(GrantType::class),
                SelectFilter::make('grant_status')
                    ->label('Status Hibah')
                    ->options(GrantStatus::class),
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
            'index' => Pages\ListFundingGrants::route('/'),
            'create' => Pages\CreateFundingGrant::route('/create'),
            'edit' => Pages\EditFundingGrant::route('/{record}/edit'),
        ];
    }
}

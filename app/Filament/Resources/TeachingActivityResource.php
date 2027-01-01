<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeachingActivityResource\Pages;
use App\Filament\Support\FeaturedSchema;
use App\Filament\Support\PublicationStatusSchema;
use App\Filament\Support\TranslatableFields;
use App\Models\Course;
use App\Models\TeachingActivity;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TeachingActivityResource extends Resource
{
    protected static ?string $model = TeachingActivity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Tridarma';

    protected static ?string $navigationLabel = 'Aktivitas Pengajaran';

    protected static ?string $modelLabel = 'Aktivitas Pengajaran';

    protected static ?string $pluralModelLabel = 'Aktivitas Pengajaran';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TranslatableFields::wrapInLanguageTabs([
                Section::make('Detail Pengajaran')
                    ->columns(2)
                    ->schema([
                        Select::make('profile_id')
                            ->label('Profil')
                            ->relationship('profile', 'full_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('course_id')
                            ->label('Mata Kuliah Terdaftar (Opsional)')
                            ->relationship('course', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->live()
                            ->afterStateUpdated(function (?int $state, Get $get, Set $set): void {
                                if ($state && blank($get('course_title'))) {
                                    $course = Course::find($state);
                                    if ($course) {
                                        $set('course_title', $course->name);
                                    }
                                }
                            }),

                        TextInput::make('course_title')
                            ->label('Nama Mata Kuliah yang Diampu')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('academic_year')
                            ->label('Tahun Akademik')
                            ->placeholder('Mis. 2025/2026')
                            ->required()
                            ->maxLength(20),

                        Select::make('semester')
                            ->label('Semester')
                            ->options([
                                'ganjil' => 'Ganjil',
                                'genap' => 'Genap',
                                'pendek' => 'Semester Pendek',
                                'lainnya' => 'Lainnya',
                            ])
                            ->default('ganjil')
                            ->required(),

                        TextInput::make('role')
                            ->label('Peran Pengajaran')
                            ->default('Pengampu')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('program_study')
                            ->label('Program Studi')
                            ->maxLength(255),

                        TextInput::make('institution')
                            ->label('Institusi')
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                FeaturedSchema::formSection(withHome: false, withBriefCv: true),
                PublicationStatusSchema::formSection(),
            ], [
                'course_title' => ['label' => 'Nama Mata Kuliah yang Diampu'],
                'role' => ['label' => 'Peran Pengajaran'],
                'program_study' => ['label' => 'Program Studi'],
                'institution' => ['label' => 'Institusi'],
                'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'rows' => 3],
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('academic_year', 'desc')
            ->columns([
                TextColumn::make('course_title')
                    ->label('Mata Kuliah')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('academic_year')
                    ->label('Tahun Akademik')
                    ->sortable(),

                TextColumn::make('semester')
                    ->label('Semester')
                    ->badge(),

                TextColumn::make('role')
                    ->label('Peran'),

                ...FeaturedSchema::columns(withHome: false, withBriefCv: true),
                PublicationStatusSchema::statusColumn(),
                TranslatableFields::tableColumn(),
            ])
            ->filters([
                SelectFilter::make('semester')
                    ->label('Semester')
                    ->options([
                        'ganjil' => 'Ganjil',
                        'genap' => 'Genap',
                        'pendek' => 'Semester Pendek',
                        'lainnya' => 'Lainnya',
                    ]),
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
            'index' => Pages\ListTeachingActivities::route('/'),
            'create' => Pages\CreateTeachingActivity::route('/create'),
            'edit' => Pages\EditTeachingActivity::route('/{record}/edit'),
        ];
    }
}

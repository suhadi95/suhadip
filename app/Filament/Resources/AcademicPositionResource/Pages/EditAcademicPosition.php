<?php

namespace App\Filament\Resources\AcademicPositionResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\AcademicPositionResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditAcademicPosition extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = AcademicPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_decree')
                ->label('Unduh SK Privat')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.position-decree', ['academicPosition' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_decree_path)),
            DeleteAction::make(),
        ];
    }
}

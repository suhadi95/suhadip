<?php

namespace App\Filament\Resources\EditorialExperienceResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\EditorialExperienceResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditEditorialExperience extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = EditorialExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_evidence')
                ->label('Unduh Bukti Privat')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.editorial-evidence', ['editorialExperience' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_evidence_path)),
            DeleteAction::make(),
        ];
    }
}

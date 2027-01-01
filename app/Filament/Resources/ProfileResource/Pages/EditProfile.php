<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ProfileResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProfile extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_cv')
                ->label('Unduh CV Privat')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.profile-cv', ['profile' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_cv_path)),
            DeleteAction::make(),
        ];
    }
}

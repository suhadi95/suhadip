<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\SiteSettingResource;
use App\Services\CvPdfGeneratorService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditSiteSetting extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync_cv_pdf')
                ->label('Sinkronkan CV PDF')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('primary')
                ->action(function (CvPdfGeneratorService $generator): void {
                    $mode = $this->data['download_cv_mode'] ?? $this->getRecord()->download_cv_mode ?? 'full';
                    $generator->sync(is_string($mode) ? $mode : null);
                    $this->getRecord()->refresh();

                    Notification::make()
                        ->title('CV PDF berhasil disinkronkan')
                        ->body('File PDF CV bahasa Indonesia dan Inggris telah diperbarui untuk endpoint /cv.')
                        ->success()
                        ->send();
                }),
        ];
    }
}

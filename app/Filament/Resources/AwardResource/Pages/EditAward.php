<?php

namespace App\Filament\Resources\AwardResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\AwardResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditAward extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = AwardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_evidence')
                ->label('Unduh Bukti Penghargaan')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.award-evidence', ['award' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_evidence_path)),
            DeleteAction::make(),
        ];
    }
}

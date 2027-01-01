<?php

namespace App\Filament\Resources\FundingGrantResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\FundingGrantResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditFundingGrant extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = FundingGrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_contract')
                ->label('Unduh Kontrak Privat')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.grant-contract', ['fundingGrant' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_contract_path)),
            DeleteAction::make(),
        ];
    }
}

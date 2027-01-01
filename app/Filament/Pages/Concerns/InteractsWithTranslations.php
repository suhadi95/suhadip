<?php

namespace App\Filament\Pages\Concerns;

use App\Filament\Support\TranslatableFields;

trait InteractsWithTranslations
{
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data = parent::mutateFormDataBeforeFill($data);

        if ($this->record !== null) {
            $data = array_merge($data, TranslatableFields::loadEnglishFormState($this->record));
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        if (method_exists(get_parent_class($this), 'afterCreate')) {
            parent::afterCreate();
        }

        $this->persistTranslationsFromForm();
    }

    protected function afterSave(): void
    {
        if (method_exists(get_parent_class($this), 'afterSave')) {
            parent::afterSave();
        }

        $this->persistTranslationsFromForm();
    }

    private function persistTranslationsFromForm(): void
    {
        if ($this->record === null) {
            return;
        }

        $rawState = $this->form->getRawState();
        if (is_array($rawState)) {
            TranslatableFields::persistEnglishTranslations($this->record, $rawState);
        }
    }
}

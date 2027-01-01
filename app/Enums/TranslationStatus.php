<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TranslationStatus: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;
    use HasLocalizedLabel;

    case ManuallyTranslated = 'manually_translated';
    case Reviewed = 'reviewed';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::ManuallyTranslated => 'Diterjemahkan Manual',
            self::Reviewed => 'Reviewed',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ManuallyTranslated => 'warning',
            self::Reviewed => 'success',
        };
    }
}

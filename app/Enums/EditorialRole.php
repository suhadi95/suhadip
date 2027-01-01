<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EditorialRole: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case ChiefEditor = 'chief_editor';
    case SectionEditor = 'section_editor';
    case Editor = 'editor';
    case EditorialBoard = 'editorial_board';
    case Reviewer = 'reviewer';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::ChiefEditor => 'Editor in Chief',
            self::SectionEditor => 'Section Editor',
            self::Editor => 'Editor',
            self::EditorialBoard => 'Editorial Board',
            self::Reviewer => 'Reviewer / Mitra Bestari',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ChiefEditor => 'primary',
            self::SectionEditor => 'info',
            self::Editor => 'info',
            self::EditorialBoard => 'success',
            self::Reviewer => 'gray',
        };
    }
}

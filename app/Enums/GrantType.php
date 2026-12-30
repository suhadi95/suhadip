<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum GrantType: string implements HasColor, HasLabel
{
    case Research = 'research';
    case CommunityService = 'community_service';

    public function getLabel(): string
    {
        return match ($this) {
            self::Research => 'Hibah Penelitian',
            self::CommunityService => 'Hibah Pengabdian',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Research => 'info',
            self::CommunityService => 'success',
        };
    }
}

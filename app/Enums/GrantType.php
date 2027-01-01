<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum GrantType: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Research = 'research';
    case CommunityService = 'community_service';

    public function fallbackLabel(): string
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

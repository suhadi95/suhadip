<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DeploymentEnvironment: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case ProductionOnline = 'production_online';
    case StagingOnline = 'staging_online';
    case LocalOnly = 'local_only';
    case NotDeployed = 'not_deployed';
    case Offline = 'offline';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::ProductionOnline => 'Online Production',
            self::StagingOnline => 'Staging Online',
            self::LocalOnly => 'Local Only',
            self::NotDeployed => 'Belum Deploy',
            self::Offline => 'Offline',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::ProductionOnline => 'success',
            self::StagingOnline => 'info',
            self::LocalOnly => 'gray',
            self::NotDeployed => 'warning',
            self::Offline => 'danger',
        };
    }

    public function isOnline(): bool
    {
        return in_array($this, [self::ProductionOnline, self::StagingOnline], true);
    }
}

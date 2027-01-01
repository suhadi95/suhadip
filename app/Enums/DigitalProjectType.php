<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DigitalProjectType: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case WebApp = 'web_app';
    case MobileApp = 'mobile_app';
    case DesktopApp = 'desktop_app';
    case CliTool = 'cli_tool';
    case ApiService = 'api_service';
    case Library = 'library';
    case Prototype = 'prototype';
    case Other = 'other';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::WebApp => 'Aplikasi Web',
            self::MobileApp => 'Aplikasi Mobile',
            self::DesktopApp => 'Aplikasi Desktop',
            self::CliTool => 'CLI / Utility Tool',
            self::ApiService => 'Layanan API',
            self::Library => 'Pustaka / Package',
            self::Prototype => 'Prototipe',
            self::Other => 'Lainnya',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::WebApp => 'primary',
            self::MobileApp => 'info',
            self::DesktopApp => 'success',
            self::CliTool => 'gray',
            self::ApiService => 'info',
            self::Library => 'warning',
            self::Prototype => 'warning',
            self::Other => 'gray',
        };
    }
}

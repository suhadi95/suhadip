<?php

namespace App\Filament\Resources\SocialLinkResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\SocialLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSocialLink extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = SocialLinkResource::class;
}

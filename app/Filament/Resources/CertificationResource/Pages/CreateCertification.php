<?php

namespace App\Filament\Resources\CertificationResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CertificationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCertification extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CertificationResource::class;
}

<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CourseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCourse extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CourseResource::class;
}

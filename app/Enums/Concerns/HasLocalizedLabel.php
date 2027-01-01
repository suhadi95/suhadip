<?php

namespace App\Enums\Concerns;

use Illuminate\Support\Str;

trait HasLocalizedLabel
{
    public function getLabel(): string
    {
        $group = Str::snake(class_basename(static::class));
        $key = "enums.{$group}.{$this->value}";
        $translated = __($key);

        if ($translated !== $key) {
            return $translated;
        }

        return method_exists($this, 'fallbackLabel')
            ? $this->fallbackLabel()
            : Str::headline($this->value);
    }
}

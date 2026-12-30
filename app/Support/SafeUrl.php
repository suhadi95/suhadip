<?php

namespace App\Support;

class SafeUrl
{
    public static function httpUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $trimmed = trim($url);
        $scheme = parse_url($trimmed, PHP_URL_SCHEME);

        if (! is_string($scheme) || ! in_array(strtolower($scheme), ['http', 'https'], true)) {
            return null;
        }

        return filter_var($trimmed, FILTER_VALIDATE_URL) !== false ? $trimmed : null;
    }
}

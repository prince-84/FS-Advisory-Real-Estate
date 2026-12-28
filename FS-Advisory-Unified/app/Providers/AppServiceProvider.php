<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Derive a clean, human-readable alt attribute from an image path or URL.
     */
    public static function imgAlt(?string $src, string $fallback = 'FS Real Estate Advisory'): string
    {
        $raw = trim((string) $src);
        if ($raw === '') {
            return $fallback;
        }

        $parsed = parse_url($raw);
        if (!empty($parsed['query']) && str_contains($raw, 'ui-avatars.com')) {
            parse_str($parsed['query'], $q);
            if (!empty($q['name'])) {
                return trim((string) $q['name']);
            }
        }

        $path = $parsed['path'] ?? $raw;
        $base = pathinfo(urldecode($path), PATHINFO_FILENAME);
        $base = preg_replace('/^\d{8,}_(?:\d+_)?/', '', $base);
        $clean = trim(preg_replace('/[-_]+/', ' ', $base));

        return $clean !== '' ? $clean : $fallback;
    }
}

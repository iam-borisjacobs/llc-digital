<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class Branding
{
    /**
     * Get the full brand name.
     */
    public static function name(): string
    {
        return self::getSetting('brand_name', 'Digital Ascension Group');
    }

    /**
     * Get the brand abbreviation.
     */
    public static function abbr(): string
    {
        return self::getSetting('brand_abbr', 'DAG');
    }

    /**
     * Get the primary logo (icon or main logo).
     */
    public static function logo(): string
    {
        $path = self::getSetting('logo_icon');
        return $path ? asset('uploads/' . $path) : asset('images/logo-icon.png');
    }

    /**
     * Get the favicon.
     */
    public static function favicon(): string
    {
        $path = self::getSetting('favicon');
        return $path ? asset('uploads/' . $path) : asset('images/logo-icon.png');
    }

    /**
     * Get the onboarding payment fee.
     */
    public static function onboardingFee(): int
    {
        return (int) self::getSetting('onboarding_fee', 2200);
    }

    /**
     * Retrieve a setting securely.
     */
    private static function getSetting(string $key, $default = null)
    {
        // We use an in-memory static cache to prevent reading the file multiple times per request
        static $settings = null;

        if ($settings === null) {
            try {
                $settings = json_decode(Storage::get('settings.json') ?? '{}', true);
            } catch (\Exception $e) {
                $settings = [];
            }
        }

        return $settings[$key] ?? $default;
    }
}

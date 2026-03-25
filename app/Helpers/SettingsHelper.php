<?php

namespace App\Helpers;

use App\Models\SiteSetting;

class SettingsHelper
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return SiteSetting::get($key, $default);
    }

    public static function siteName(): string
    {
        return static::get('site_name', 'IGP Metales');
    }

    public static function logo(): ?string
    {
        return static::get('logo');
    }

    public static function favicon(): ?string
    {
        return static::get('favicon');
    }

    public static function phone(): string
    {
        return static::get('phone', '+595 21 728 9000');
    }

    public static function whatsapp(): string
    {
        return static::get('whatsapp', '+595 981 000 111');
    }

    public static function email(): string
    {
        return static::get('email', 'info@igp.com.py');
    }

    public static function address(): string
    {
        return static::get('address', 'Ruta PY09 Km 35, Villa Hayes, Paraguay');
    }

    public static function schedule(): string
    {
        return static::get('schedule', 'Lunes a Viernes 08:00 - 18:00 | Sábados 08:00 - 12:00');
    }

    public static function social(string $network): ?string
    {
        return static::get("social_{$network}");
    }

    public static function analytics(): ?string
    {
        return static::get('google_analytics_id');
    }

    public static function metaPixel(): ?string
    {
        return static::get('meta_pixel_id');
    }

    public static function hcaptchaSiteKey(): ?string
    {
        return static::get('hcaptcha_site_key');
    }

    public static function hcaptchaSecretKey(): ?string
    {
        return static::get('hcaptcha_secret_key');
    }

    public static function contactEmail(): string
    {
        return static::get('contact_email', 'info@igp.com.py');
    }
}

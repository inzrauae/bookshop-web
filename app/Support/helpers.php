<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::val($key, $default);
    }
}

if (! function_exists('lkr')) {
    function lkr(int|float|string|null $amount): string
    {
        return 'LKR ' . number_format((float) $amount, 0, '.', ',');
    }
}

if (! function_exists('whatsapp_link')) {
    function whatsapp_link(?string $text = null): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp'));

        return 'https://wa.me/' . $number . ($text ? '?text=' . rawurlencode($text) : '');
    }
}

if (! function_exists('tel_link')) {
    function tel_link(?string $number = null): string
    {
        return 'tel:' . preg_replace('/[^\d+]/', '', (string) ($number ?? setting('phone')));
    }
}

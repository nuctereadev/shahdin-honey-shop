<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('en_num')) {
    function en_num(int|string|null $number): string
    {
        return strtr((string) $number, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}

if (! function_exists('fa_num')) {
    function fa_num(int|string|null $number): string
    {
        return strtr((string) $number, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }
}

if (! function_exists('toman')) {
    function toman(int|string|null $amount): string
    {
        return str_replace(',', '٬', fa_num(number_format((int) $amount)));
    }
}

if (! function_exists('fa_rating')) {
    function fa_rating(float|string|null $rating): string
    {
        return str_replace('.', '٫', fa_num(number_format((float) $rating, 1)));
    }
}

if (! function_exists('nav_url')) {
    /**
     * Resolve a stored menu link: "/#about" stays an anchor on the home page.
     */
    function nav_url(?string $link): string
    {
        $link = trim((string) $link);

        if ($link === '' || $link === '/') {
            return route('home');
        }

        if (str_starts_with($link, '/#')) {
            $hash = '#'.substr($link, 2);

            return request()->routeIs('home') ? $hash : route('home').$hash;
        }

        if (str_starts_with($link, '#')) {
            return request()->routeIs('home') ? $link : route('home').$link;
        }

        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            return $link;
        }

        return url($link);
    }
}

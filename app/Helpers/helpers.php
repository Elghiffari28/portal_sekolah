<?php

use App\Models\Page;
use App\Models\Setting;

if (!function_exists('setting')) {
    function setting(string $key, $default = null): mixed
    {
        static $cache = [];
        if (!isset($cache[$key])) {
            $cache[$key] = Setting::get($key, $default);
        }
        return $cache[$key];
    }
}

if (!function_exists('page_exists')) {
    function page_exists($slug)
    {
        return Page::where('slug', $slug)
            ->where('is_active', true)
            ->exists();
    }
}

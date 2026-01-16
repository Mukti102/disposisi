<?php

use App\Models\Setting;

function setActive($route)
{
    return request()->routeIs($route) ? 'active' : '';
}

if (!function_exists('setting')) {

    function setting($key, $default = null)
    {
        $item = Setting::where('key', $key)->first();

        return $item ? $item->value : $default;
    }
}
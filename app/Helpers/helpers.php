<?php

if (!function_exists('custom_asset')) {
    function custom_asset($path, $secure = null): string
    {
        $prefix = config('app.env', env('APP_ENV', ''));

        $path = ltrim($path, '/');

        if ($prefix == 'production') {
            $path = 'public/' . $path;
        }

        return app('url')->asset($path, $secure);
    }
}

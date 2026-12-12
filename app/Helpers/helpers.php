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

if (!function_exists('format_price')) {
    function format_price($inrAmount): string
    {
        $inr = (float) $inrAmount;
        $currency = session('geo.currency', 'INR');

        if ($currency === 'USD') {
            $rate = app(\App\Services\GeoLocationService::class)->getInrToUsdRate();
            $usd = max(1, round($inr * $rate, 2));
            return '$' . number_format($usd, 2);
        }

        return '₹' . number_format($inr, 0);
    }
}

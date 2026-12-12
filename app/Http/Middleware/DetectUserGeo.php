<?php

namespace App\Http\Middleware;

use App\Services\GeoLocationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectUserGeo
{
    public function __construct(private GeoLocationService $geo)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $override = $request->query('country');

        if ($override) {
            $request->session()->put('geo', $this->geo->detect($ip, $override));
            $request->session()->put('geo_ip', $ip);
        } elseif (!$request->session()->has('geo') || $request->session()->get('geo_ip') !== $ip) {
            $request->session()->put('geo', $this->geo->detect($ip));
            $request->session()->put('geo_ip', $ip);
        }

        return $next($request);
    }
}

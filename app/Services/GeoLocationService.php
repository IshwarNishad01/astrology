<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoLocationService
{
    public function detect(?string $ip, ?string $overrideCode = null): array
    {
        if ($overrideCode) {
            return $this->presetByCode(strtoupper(trim($overrideCode)));
        }

        if (!$ip || in_array($ip, ['127.0.0.1', '::1'], true)) {
            return $this->defaultIndia();
        }

        return Cache::remember("geo_ip_{$ip}", 86400, function () use ($ip) {
            $data = $this->fetchIpWhoIs($ip) ?? $this->fetchIpApiCo($ip);
            return $data ?? $this->defaultIndia();
        });
    }

    private function fetchIpWhoIs(string $ip): ?array
    {
        try {
            $res = Http::timeout(3)->get("https://ipwho.is/{$ip}");
            if (!$res->ok()) {
                return null;
            }
            $json = $res->json();
            if (empty($json['success']) || empty($json['country_code'])) {
                return null;
            }
            $code = strtoupper($json['country_code']);
            $dial = $json['calling_code'] ?? '91';

            return [
                'country' => $json['country'] ?? 'India',
                'country_code' => $code,
                'calling_code' => str_starts_with((string) $dial, '+') ? $dial : '+' . $dial,
                'timezone' => $json['timezone']['id'] ?? 'Asia/Kolkata',
                'currency' => $code === 'IN' ? 'INR' : 'USD',
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fetchIpApiCo(string $ip): ?array
    {
        try {
            $res = Http::timeout(3)->get("https://ipapi.co/{$ip}/json/");
            if (!$res->ok()) {
                return null;
            }
            $json = $res->json();
            if (empty($json['country_code'])) {
                return null;
            }
            $code = strtoupper($json['country_code']);
            $dial = $json['country_calling_code'] ?? '+91';

            return [
                'country' => $json['country_name'] ?? 'India',
                'country_code' => $code,
                'calling_code' => str_starts_with((string) $dial, '+') ? $dial : '+' . $dial,
                'timezone' => $json['timezone'] ?? 'Asia/Kolkata',
                'currency' => $code === 'IN' ? 'INR' : 'USD',
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function presetByCode(string $code): array
    {
        return match ($code) {
            'US' => ['country' => 'United States', 'country_code' => 'US', 'calling_code' => '+1', 'timezone' => 'America/New_York', 'currency' => 'USD'],
            'GB', 'UK' => ['country' => 'United Kingdom', 'country_code' => 'GB', 'calling_code' => '+44', 'timezone' => 'Europe/London', 'currency' => 'USD'],
            'AE' => ['country' => 'United Arab Emirates', 'country_code' => 'AE', 'calling_code' => '+971', 'timezone' => 'Asia/Dubai', 'currency' => 'USD'],
            'AU' => ['country' => 'Australia', 'country_code' => 'AU', 'calling_code' => '+61', 'timezone' => 'Australia/Sydney', 'currency' => 'USD'],
            default => $this->defaultIndia(),
        };
    }

    private function defaultIndia(): array
    {
        return [
            'country' => 'India',
            'country_code' => 'IN',
            'calling_code' => '+91',
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
        ];
    }

    public function getInrToUsdRate(): float
    {
        return (float) Cache::remember('fx_rate_inr_usd', 86400, function () {
            try {
                $res = Http::timeout(3)->get('https://open.er-api.com/v6/latest/INR');
                if ($res->ok()) {
                    $rate = data_get($res->json(), 'rates.USD');
                    if (is_numeric($rate) && (float) $rate > 0) {
                        return (float) $rate;
                    }
                }
            } catch (\Throwable $e) {
            }

            return 0.012;
        });
    }
}

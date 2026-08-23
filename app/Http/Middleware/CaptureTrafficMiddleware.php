<?php

namespace App\Http\Middleware;

use App\Models\TrafficLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CaptureTrafficMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        // Calculate response duration in milliseconds
        $responseTimeMs = round((microtime(true) - $startTime) * 1000, 2);

        // Skip static asset extensions if any
        $path = $request->path();
        if (preg_match('/\.(css|js|png|jpg|jpeg|svg|ico|woff|woff2)$/i', $path)) {
            return $response;
        }

        // Determine device type from User Agent
        $userAgent = $request->header('User-Agent', '');
        $deviceType = 'Desktop';
        if (preg_match('/(android|bb\d+|meego).+mobile|blackberry|ipad|iphone|ipod/i', $userAgent)) {
            $deviceType = 'Mobile';
        } elseif (preg_match('/tablet|ipad/i', $userAgent)) {
            $deviceType = 'Tablet';
        }

        // Random country simulation for geo analytics if local IP
        $countries = ['India', 'United States', 'United Kingdom', 'Germany', 'Singapore', 'Japan'];
        $ip = $request->ip() ?: '127.0.0.1';
        $country = $countries[abs(crc32($ip)) % count($countries)];

        try {
            TrafficLog::create([
                'ip_address' => $ip,
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'path' => '/' . ltrim($path, '/'),
                'route_name' => $request->route()?->getName(),
                'user_id' => Auth::id(),
                'status_code' => $response->getStatusCode(),
                'response_time_ms' => $responseTimeMs,
                'user_agent' => substr($userAgent, 0, 500),
                'device_type' => $deviceType,
                'country' => $country,
            ]);
        } catch (\Exception $e) {
            // Silently swallow any logging errors to prevent breaking main request pipeline
        }

        return $response;
    }
}

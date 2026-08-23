<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionTimeout
{
    /**
     * Handle an incoming request and enforce 24-hour automatic logout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = session('last_activity_timestamp');
            $currentTime = time();
            $maxLifetime = 24 * 3600; // 24 Hours in seconds (86,400 seconds)

            if ($lastActivity && ($currentTime - $lastActivity) > $maxLifetime) {
                $user = Auth::user();
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                \App\Services\AuditLogService::log(
                    'SESSION_EXPIRED_24H',
                    'Authentication',
                    "User {$user->name} ({$user->email}) automatically logged out after 24-hour session expiration."
                );

                return redirect()->route('login')->with('error', 'Your session expired after 24 hours. Please log in again.');
            }

            session(['last_activity_timestamp' => $currentTime]);
        }

        return $next($request);
    }
}

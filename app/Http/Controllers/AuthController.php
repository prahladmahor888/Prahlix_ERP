<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $throttleKey = \Illuminate\Support\Str::lower($request->input('email')) . '|' . $request->ip();

        // 5 Failed attempts per minute limit
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);

            AuditLogService::log(
                'LOGIN_THROTTLED',
                'Authentication',
                "Login attempts throttled for email: {$request->email} from IP: {$request->ip()}"
            );

            return back()->withErrors([
                'email' => "Too many failed login attempts. Account temporarily locked for security. Please try again in {$seconds} seconds."
            ])->withInput($request->only('email'));
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);

            $request->session()->regenerate();
            $user = Auth::user();
            $userRole = $user->roles->first()?->slug ?? 'developer';
            session(['active_role' => $userRole, 'last_activity_timestamp' => time()]);

            AuditLogService::log(
                'USER_LOGIN',
                'Authentication',
                "User {$user->name} ({$user->email}) logged in successfully as role {$userRole}."
            );

            return redirect()->intended(route('dashboard'));
        }

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 60);

        AuditLogService::log(
            'LOGIN_FAILED',
            'Authentication',
            "Failed login attempt for email: {$request->email} from IP: {$request->ip()}"
        );

        return back()->withErrors(['email' => 'Invalid email or password entered. Please try again.'])->withInput($request->only('email'));
    }

    public function loginAs(Request $request, User $user)
    {
        Auth::login($user);
        $request->session()->regenerate();
        $roleSlug = $user->roles->first()?->slug ?? 'developer';
        session(['active_role' => $roleSlug]);

        AuditLogService::log(
            'IDENTITY_SWITCH',
            'Authentication',
            "Identity switched to {$user->name} ({$roleSlug})."
        );

        return redirect()->route('dashboard')->with('success', "Switched identity to {$user->name} ({$roleSlug})");
    }

    public function switchRole(Request $request)
    {
        $roleSlug = $request->input('role_slug');
        $user = Auth::user();
        if ($user && ($user->hasRole($roleSlug) || $user->hasRole('chairman') || $user->hasRole('ceo'))) {
            session(['active_role' => $roleSlug]);

            AuditLogService::log(
                'ROLE_SWITCH',
                'Authentication',
                "User {$user->name} switched active dashboard view to " . strtoupper($roleSlug)
            );

            return back()->with('success', "Role switched to " . strtoupper($roleSlug));
        }
        return back()->with('error', 'Unauthorized role switch');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLogService::log(
                'USER_LOGOUT',
                'Authentication',
                "User {$user->name} logged out."
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

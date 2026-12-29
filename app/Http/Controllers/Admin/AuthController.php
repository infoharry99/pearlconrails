<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('admin_user_id')) {
            return redirect()->route('admin.dashboard');
        }

        $dbReady = false;
        try {
            $dbReady = Schema::hasTable('admin_users');
        } catch (\Throwable $e) {
            $dbReady = false;
        }

        return view('admin.auth.login', compact('dbReady'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = 'admin-login:' . Str::lower($credentials['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('email'))
                ->with('error', "Too many login attempts. Please try again in {$seconds} seconds.");
        }

        try {
            if (!Schema::hasTable('admin_users')) {
                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Database tables are not created yet. Please visit /setup-database first.');
            }
        } catch (\Throwable $e) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Database connection failed. Please check .env and visit /setup-database.');
        }

        $admin = AdminUser::where('email', $credentials['email'])->first();

        if (!$admin || !Hash::check($credentials['password'], $admin->password)) {
            RateLimiter::hit($throttleKey, 60);
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email address or password.');
        }

        if (!$admin->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Your admin account is currently inactive.');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put([
            'admin_user_id' => $admin->id,
            'admin_user_name' => $admin->name,
            'admin_user_email' => $admin->email,
            'admin_user_role' => $admin->role,
        ]);

        $admin->update(['last_login_at' => now()]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_user_id',
            'admin_user_name',
            'admin_user_email',
            'admin_user_role',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }
}

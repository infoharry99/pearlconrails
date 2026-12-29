<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_user_id');

        if (!$adminId) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please log in to access the admin dashboard.');
        }

        try {
            if (!Schema::hasTable('admin_users')) {
                return redirect()->route('database.setup');
            }

            $admin = AdminUser::where('id', $adminId)
                ->where('is_active', true)
                ->first();

            if (!$admin) {
                $request->session()->forget([
                    'admin_user_id',
                    'admin_user_name',
                    'admin_user_email',
                    'admin_user_role',
                ]);

                return redirect()
                    ->route('admin.login')
                    ->with('error', 'Your session has expired or your account is inactive.');
            }

            view()->share('currentAdmin', $admin);
            $request->attributes->set('currentAdmin', $admin);
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Database is not ready. Please run database setup first.');
        }

        return $next($request);
    }
}

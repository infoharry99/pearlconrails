<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = AdminUser::orderByDesc('created_at')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new AdminUser(['is_active' => true, 'role' => 'admin'])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:admin_users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:super_admin,admin,editor',
            'is_active' => 'required|in:0,1',
        ]);

        AdminUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => (bool) ((int) $validated['is_active']),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin user created successfully.');
    }

    public function edit(AdminUser $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, AdminUser $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:150', Rule::unique('admin_users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:super_admin,admin,editor',
            'is_active' => 'required|in:0,1',
        ]);

        $currentId = $request->session()->get('admin_user_id');
        if ((int) $user->id === (int) $currentId && (int) $validated['is_active'] === 0) {
            return back()->withInput()->with('error', 'You cannot deactivate your own active account.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => (bool) ((int) $validated['is_active']),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ((int) $user->id === (int) $currentId) {
            $request->session()->put([
                'admin_user_name' => $user->name,
                'admin_user_email' => $user->email,
                'admin_user_role' => $user->role,
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin user updated successfully.');
    }

    public function destroy(Request $request, AdminUser $user)
    {
        $currentId = $request->session()->get('admin_user_id');

        if ((int) $user->id === (int) $currentId) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own logged-in account.');
        }

        if (AdminUser::where('is_active', true)->count() <= 1 && $user->is_active) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'At least one active admin user must remain.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin user deleted successfully.');
    }
}

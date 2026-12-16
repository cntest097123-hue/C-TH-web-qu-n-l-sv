<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'username' => $validated['username'],
            'password' => $validated['password'],
            'is_active' => true,
        ])) {
            return back()
                ->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu không chính xác.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === Role::Student && ! $user->student()->exists()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['username' => 'Tài khoản sinh viên chưa được liên kết với hồ sơ.'])
                ->onlyInput('username');
        }

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'student.schedule');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

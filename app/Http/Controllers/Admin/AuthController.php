<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if (Auth::user()->role === 'store_manager') {
                return redirect()->route('store.dashboard');
            }
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (session('login_lock', 0) > time()) {
            return back()->with('error', 'Too many attempts. Wait a few minutes and try again.');
        }

        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        $user = User::where('email', $email)
            ->whereIn('role', ['admin', 'store_manager'])
            ->where('is_active', true)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            session()->forget(['login_fails', 'login_lock']);
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route($user->role === 'store_manager' ? 'store.dashboard' : 'admin.dashboard');
        }

        $fails = (int) session('login_fails', 0) + 1;
        if ($fails >= 5) {
            session(['login_lock' => time() + 300, 'login_fails' => 0]);
        } else {
            session(['login_fails' => $fails]);
        }

        return back()->with('error', 'Incorrect email or password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}

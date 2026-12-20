<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login', ['pageTitle' => 'Login']);
    }

    public function login(Request $request)
    {
        if (session('login_lock', 0) > time()) {
            return back()->withInput()->with('error', 'Too many attempts. Please wait a few minutes and try again.');
        }

        $email = trim((string) $request->input('email', ''));
        $password = (string) $request->input('password', '');

        $user = User::where('email', $email)->where('is_active', true)->first();
        if ($user && Hash::check($password, $user->password)) {
            session()->forget(['login_fails', 'login_lock']);
            Auth::login($user);
            $request->session()->regenerate();
            return $this->redirectByRole($user, true);
        }

        $fails = (int) session('login_fails', 0) + 1;
        if ($fails >= 5) {
            session(['login_lock' => time() + 300, 'login_fails' => 0]);
        } else {
            session(['login_fails' => $fails]);
        }

        return back()->withInput(['email' => $email])->with('error', 'Incorrect email or password.');
    }

    public function registerForm()
    {
        if (Auth::check()) {
            return redirect()->route('account.index');
        }
        return view('auth.register', ['pageTitle' => 'Create account']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{10,18}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);

        // Attach earlier guest orders placed with this email
        Order::whereNull('user_id')
            ->whereRaw('LOWER(email) = LOWER(?)', [$user->email])
            ->update(['user_id' => $user->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.index')
            ->with('success', 'Welcome to ' . config('app.name') . '! Your account is ready.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function forgotForm()
    {
        return view('auth.forgot-password', ['pageTitle' => 'Forgot password']);
    }

    public function sendResetLink(Request $request)
    {
        $email = trim((string) $request->input('email', ''));
        $user = User::where('email', $email)->where('is_active', true)->first();
        $link = '';

        if ($user) {
            $token = Str::random(48);
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $email,
                'token' => hash('sha256', $token),
                'created_at' => now(),
            ]);
            $link = route('password.reset', ['email' => $email, 'token' => $token]);
        }

        session()->flash('success', 'If that email is registered, a reset link has been sent.');
        if (config('app.debug') && $link) {
            return view('auth.forgot-password', [
                'pageTitle' => 'Forgot password',
                'devLink' => $link,
            ]);
        }
        return redirect()->route('password.forgot');
    }

    public function resetForm(Request $request)
    {
        $email = trim((string) $request->query('email', ''));
        $token = trim((string) $request->query('token', ''));
        $valid = $this->validResetToken($email, $token);

        return view('auth.reset-password', [
            'pageTitle' => 'Choose a new password',
            'email' => $email,
            'token' => $token,
            'valid' => $valid,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $email = trim((string) $request->input('email', ''));
        $token = trim((string) $request->input('token', ''));
        if (!$this->validResetToken($email, $token)) {
            return redirect()->route('password.reset', ['email' => $email, 'token' => $token]);
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::where('email', $email)->update(['password' => Hash::make($request->input('password'))]);
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('success', 'Password updated. Please log in.');
    }

    private function validResetToken(string $email, string $token): bool
    {
        if ($email === '' || $token === '') {
            return false;
        }
        return DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', hash('sha256', $token))
            ->where('created_at', '>=', now()->subHour())
            ->exists();
    }

    private function redirectByRole(User $user, bool $useIntended = false)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === 'store_manager') {
            return redirect()->route('store.dashboard');
        }
        return $useIntended
            ? redirect()->intended(route('account.index'))
            : redirect()->route('account.index');
    }
}

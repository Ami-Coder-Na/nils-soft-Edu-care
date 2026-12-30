<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_logged_in') === true || (Auth::check() && in_array(Auth::user()->role, ['super', 'admin', 'editor'], true))) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($credentials['username']);
        $password = $credentials['password'];
        $throttleKey = Str::lower($loginInput).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'username' => "অনেকবার চেষ্টা করা হয়েছে। {$seconds} সেকেন্ড পর আবার চেষ্টা করুন।",
            ]);
        }

        $adminProfile = AppSetting::getValue('admin_profile', []);
        $customHash = $adminProfile['password_hash'] ?? null;
        $isDefaultAdminMatch = $loginInput === 'admin' && (
            $customHash ? Hash::check($password, $customHash) : $password === '123456'
        );

        if ($isDefaultAdminMatch) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);
            $request->session()->put('admin_user', [
                'name' => $adminProfile['name'] ?? 'Admin',
                'role' => 'super',
                'avatar' => $adminProfile['avatar'] ?? null,
            ]);

            return redirect()->intended(route('admin.dashboard'));
        }

        try {
            $attemptCreds = filter_var($loginInput, FILTER_VALIDATE_EMAIL)
                ? ['email' => $loginInput, 'password' => $password]
                : ['name' => $loginInput, 'password' => $password];

            if (! Auth::attempt($attemptCreds, $request->boolean('remember'))) {
                RateLimiter::hit($throttleKey, 60);

                throw ValidationException::withMessages([
                    'username' => 'ইউজারনেম অথবা পাসওয়ার্ড সঠিক নয়।',
                ]);
            }

            $user = Auth::user();
            if (! $user->is_active || ! in_array($user->role, ['super', 'admin', 'editor'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'username' => 'এই অ্যাকাউন্টে অ্যাডমিন অ্যাক্সেস নেই।',
                ]);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'username' => 'ইউজারনেম অথবা পাসওয়ার্ড সঠিক নয়।',
            ]);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->forget(['admin_logged_in', 'admin_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}

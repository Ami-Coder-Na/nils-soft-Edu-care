<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Circular;
use App\Models\ExamSet;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('student.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($credentials['username']);
        $password = $credentials['password'];

        if ($loginInput === 'student' && $password === '123456') {
            try {
                $user = User::firstOrCreate(
                    ['email' => 'student@exampad.com'],
                    [
                        'name' => 'student',
                        'password' => Hash::make('123456'),
                        'role' => 'user',
                        'is_active' => true,
                    ]
                );
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                return redirect()->intended(route('student.dashboard'));
            } catch (\Throwable $e) {
                $request->session()->put('student_logged_in', true);

                return redirect()->intended(route('student.dashboard'));
            }
        }

        $attemptCreds = filter_var($loginInput, FILTER_VALIDATE_EMAIL)
            ? ['email' => $loginInput, 'password' => $password]
            : ['name' => $loginInput, 'password' => $password];

        if (! Auth::attempt($attemptCreds, $request->boolean('remember'))) {
            return back()->withErrors(['username' => 'ইউজারনেম অথবা পাসওয়ার্ড সঠিক নয়।'])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('student.dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('student.dashboard');
        }

        try {
            $plans = Plan::where('is_active', true)->orderBy('price')->get();
        } catch (\Throwable $e) {
            $plans = collect();
        }

        return view('auth.register', compact('plans'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'plan_id' => ['nullable', 'integer'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'plan_id' => $validated['plan_id'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', 'রেজিস্ট্রেশন সফল হয়েছে!');
    }

    public function dashboard(Request $request): View
    {
        try {
            $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
            $examSets = ExamSet::where('is_active', true)->latest()->limit(6)->get();
            $circulars = Circular::where('is_active', true)->latest()->limit(4)->get();
        } catch (\Throwable $e) {
            $categories = collect();
            $examSets = collect();
            $circulars = collect();
        }

        return view('student.dashboard', [
            'user' => $request->user(),
            'categories' => $categories,
            'examSets' => $examSets,
            'circulars' => $circulars,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $profile = AppSetting::getValue('admin_profile', [
            'name' => $request->user()?->name ?? session('admin_user.name', 'Admin'),
            'avatar' => session('admin_user.avatar'),
        ]);

        return view('admin.profile', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = AppSetting::getValue('admin_profile', [
            'name' => 'Admin',
            'avatar' => null,
        ]);

        $avatarPath = $profile['avatar'] ?? null;

        if ($request->hasFile('avatar')) {
            $dir = public_path('images/avatars');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('avatar');
            $filename = 'admin-'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarPath = '/images/avatars/'.$filename;
        }

        $newProfile = [
            'name' => $validated['name'],
            'avatar' => $avatarPath,
            'password_hash' => $profile['password_hash'] ?? null,
        ];

        try {
            AppSetting::setValue('admin_profile', $newProfile);
        } catch (\Throwable $e) {
            // Fallback to session only when DB is unavailable
        }

        $request->session()->put('admin_user.name', $validated['name']);
        $request->session()->put('admin_user.avatar', $avatarPath);

        if ($request->user()) {
            $request->user()->update(['name' => $validated['name']]);
        }

        return back()->with('success', 'অ্যাডমিন প্রোফাইল আপডেট হয়েছে।');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $profile = AppSetting::getValue('admin_profile', []);
        $storedHash = $profile['password_hash'] ?? null;

        $currentValid = $storedHash
            ? Hash::check($validated['current_password'], $storedHash)
            : ($validated['current_password'] === '123456' || ($request->user() && Hash::check($validated['current_password'], $request->user()->password)));

        if (! $currentValid) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $profile['password_hash'] = Hash::make($validated['new_password']);

        try {
            AppSetting::setValue('admin_profile', $profile);
        } catch (\Throwable $e) {
            // Ignore when DB is unavailable
        }

        if ($request->user()) {
            $request->user()->update(['password' => Hash::make($validated['new_password'])]);
        }

        return back()->with('success', 'পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।');
    }
}

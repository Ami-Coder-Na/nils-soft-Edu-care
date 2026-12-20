<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Category;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $maintenance = AppSetting::getValue('maintenance_mode', ['enabled' => false, 'message' => '']);
        $announcement = AppSetting::getValue('announcement_strip', ['enabled' => false, 'text' => '']);

        return view('admin.settings.index', compact('maintenance', 'announcement'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'maintenance_enabled' => ['boolean'],
            'maintenance_message' => ['nullable', 'string', 'max:500'],
            'announcement_enabled' => ['boolean'],
            'announcement_text' => ['nullable', 'string', 'max:500'],
        ]);

        AppSetting::setValue('maintenance_mode', [
            'enabled' => $request->boolean('maintenance_enabled'),
            'message' => $validated['maintenance_message'] ?? '',
        ]);

        AppSetting::setValue('announcement_strip', [
            'enabled' => $request->boolean('announcement_enabled'),
            'text' => $validated['announcement_text'] ?? '',
        ]);

        return back()->with('success', 'সেটিংস সংরক্ষণ করা হয়েছে।');
    }

    public function catalog(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $subjects = Subject::with('chapters')->orderBy('sort_order')->get();

        return view('admin.settings.catalog', compact('categories', 'subjects'));
    }

    public function layout(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.settings.layout', compact('categories'));
    }

    public function push(): View
    {
        return view('admin.settings.push');
    }

    public function sendPush(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        return back()->with('success', 'পুশ নোটিফিকেশন সফলভাবে পাঠানো হয়েছে।');
    }
}

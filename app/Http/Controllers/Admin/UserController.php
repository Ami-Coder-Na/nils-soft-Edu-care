<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        try {
            $users = User::query()
                ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                ->latest()
                ->paginate(25)
                ->withQueryString();
        } catch (\Throwable $e) {
            $users = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 25);
        }

        return view('admin.users.index', compact('users', 'q'));
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'নিজের অ্যাকাউন্ট নিষ্ক্রিয় করা যাবে না।');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'ব্যবহারকারীর স্ট্যাটাস পরিবর্তন করা হয়েছে।');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if (! $request->user()->isSuperAdmin()) {
            abort(403, 'শুধুমাত্র সুপার অ্যাডমিন রোল পরিবর্তন করতে পারবেন।');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:user,editor,admin,super'],
        ]);

        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', 'ব্যবহারকারীর রোল আপডেট হয়েছে।');
    }
}

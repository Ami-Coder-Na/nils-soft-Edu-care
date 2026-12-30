<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Circular;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class CircularController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $status = $request->string('status', 'all')->toString();
        $perPage = in_array($request->integer('per_page'), [10, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        $stats = [
            'total' => 0,
            'active' => 0,
            'inactive' => 0,
            'open_deadline' => 0,
        ];

        try {
            $stats = [
                'total' => Circular::count(),
                'active' => Circular::where('is_active', true)->count(),
                'inactive' => Circular::where('is_active', false)->count(),
                'open_deadline' => Circular::where('is_active', true)
                    ->whereDate('deadline', '>=', now()->toDateString())
                    ->count(),
            ];

            $query = Circular::query()->latest();

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('organization', 'like', "%{$q}%");
                });
            }

            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }

            $circulars = $query->paginate($perPage)->withQueryString();
        } catch (\Throwable $e) {
            $circulars = new LengthAwarePaginator([], 0, $perPage);
        }

        return view('admin.circulars.index', compact('circulars', 'stats', 'q', 'status', 'perPage'));
    }

    public function create(): View
    {
        return view('admin.circulars.create');
    }

    public function show(Circular $circular): View
    {
        return view('admin.circulars.show', compact('circular'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        Circular::create($data);

        return redirect()->route('admin.circulars.index')->with('success', 'নতুন চাকরির সার্কুলার যোগ করা হয়েছে।');
    }

    public function update(Request $request, Circular $circular): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $circular->update($data);

        return back()->with('success', 'চাকরির সার্কুলার আপডেট করা হয়েছে।');
    }

    public function toggle(Circular $circular): RedirectResponse
    {
        $circular->update(['is_active' => ! $circular->is_active]);

        return back()->with('success', 'সার্কুলার স্ট্যাটাস পরিবর্তন করা হয়েছে।');
    }

    public function destroy(Circular $circular): RedirectResponse
    {
        $circular->delete();

        return back()->with('success', 'চাকরির সার্কুলার মুছে ফেলা হয়েছে।');
    }
}

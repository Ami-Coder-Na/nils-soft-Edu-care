@extends('admin.layouts.app')

@section('title', 'সার্কুলার বিস্তারিত')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.circulars.index') }}" class="btn sm">
            <i class="ri-arrow-left-line"></i> সব সার্কুলারে ফিরে যান
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.getElementById('showToggleModal').classList.remove('hidden');document.getElementById('showToggleModal').classList.add('flex')" class="btn sm">
                {{ $circular->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}
            </button>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">{{ $circular->title }}</h2>
                <p class="text-sm font-semibold text-slate-500 mt-1">{{ $circular->organization }}</p>
            </div>
            @if($circular->is_active)
                <span class="badge ok">সক্রিয়</span>
            @else
                <span class="badge bad">নিষ্ক্রিয়</span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <div class="text-xs font-semibold text-slate-400">পোস্ট তারিখ</div>
                <div class="text-sm font-bold text-slate-800 mt-1">{{ $circular->created_at ? $circular->created_at->format('d M Y') : '—' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <div class="text-xs font-semibold text-slate-400">শেষ তারিখ</div>
                <div class="text-sm font-bold text-slate-800 mt-1">{{ $circular->deadline ? $circular->deadline->format('d M Y') : '—' }}</div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                <div class="text-xs font-semibold text-slate-400">সোর্স লিংক</div>
                <div class="text-sm font-bold text-slate-800 mt-1">
                    @if($circular->source_url)
                        <a href="{{ $circular->source_url }}" target="_blank" rel="noopener" class="text-orange-600 hover:underline">লিংক দেখুন ↗</a>
                    @else
                        —
                    @endif
                </div>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-bold text-slate-700 mb-2">বিস্তারিত বিবরণ</h4>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-sm text-slate-700 leading-relaxed">
                {!! $circular->description ?: 'কোনো বিস্তারিত বিবরণ দেওয়া হয়নি।' !!}
            </div>
        </div>
    </div>
</div>

<!-- Toggle Confirmation Modal -->
<div id="showToggleModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this){this.classList.add('hidden');this.classList.remove('flex')}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            <i class="ri-toggle-line"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900">{{ $circular->is_active ? 'সার্কুলার নিষ্ক্রিয় করবেন?' : 'সার্কুলার সক্রিয় করবেন?' }}</h3>
        <p class="text-xs text-slate-500 mt-1">{{ $circular->is_active ? 'নিষ্ক্রিয় করলে এটি ওয়েবসাইটে দেখাবে না।' : 'সক্রিয় করলে এটি ওয়েবসাইটে প্রদর্শিত হবে।' }}</p>
        <form method="POST" action="{{ route('admin.circulars.toggle', $circular) }}" class="flex items-center justify-center gap-3 mt-5">
            @csrf
            @method('PATCH')
            <button type="button" onclick="document.getElementById('showToggleModal').classList.add('hidden');document.getElementById('showToggleModal').classList.remove('flex')" class="btn sm">বাতিল</button>
            <button type="submit" class="btn primary sm">হ্যাঁ, নিশ্চিত</button>
        </form>
    </div>
</div>
@endsection

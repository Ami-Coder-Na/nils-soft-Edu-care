@extends('admin.layouts.app')

@section('title', 'চাকরির সার্কুলার')

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 text-xl">
                <i class="ri-briefcase-4-line"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
                <div class="text-xs font-semibold text-slate-500">মোট সার্কুলার</div>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 text-xl">
                <i class="ri-checkbox-circle-line"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['active'] }}</div>
                <div class="text-xs font-semibold text-slate-500">সক্রিয় সার্কুলার</div>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 text-xl">
                <i class="ri-calendar-check-line"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['open_deadline'] }}</div>
                <div class="text-xs font-semibold text-slate-500">চলমান ডেডলাইন</div>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 text-xl">
                <i class="ri-close-circle-line"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['inactive'] }}</div>
                <div class="text-xs font-semibold text-slate-500">নিষ্ক্রিয়</div>
            </div>
        </div>
    </div>

    <!-- Search, Filter, Per Page & Add New -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.circulars.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[220px]">
                <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                <input type="text" name="q" value="{{ $q }}" placeholder="শিরোনাম বা প্রতিষ্ঠান দিয়ে খুঁজুন..." class="inp" style="padding-left:38px">
            </div>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700 outline-none">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>সব স্ট্যাটাস</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
            </select>

            <select name="per_page" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700 outline-none">
                @foreach([10, 25, 50, 100] as $pp)
                    <option value="{{ $pp }}" {{ $perPage === $pp ? 'selected' : '' }}>{{ $pp }} / পেজ</option>
                @endforeach
            </select>

            @if($q !== '' || $status !== 'all')
                <a href="{{ route('admin.circulars.index') }}" class="btn sm">রিসেট</a>
            @endif

            <div class="flex-1"></div>

            <a href="{{ route('admin.circulars.create') }}" class="btn primary sm">
                <i class="ri-add-line"></i> নতুন সার্কুলার যোগ
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>শিরোনাম</th>
                        <th>প্রতিষ্ঠান</th>
                        <th>পোস্ট তারিখ</th>
                        <th>শেষ তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th class="text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($circulars as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="text-slate-400 font-semibold">{{ ($circulars->currentPage() - 1) * $circulars->perPage() + $loop->iteration }}</td>
                            <td class="font-bold text-slate-800">{{ $item->title }}</td>
                            <td class="text-slate-600">{{ $item->organization }}</td>
                            <td class="text-slate-500 text-xs">{{ $item->created_at ? $item->created_at->format('d M Y') : '—' }}</td>
                            <td class="text-slate-600">{{ $item->deadline ? $item->deadline->format('d M Y') : '—' }}</td>
                            <td>
                                <button type="button"
                                    onclick="confirmToggleStatus({{ $item->id }}, {{ $item->is_active ? 'true' : 'false' }})"
                                    title="{{ $item->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}"
                                    class="inline-flex items-center gap-2 cursor-pointer group">
                                    <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition-transform {{ $item->is_active ? 'translate-x-4' : 'translate-x-1' }}"></span>
                                    </span>
                                    <span class="text-xs font-bold {{ $item->is_active ? 'text-emerald-600' : 'text-slate-500' }}">
                                        {{ $item->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                                    </span>
                                </button>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.circulars.show', $item) }}" title="বিস্তারিত দেখুন"
                                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 inline-flex items-center justify-center transition">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                    <button type="button" title="এডিট করুন"
                                        onclick='openEditModal(@json($item))'
                                        class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 inline-flex items-center justify-center transition cursor-pointer">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.circulars.destroy', $item) }}" onsubmit="return confirm('আপনি কি নিশ্চিতভাবে এই সার্কুলারটি মুছে ফেলতে চান?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="মুছে ফেলুন"
                                            class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 inline-flex items-center justify-center transition cursor-pointer">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">কোনো চাকরির সার্কুলার পাওয়া যায়নি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($circulars->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $circulars->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this)closeModal('addModal')">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">নতুন চাকরির সার্কুলার যোগ করুন</h3>
            <button type="button" onclick="closeModal('addModal')" class="text-slate-400 hover:text-slate-700 text-xl cursor-pointer">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.circulars.store') }}" class="space-y-3">
            @csrf
            <div class="field">
                <label>শিরোনাম *</label>
                <input type="text" name="title" class="inp" required>
            </div>
            <div class="field">
                <label>প্রতিষ্ঠান *</label>
                <input type="text" name="organization" class="inp" required>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="field">
                    <label>শেষ তারিখ</label>
                    <input type="date" name="deadline" class="inp">
                </div>
                <div class="field">
                    <label>সোর্স লিংক (URL)</label>
                    <input type="url" name="source_url" class="inp" placeholder="https://...">
                </div>
            </div>
            <div class="field">
                <label>বিস্তারিত বিবরণ</label>
                <textarea name="description" rows="3" class="inp"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="accent-orange-500"> সক্রিয় রাখুন
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('addModal')" class="btn sm">বাতিল</button>
                <button type="submit" class="btn primary sm">সেভ করুন</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this)closeModal('editModal')">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">সার্কুলার এডিট করুন</h3>
            <button type="button" onclick="closeModal('editModal')" class="text-slate-400 hover:text-slate-700 text-xl cursor-pointer">&times;</button>
        </div>
        <form id="editForm" method="POST" action="" class="space-y-3">
            @csrf
            @method('PUT')
            <div class="field">
                <label>শিরোনাম *</label>
                <input id="editTitle" type="text" name="title" class="inp" required>
            </div>
            <div class="field">
                <label>প্রতিষ্ঠান *</label>
                <input id="editOrg" type="text" name="organization" class="inp" required>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="field">
                    <label>শেষ তারিখ</label>
                    <input id="editDeadline" type="date" name="deadline" class="inp">
                </div>
                <div class="field">
                    <label>সোর্স লিংক (URL)</label>
                    <input id="editSource" type="url" name="source_url" class="inp">
                </div>
            </div>
            <div class="field">
                <label>বিস্তারিত বিবরণ</label>
                <textarea id="editDesc" name="description" rows="3" class="inp"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                <input id="editActive" type="checkbox" name="is_active" value="1" class="accent-orange-500"> সক্রিয় রাখুন
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editModal')" class="btn sm">বাতিল</button>
                <button type="submit" class="btn primary sm">আপডেট করুন</button>
            </div>
        </form>
    </div>
</div>

<!-- View Details Modal -->
<div id="viewModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this)closeModal('viewModal')">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h3 id="viewTitle" class="text-base font-bold text-slate-900">সার্কুলার বিস্তারিত</h3>
            <button type="button" onclick="closeModal('viewModal')" class="text-slate-400 hover:text-slate-700 text-xl cursor-pointer">&times;</button>
        </div>
        <div class="space-y-3 text-sm text-slate-700">
            <div><span class="font-bold text-slate-500">প্রতিষ্ঠান:</span> <span id="viewOrg"></span></div>
            <div><span class="font-bold text-slate-500">শেষ তারিখ:</span> <span id="viewDeadline"></span></div>
            <div><span class="font-bold text-slate-500">স্ট্যাটাস:</span> <span id="viewStatus"></span></div>
            <div>
                <span class="font-bold text-slate-500 block mb-1">বিস্তারিত:</span>
                <p id="viewDesc" class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-600 whitespace-pre-line"></p>
            </div>
            <div id="viewSourceWrap" class="hidden">
                <a id="viewSource" href="#" target="_blank" rel="noopener" class="btn primary sm">সোর্স লিংক দেখুন ↗</a>
            </div>
        </div>
    </div>
</div>

<!-- Toggle Status Confirmation Modal -->
<div id="toggleModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this)closeModal('toggleModal')">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 text-center">
        <div id="toggleModalIcon" class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            <i class="ri-toggle-line"></i>
        </div>
        <h3 id="toggleModalTitle" class="text-base font-bold text-slate-900">স্ট্যাটাস পরিবর্তন</h3>
        <p id="toggleModalDesc" class="text-xs text-slate-500 mt-1">আপনি কি নিশ্চিত?</p>
        <form id="toggleForm" method="POST" action="" class="flex items-center justify-center gap-3 mt-5">
            @csrf
            @method('PATCH')
            <button type="button" onclick="closeModal('toggleModal')" class="btn sm">বাতিল</button>
            <button type="submit" id="toggleConfirmBtn" class="btn primary sm">হ্যাঁ, নিশ্চিত</button>
        </form>
    </div>
</div>

<script>
    function confirmToggleStatus(id, isActive) {
        document.getElementById('toggleForm').action = '/admin/circulars/' + id + '/toggle';
        document.getElementById('toggleModalTitle').textContent = isActive ? 'সার্কুলার নিষ্ক্রিয় করবেন?' : 'সার্কুলার সক্রিয় করবেন?';
        document.getElementById('toggleModalDesc').textContent = isActive
            ? 'নিষ্ক্রিয় করলে এটি ওয়েবসাইটে দেখাবে না।'
            : 'সক্রিয় করলে এটি ওয়েবসাইটে প্রদর্শিত হবে।';
        openModal('toggleModal');
    }
    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
    function openEditModal(item) {
        document.getElementById('editForm').action = '/admin/circulars/' + item.id;
        document.getElementById('editTitle').value = item.title || '';
        document.getElementById('editOrg').value = item.organization || '';
        document.getElementById('editDeadline').value = item.deadline ? String(item.deadline).substring(0, 10) : '';
        document.getElementById('editSource').value = item.source_url || '';
        document.getElementById('editDesc').value = item.description || '';
        document.getElementById('editActive').checked = !!item.is_active;
        openModal('editModal');
    }
    function openViewModal(item) {
        document.getElementById('viewTitle').textContent = item.title || 'সার্কুলার বিস্তারিত';
        document.getElementById('viewOrg').textContent = item.organization || '—';
        document.getElementById('viewDeadline').textContent = item.deadline ? String(item.deadline).substring(0, 10) : '—';
        document.getElementById('viewStatus').textContent = item.is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়';
        document.getElementById('viewDesc').textContent = item.description || 'কোনো বিস্তারিত বিবরণ দেওয়া হয়নি।';
        const sw = document.getElementById('viewSourceWrap');
        const sl = document.getElementById('viewSource');
        if (item.source_url) {
            sl.href = item.source_url;
            sw.classList.remove('hidden');
        } else {
            sw.classList.add('hidden');
        }
        openModal('viewModal');
    }
</script>
@endsection

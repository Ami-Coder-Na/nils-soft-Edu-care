@extends('admin.layouts.app')

@section('title', 'অ্যাডমিন প্রোফাইল')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Profile & DP Upload -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-5">
            <i class="ri-user-settings-line text-orange-500 text-lg"></i> প্রোফাইল ও ছবি (DP) আপডেট
        </h3>

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-orange-200 bg-orange-50 flex items-center justify-center shrink-0">
                    @if(!empty($profile['avatar']))
                        <img id="avatarPreview" src="{{ $profile['avatar'] }}" alt="Admin DP" class="w-full h-full object-cover">
                    @else
                        <img id="avatarPreview" src="" alt="Admin DP" class="w-full h-full object-cover hidden">
                        <i id="avatarPlaceholder" class="ri-user-3-line text-3xl text-orange-500"></i>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">নতুন প্রোফাইল ছবি আপলোড করুন</label>
                    <input type="file" name="avatar" accept="image/*" class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 cursor-pointer"
                        onchange="const f=this.files[0];if(f){const img=document.getElementById('avatarPreview');const ph=document.getElementById('avatarPlaceholder');img.src=URL.createObjectURL(f);img.classList.remove('hidden');if(ph)ph.classList.add('hidden');}">
                    <p class="text-[11px] text-slate-400 mt-1">JPG, PNG বা WEBP (সর্বোচ্চ ২ MB)</p>
                </div>
            </div>

            <div class="field">
                <label for="name">অ্যাডমিনের নাম</label>
                <input id="name" type="text" name="name" class="inp" value="{{ old('name', $profile['name'] ?? 'Admin') }}" required>
            </div>

            <button type="submit" class="btn primary">
                <i class="ri-save-line"></i> প্রোফাইল সেভ করুন
            </button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
        <h3 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-5">
            <i class="ri-lock-password-line text-orange-500 text-lg"></i> পাসওয়ার্ড পরিবর্তন
        </h3>

        <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-4">
            @csrf
            <div class="field">
                <label for="current_password">বর্তমান পাসওয়ার্ড</label>
                <input id="current_password" type="password" name="current_password" class="inp" placeholder="••••••" required>
            </div>
            <div class="field">
                <label for="new_password">নতুন পাসওয়ার্ড (সর্বনিম্ন ৬ অক্ষর)</label>
                <input id="new_password" type="password" name="new_password" class="inp" placeholder="••••••" required>
            </div>
            <div class="field">
                <label for="new_password_confirmation">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
                <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="inp" placeholder="••••••" required>
            </div>

            <button type="submit" class="btn primary">
                <i class="ri-key-2-line"></i> পাসওয়ার্ড আপডেট করুন
            </button>
        </form>
    </div>
</div>
@endsection

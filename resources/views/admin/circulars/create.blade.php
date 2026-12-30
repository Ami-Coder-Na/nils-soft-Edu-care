@extends('admin.layouts.app')

@section('title', 'নতুন চাকরির সার্কুলার যোগ করুন')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.circulars.index') }}" class="btn sm">
            <i class="ri-arrow-left-line"></i> সব সার্কুলারে ফিরে যান
        </a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
            <i class="ri-briefcase-4-line text-orange-500"></i> নতুন চাকরির সার্কুলার যোগ করুন
        </h3>

        <form method="POST" action="{{ route('admin.circulars.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="field">
                    <label>শিরোনাম *</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="inp" required>
                </div>
                <div class="field">
                    <label>প্রতিষ্ঠান *</label>
                    <input type="text" name="organization" value="{{ old('organization') }}" class="inp" required>
                </div>
                <div class="field">
                    <label>শেষ তারিখ</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}" class="inp">
                </div>
                <div class="field">
                    <label>সোর্স লিংক (URL)</label>
                    <input type="url" name="source_url" value="{{ old('source_url') }}" class="inp" placeholder="https://...">
                </div>
            </div>

            <div class="field">
                <label>বিস্তারিত বিবরণ</label>
                <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
                <div id="quillEditor" style="height:220px;background:#fff;border-radius:0 0 10px 10px;">{!! old('description') !!}</div>
                <input type="hidden" name="description" id="descriptionInput" value="{{ old('description') }}">
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="accent-orange-500"> সক্রিয় রাখুন
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.circulars.index') }}" class="btn sm">বাতিল</a>
                <button type="submit" class="btn primary sm">সেভ করুন</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quill = new Quill('#quillEditor', {
            theme: 'snow',
            placeholder: 'সার্কুলারের বিস্তারিত বিবরণ লিখুন...',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'clean']
                ]
            }
        });
        const form = document.querySelector('form[action="{{ route('admin.circulars.store') }}"]');
        if (form) {
            form.addEventListener('submit', function () {
                document.getElementById('descriptionInput').value = quill.root.innerHTML;
            });
        }
    });
</script>
@endsection

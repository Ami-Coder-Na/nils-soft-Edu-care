@extends('admin.layouts.app')

@section('title', 'প্রশ্ন ব্যাংক')

@section('content')
<div class="toolbar">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
        <select name="category" class="inp" style="width:auto">
            <option value="">সব ক্যাটাগরি</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name_bn }}</option>
            @endforeach
        </select>
        <select name="subject_id" class="inp" style="width:auto">
            <option value="">সব বিষয়</option>
            @foreach($subjects as $subj)
                <option value="{{ $subj->id }}" @selected(request('subject_id') == $subj->id)>{{ $subj->name_bn }}</option>
            @endforeach
        </select>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="প্রশ্ন খুঁজুন..." class="inp" style="max-width:240px">
        <button type="submit" class="btn">খুঁজুন</button>
    </form>
    <a href="{{ route('admin.questions.export') }}" class="btn">⬇️ JSON এক্সপোর্ট</a>
</div>

<div class="grid g2" style="grid-template-columns:1fr 2fr;align-items:start">
    <div class="card">
        <h3 style="margin-bottom:12px">➕ নতুন প্রশ্ন যোগ করুন</h3>
        <form method="POST" action="{{ route('admin.questions.store') }}">
            @csrf
            <div class="field">
                <label>ক্যাটাগরি</label>
                <select name="category_id" class="inp">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name_bn }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>বিষয়</label>
                <select name="subject_id" class="inp">
                    <option value="">নির্বাচন করুন</option>
                    @foreach($subjects as $subj)
                        <option value="{{ $subj->id }}">{{ $subj->name_bn }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>প্রশ্ন</label>
                <textarea name="question_text" class="inp" rows="3" required>{{ old('question_text') }}</textarea>
            </div>
            @for($i = 0; $i < 4; $i++)
                <div class="field">
                    <label>অপশন {{ $i + 1 }}</label>
                    <input type="text" name="options[]" class="inp" required>
                </div>
            @endfor
            <div class="field">
                <label>সঠিক উত্তর</label>
                <select name="correct_answer" class="inp" required>
                    <option value="0">অপশন ১</option>
                    <option value="1">অপশন ২</option>
                    <option value="2">অপশন ৩</option>
                    <option value="3">অপশন ৪</option>
                </select>
            </div>
            <div class="field">
                <label>কঠিনতা</label>
                <select name="difficulty" class="inp">
                    <option value="easy">সহজ</option>
                    <option value="medium" selected>মধ্যম</option>
                    <option value="hard">কঠিন</option>
                </select>
            </div>
            <div class="field">
                <label>ব্যাখ্যা (ঐচ্ছিক)</label>
                <textarea name="explanation" class="inp" rows="2"></textarea>
            </div>
            <button type="submit" class="btn primary" style="width:100%">সংরক্ষণ করুন</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px">প্রশ্নের তালিকা ({{ $questions->total() }})</h3>
        <table>
            <thead>
                <tr>
                    <th>প্রশ্ন</th>
                    <th>ক্যাটাগরি / বিষয়</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $q)
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ \Illuminate\Support\Str::limit($q->question_text, 100) }}</div>
                            <small style="color:var(--ok)">উত্তর: {{ $q->options[$q->correct_answer] ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge">{{ $q->category?->name_bn ?? 'সাধারণ' }}</span>
                            <span class="badge ok">{{ $q->subject?->name_bn ?? '-' }}</span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.questions.destroy', $q) }}" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn sm danger">মুছুন</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--muted)">কোনো প্রশ্ন পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:14px">{{ $questions->links() }}</div>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', $title)

@section('content')
<div class="grid g2" style="grid-template-columns:1fr 2fr;align-items:start">
    <div class="card">
        <h3 style="margin-bottom:12px">➕ নতুন {{ $title }} যোগ করুন</h3>
        <form method="POST" action="{{ route('admin.module.store', $module) }}">
            @csrf
            @foreach($fields as $f)
                <div class="field">
                    @if($f['type'] === 'checkbox')
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                            <input type="checkbox" name="{{ $f['name'] }}" value="1" @checked($f['default'] ?? false)>
                            <span>{{ $f['label'] }}</span>
                        </label>
                    @else
                        <label>{{ $f['label'] }}</label>
                        @if($f['type'] === 'textarea')
                            <textarea name="{{ $f['name'] }}" class="inp" rows="3" @required($f['required'] ?? false)>{{ old($f['name']) }}</textarea>
                        @elseif($f['type'] === 'select')
                            <select name="{{ $f['name'] }}" class="inp" @required($f['required'] ?? false)>
                                @foreach($f['options'] as $val => $lbl)
                                    <option value="{{ $val }}">{{ $lbl }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ $f['type'] }}" name="{{ $f['name'] }}" value="{{ old($f['name'], $f['default'] ?? '') }}"
                                   @if(isset($f['step'])) step="{{ $f['step'] }}" @endif
                                   class="inp" @required($f['required'] ?? false)>
                        @endif
                    @endif
                </div>
            @endforeach
            <button type="submit" class="btn primary" style="width:100%">সংরক্ষণ করুন</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px">{{ $title }} তালিকা ({{ $items->total() }})</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>তথ্য</th>
                    <th>স্ট্যাটাস</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td>
                            <strong>{{ $item->title ?? $item->name ?? $item->candidate_name ?? '-' }}</strong>
                            @if(isset($item->organization)) <div style="font-size:12px;color:var(--muted)">{{ $item->organization }}</div> @endif
                            @if(isset($item->designation)) <div style="font-size:12px;color:var(--muted)">{{ $item->designation }}</div> @endif
                            @if(isset($item->price)) <div style="font-size:12px;color:var(--brand)">৳{{ $item->price }}</div> @endif
                        </td>
                        <td>
                            @if(isset($item->is_active))
                                <span class="badge {{ $item->is_active ? 'ok' : 'bad' }}">{{ $item->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span>
                            @else
                                <span class="badge ok">সংরক্ষিত</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.module.destroy', [$module, $item->id]) }}" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn sm danger">মুছুন</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;color:var(--muted)">কোনো তথ্য পাওয়া যায়নি।</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:14px">{{ $items->links() }}</div>
    </div>
</div>
@endsection

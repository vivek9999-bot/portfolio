@extends('admin.layout')
@section('title','Services')
@section('content')

<div class="adm-toolbar">
    <div class="adm-section-title" style="margin:0">All Services ({{ $services->count() }})</div>
    <a href="{{ route('admin.services.create') }}" class="adm-btn-gold">➕ Nayi Service</a>
</div>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr>
                <th>Service</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $s)
            <tr>
                <td>
                    <span style="font-size:20px;margin-right:10px">{{ $s->icon ?? '⚡' }}</span>
                    <span style="color:#fff;font-weight:600">{{ $s->title }}</span>
                    <div style="font-size:11px;color:rgba(232,224,204,0.35);margin-top:2px;margin-left:30px">
                        {{ Str::limit($s->description,60) }}</div>
                </td>
                <td><span style="color:#d4af37;font-weight:700">₹{{ number_format($s->price ?? 0) }}</span></td>
                <td>
                    <div class="act-btns">
                        <a href="{{ route('admin.services.edit', $s->id) }}" class="act-edit">✏️ Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s->id) }}"
                            onsubmit="return confirm('Delete karna hai?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-del">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="td-empty">No service added yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
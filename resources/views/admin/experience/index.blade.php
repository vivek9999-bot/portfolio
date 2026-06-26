@extends('admin.layout')
@section('title','Experience')
@section('content')
<div class="adm-toolbar">
    <div class="adm-section-title" style="margin:0">Experience & Education</div>
    <a href="{{ route('admin.experience.create') }}" class="adm-btn-gold">➕ New Entry</a>
</div>
<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr>
                <th>Position</th>
                <th>Company</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($experiences as $e)
            <tr>
                <td style="color:#fff;font-weight:600">{{ $e->position }}</td>
                <td style="color:rgba(212,175,55,0.7)">{{ $e->company }}</td>
                <td style="font-size:12px;color:rgba(232,224,204,0.4)">{{ $e->start_date?->format('M Y') }} —
                    {{ $e->end_date?->format('M Y') ?? 'Present' }}</td>
                <td><span
                        class="badge {{ $e->end_date === null ? 'badge-gold' : 'badge-grey' }}">{{ $e->end_date === null ? '🟢 Current' : 'Completed' }}</span>
                </td>
                <td>
                    <div class="act-btns">
                        <a href="{{ route('admin.experience.edit', $e->id) }}" class="act-edit">✏️ Edit</a>
                        <form method="POST" action="{{ route('admin.experience.destroy', $e->id) }}"
                            onsubmit="return confirm('Delete karna hai?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-del">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="td-empty">No experience entries yet. Add your first experience!.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
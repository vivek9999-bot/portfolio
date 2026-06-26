@extends('admin.layout')
@section('title','Projects')
@section('content')

<div class="adm-toolbar">
    <div class="adm-section-title" style="margin:0">All Projects ({{ $projects->count() }})</div>
    <a href="{{ route('admin.projects.create') }}" class="adm-btn-gold">➕ New Project</a>
</div>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Tech</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $p)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span style="font-size:20px">{{ $p->emoji ?? '🗂️' }}</span>
                        <span style="color:#fff;font-weight:600">{{ $p->title }}</span>
                    </div>
                </td>
                <td style="color:rgba(232,224,204,0.4);font-size:12px">{{ Str::limit($p->tech_stack, 40) }}</td>
                <td>
                    <span class="badge {{ $p->featured ? 'badge-gold' : 'badge-grey' }}">
                        {{ $p->featured ? '⭐ Featured' : 'Normal' }}
                    </span>
                </td>
                <td>
                    <div class="act-btns">
                        <a href="{{ route('admin.projects.edit', $p->id) }}" class="act-edit">✏️ Edit</a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $p->id) }}"
                            onsubmit="return confirm('Delete karna hai?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="act-del">🗑️ Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="td-empty">No projects added yet. Add your first project!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
@extends('admin.layout')
@section('title','Skills')
@section('content')

<div class="adm-toolbar">
  <div class="adm-section-title" style="margin:0">All Skills ({{ $skills->count() }})</div>
  <a href="{{ route('admin.skills.create') }}" class="adm-btn-gold">➕ New Skill</a>
</div>

<div class="adm-table-wrap">
  <table class="adm-table">
    <thead>
      <tr><th>Skill</th><th>Category</th><th>Proficiency</th><th>Actions</th></tr>
    </thead>
    <tbody>
      @forelse($skills as $s)
      <tr>
        <td><span style="font-size:18px;margin-right:8px">{{ $s->icon }}</span><span style="color:#fff;font-weight:600">{{ $s->name }}</span></td>
        <td><span class="badge badge-grey">{{ $s->category }}</span></td>
        <td>
          <div style="display:flex;align-items:center;gap:10px">
            <div style="flex:1;height:4px;background:rgba(255,255,255,0.05);border-radius:4px;overflow:hidden">
              <div style="height:100%;width:{{ $s->proficiency }}%;background:linear-gradient(90deg,#d4af37,#f5d76e);border-radius:4px"></div>
            </div>
            <span style="color:#d4af37;font-size:12px;font-weight:700;min-width:32px">{{ $s->proficiency }}%</span>
          </div>
        </td>
        <td>
          <div class="act-btns">
            <a href="{{ route('admin.skills.edit', $s->id) }}" class="act-edit">✏️ Edit</a>
            <form method="POST" action="{{ route('admin.skills.destroy', $s->id) }}" onsubmit="return confirm('Delete karna hai?')">
              @csrf @method('DELETE')
              <button type="submit" class="act-del">🗑️</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="4" class="td-empty">No skills added yet. Add your first skill!</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection

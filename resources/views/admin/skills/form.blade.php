@extends('admin.layout')
@section('title', isset($skill) ? 'Skill Edit Karo' : 'New Skill')
@section('content')

<div class="adm-form-wrap">
    <form method="POST"
        action="{{ isset($skill) ? route('admin.skills.update', $skill->id) : route('admin.skills.store') }}">
        @csrf
        @if(isset($skill)) @method('PUT') @endif

        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Skill Name *</label>
                <input type="text" name="name" class="finput" value="{{ old('name', $skill->name ?? '') }}" required
                    placeholder="PHP Laravel">
            </div>
            <div class="fgroup">
                <label class="flabel">Emoji Icon</label>
                <input type="text" name="icon" class="finput" value="{{ old('icon', $skill->icon ?? '') }}"
                    placeholder="🐘">
            </div>
        </div>

        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Category *</label>
                <select name="category" class="finput fselect" required>
                    <option value="">— Select —</option>
                    @foreach(['Frontend','Backend','Database & Tools','Other'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $skill->category ?? '') == $cat ? 'selected' : '' }}>
                        {{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="fgroup">
                <label class="flabel">Proficiency (0–100) *</label>
                <input type="number" name="proficiency" min="0" max="100" class="finput"
                    value="{{ old('proficiency', $skill->proficiency ?? 70) }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="adm-btn-gold">💾 Save</button>
            <a href="{{ route('admin.skills') }}" class="adm-btn-out">Cancel</a>
        </div>
    </form>
</div>

@endsection
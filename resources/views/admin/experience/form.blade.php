@extends('admin.layout')
@section('title', isset($experience) ? 'Experience Edit Karo' : 'New Experience')
@section('content')
<div class="adm-form-wrap">
  <form method="POST" action="{{ isset($experience) ? route('admin.experience.update', $experience->id) : route('admin.experience.store') }}">
    @csrf
    @if(isset($experience)) @method('PUT') @endif
    <div class="form-row-2">
      <div class="fgroup">
        <label class="flabel">Position / Role *</label>
        <input type="text" name="position" class="finput" value="{{ old('position', $experience->position ?? '') }}" required placeholder="Web Developer Intern">
      </div>
      <div class="fgroup">
        <label class="flabel">Company / Institute *</label>
        <input type="text" name="company" class="finput" value="{{ old('company', $experience->company ?? '') }}" required placeholder="Coding Partner Institute">
      </div>
    </div>
    <div class="form-row-2">
      <div class="fgroup">
        <label class="flabel">Start Date *</label>
        <input type="date" name="start_date" class="finput" value="{{ old('start_date', $experience->start_date?->format('Y-m-d') ?? '') }}" required>
      </div>
      <div class="fgroup">
        <label class="flabel">End Date (khali chodo = Current)</label>
        <input type="date" name="end_date" class="finput" value="{{ old('end_date', $experience->end_date?->format('Y-m-d') ?? '') }}">
      </div>
    </div>
    <div class="fgroup">
      <label class="flabel">Description</label>
      <textarea name="description" class="finput ftextarea" rows="4" placeholder="Kya kiya wahan...">{{ old('description', $experience->description ?? '') }}</textarea>
    </div>
    <div class="form-actions">
      <button type="submit" class="adm-btn-gold">💾 Save</button>
      <a href="{{ route('admin.experience') }}" class="adm-btn-out">Cancel</a>
    </div>
  </form>
</div>
@endsection

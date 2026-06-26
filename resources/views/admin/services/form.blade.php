@extends('admin.layout')
@section('title', isset($service) ? 'Service Edit Karo' : 'New Service')
@section('content')
<div class="adm-form-wrap">
    <form method="POST"
        action="{{ isset($service) ? route('admin.services.update', $service->id) : route('admin.services.store') }}">
        @csrf
        @if(isset($service)) @method('PUT') @endif
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Service Title *</label>
                <input type="text" name="title" class="finput" value="{{ old('title', $service->title ?? '') }}"
                    required placeholder="PHP Laravel Development">
            </div>
            <div class="fgroup">
                <label class="flabel">Icon (emoji)</label>
                <input type="text" name="icon" class="finput" value="{{ old('icon', $service->icon ?? '') }}"
                    placeholder="🐘">
            </div>
        </div>
        <div class="fgroup">
            <label class="flabel">Description *</label>
            <textarea name="description" class="finput ftextarea" rows="3"
                required>{{ old('description', $service->description ?? '') }}</textarea>
        </div>
        <div class="fgroup">
            <label class="flabel">Starting Price (₹)</label>
            <input type="number" name="price" class="finput" value="{{ old('price', $service->price ?? '') }}"
                placeholder="5000">
        </div>
        <div class="form-actions">
            <button type="submit" class="adm-btn-gold">💾 Save</button>
            <a href="{{ route('admin.services') }}" class="adm-btn-out">Cancel</a>
        </div>
    </form>
</div>
@endsection
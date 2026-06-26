@extends('admin.layout')
@section('title', isset($project) ? 'Project Edit Karo' : 'New Project')
@section('content')

<div class="adm-form-wrap">
    <form method="POST"
        action="{{ isset($project) ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}"
        enctype="multipart/form-data">
        @csrf
        @if(isset($project)) @method('PUT') @endif

        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Project Title *</label>
                <input type="text" name="title" class="finput" value="{{ old('title', $project->title ?? '') }}"
                    required placeholder="Wedding Management System">
            </div>
            <div class="fgroup">
                <label class="flabel">Emoji Icon</label>
                <input type="text" name="emoji" class="finput" value="{{ old('emoji', $project->emoji ?? '') }}"
                    placeholder="💍">
            </div>
        </div>

        <div class="fgroup">
            <label class="flabel">Description *</label>
            <textarea name="description" class="finput ftextarea" rows="4" required
                placeholder="Project ki description...">{{ old('description', $project->description ?? '') }}</textarea>
        </div>

        <div class="fgroup">
            <label class="flabel">Tech Stack (comma separated)</label>
            <input type="text" name="tech_stack" class="finput"
                value="{{ old('tech_stack', $project->tech_stack ?? '') }}"
                placeholder="PHP, Laravel, MySQL, Bootstrap">
        </div>

        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Live URL</label>
                <input type="url" name="live_url" class="finput" value="{{ old('live_url', $project->live_url ?? '') }}"
                    placeholder="https://...">
            </div>
            <div class="fgroup">
                <label class="flabel">GitHub URL</label>
                <input type="url" name="github_url" class="finput"
                    value="{{ old('github_url', $project->github_url ?? '') }}" placeholder="https://github.com/...">
            </div>
        </div>

        <div class="fgroup">
            <label class="flabel">Thumbnail Image</label>
            <input type="file" name="thumbnail" class="finput" accept="image/*">
            @if(isset($project->thumbnail))
            <div style="margin-top:8px;font-size:12px;color:rgba(232,224,204,0.4)">Current: {{ $project->thumbnail }}
            </div>
            @endif
        </div>

        <div class="fgroup">
            <label class="fcheck">
                <input type="checkbox" name="featured" value="1"
                    {{ old('featured', $project->featured ?? false) ? 'checked' : '' }}>
                <span>Featured Project (Display on Homepage)</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="adm-btn-gold">💾 Save</button>
            <a href="{{ route('admin.projects') }}" class="adm-btn-out">Cancel</a>
        </div>
    </form>
</div>

@endsection
@extends('admin.layout')
@section('title','Portfolio Settings')
@section('content')

<div class="adm-form-wrap" style="max-width:680px">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="adm-section-title">👤 Personal Info</div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Full Name</label>
                <input type="text" name="name" class="finput"
                    value="{{ old('name', $portfolio->name ?? 'Vivek Kumar') }}">
            </div>
            <div class="fgroup">
                <label class="flabel">Tagline / Role</label>
                <input type="text" name="tagline" class="finput"
                    value="{{ old('tagline', $portfolio->tagline ?? 'Full Stack Developer') }}">
            </div>
        </div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Email</label>
                <input type="email" name="email" class="finput" value="{{ old('email', $portfolio->email ?? '') }}">
            </div>
            <div class="fgroup">
                <label class="flabel">Phone</label>
                <input type="text" name="phone" class="finput" value="{{ old('phone', $portfolio->phone ?? '') }}">
            </div>
        </div>
        <div class="fgroup">
            <label class="flabel">Location</label>
            <input type="text" name="location" class="finput"
                value="{{ old('location', $portfolio->location ?? 'Tohana, Fatehabad, Haryana') }}">
        </div>
        <div class="fgroup">
            <label class="flabel">About Me</label>
            <textarea name="about" class="finput ftextarea"
                rows="4">{{ old('about', $portfolio->about ?? '') }}</textarea>
        </div>
        <div class="fgroup">
            <label class="flabel">Extra About Info</label>
            <textarea name="about_extra" class="finput ftextarea"
                rows="3">{{ old('about_extra', $portfolio->about_extra ?? '') }}</textarea>
        </div>

        <div class="adm-section-title" style="margin-top:28px">🔗 Social Links</div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">GitHub URL</label>
                <input type="url" name="github" class="finput" value="{{ old('github', $portfolio->github ?? '') }}"
                    placeholder="https://github.com/...">
            </div>
            <div class="fgroup">
                <label class="flabel">LinkedIn URL</label>
                <input type="url" name="linkedin" class="finput"
                    value="{{ old('linkedin', $portfolio->linkedin ?? '') }}" placeholder="https://linkedin.com/in/...">
            </div>
        </div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Twitter / X URL</label>
                <input type="url" name="twitter" class="finput" value="{{ old('twitter', $portfolio->twitter ?? '') }}">
            </div>
            <div class="fgroup">
                <label class="flabel">Resume URL</label>
                <input type="url" name="resume_url" class="finput"
                    value="{{ old('resume_url', $portfolio->resume_url ?? '') }}"
                    placeholder="https://drive.google.com/...">
            </div>
        </div>

        <div class="adm-section-title" style="margin-top:28px">🎓 Education</div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">Degree / Qualification</label>
                <input type="text" name="degree" class="finput"
                    value="{{ old('degree', $portfolio->degree ?? '12th Pass') }}">
            </div>
            <div class="fgroup">
                <label class="flabel">Institution</label>
                <input type="text" name="university" class="finput"
                    value="{{ old('university', $portfolio->university ?? '') }}">
            </div>
        </div>
        <div class="fgroup">
            <label class="flabel">Year</label>
            <input type="text" name="graduation_year" class="finput"
                value="{{ old('graduation_year', $portfolio->graduation_year ?? '') }}" placeholder="2022 — 2023">
        </div>

        <div class="adm-section-title" style="margin-top:28px">🖼️ Avatar</div>
        <div class="fgroup">
            <label class="flabel">Upload Profile Photo</label>
            <input type="file" name="avatar" class="finput" accept="image/*">
            @if($portfolio->avatar ?? null)
            <div style="margin-top:8px;font-size:12px;color:rgba(232,224,204,0.4)">Current: {{ $portfolio->avatar }}
            </div>
            @endif
        </div>

        <div class="adm-section-title" style="margin-top:28px">🔒 Change Password</div>
        <div class="form-row-2">
            <div class="fgroup">
                <label class="flabel">New Password</label>
                <input type="password" name="password" class="finput" placeholder="Khali chodo = change nahi hoga">
            </div>
            <div class="fgroup">
                <label class="flabel">Confirm Password</label>
                <input type="password" name="password_confirmation" class="finput" placeholder="••••••••">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="adm-btn-gold">💾 Save Settings</button>
        </div>
    </form>
</div>
@endsection
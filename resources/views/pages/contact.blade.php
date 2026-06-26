@extends('layouts.app')
@section('title', 'Contact')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush

@section('content')

{{-- ══════════ HERO BANNER ══════════ --}}
<div class="contact-hero">
    <div class="contact-hero-eyebrow">
        <div class="ey-line"></div>
        <span>✦ Let's Talk</span>
    </div>
    <h1>Contact <span class="outline-text">Me</span></h1>
</div>

{{-- ══════════ MAIN SECTION ══════════ --}}
<section class="contact-section">
    <div class="contact-grid">

        {{-- ── LEFT: Info Column ── --}}
        <div class="contact-info-col">

            <div class="avail-badge">
                <div class="avail-dot"></div>
                <span class="avail-text">Open to Freelance Work</span>
            </div>

            <h2>Let's <span class="gold-text">Connect!</span></h2>
            <p>Whether you have a project in mind, a job opportunity, or simply want to say hello, feel free to reach
                out. I'll respond within 24 hours.</p>

            {{-- Contact Details --}}
            <div class="info-items">
                <a href="mailto:{{ $portfolio->email ?? 'vivekkantiwal999@gmail.com' }}" class="info-item">
                    <div class="info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $portfolio->email ?? 'vivekkantiwal999@gmail.com' }}</div>
                    </div>
                </a>

                @if($portfolio->phone ?? null)
                <div class="info-item">
                    <div class="info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Phone / WhatsApp</div>
                        <div class="info-value">{{ $portfolio->phone }}</div>
                    </div>
                </div>
                @endif

                <div class="info-item">
                    <div class="info-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Location</div>
                        <div class="info-value">{{ $portfolio->location ?? 'Tohana, Fatehabad, Haryana' }}</div>
                    </div>
                </div>
            </div>

            {{-- Social Buttons --}}
            <div class="social-row">
                @if($portfolio->github ?? null)
                <a href="{{ $portfolio->github }}" target="_blank" class="soc-btn" title="GitHub">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z" />
                    </svg>
                </a>
                @endif
                @if($portfolio->linkedin ?? null)
                <a href="{{ $portfolio->linkedin }}" target="_blank" class="soc-btn" title="LinkedIn">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                </a>
                @endif
                @if($portfolio->twitter ?? null)
                <a href="{{ $portfolio->twitter }}" target="_blank" class="soc-btn" title="Twitter">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                    </svg>
                </a>
                @endif
                @if($portfolio->instagram ?? null)
                <a href="{{ $portfolio->instagram }}" target="_blank" class="soc-btn" title="Instagram">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                    </svg>
                </a>
                @endif
            </div>

            {{-- Availability Card --}}
            <div class="avail-card">
                <div class="avail-card-title">
                    <div class="dot"></div>
                    Currently Available
                </div>
                <p>Available for internships, junior developer roles, and freelance projects. Guaranteed response within
                    24 hours.</p>
            </div>

        </div>

        {{-- ── RIGHT: Form Column ── --}}
        <div class="contact-form-col">

            {{-- Success Flash --}}
            @if(session('success'))
            <div class="flash-success" data-flash>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <div class="flash-success-title">Message Sent Successfully! 🎉</div>
                    <div class="flash-success-msg">I will respond within 24 hours. Thank you for reaching out!</div>
                </div>
            </div>
            @endif

            {{-- Form Card --}}
            <div class="form-card">
                <div class="form-card-title">
                    <span class="gold-star">✦</span> Send Message
                </div>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <div class="form-field">
                            <label>Your Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Vivek Kumar"
                                class="{{ $errors->has('name') ? 'has-error' : '' }}">
                            @error('name')
                            <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-field">
                            <label>Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="aap@email.com" class="{{ $errors->has('email') ? 'has-error' : '' }}">
                            @error('email')
                            <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 XXXXX XXXXX">
                    </div>

                    <div class="form-field">
                        <label>Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                            placeholder="Project Inquiry / Job Opportunity / Just Saying Hi">
                    </div>

                    <div class="form-field">
                        <label>Service / Project Type</label>
                        <select name="budget">
                            <option value="">-- Choose a service --</option>
                            <option value="website" {{ old('budget') == 'website'    ? 'selected' : '' }}>Simple Website
                            </option>
                            <option value="webapp" {{ old('budget') == 'webapp'     ? 'selected' : '' }}>Web Application
                            </option>
                            <option value="ecommerce" {{ old('budget') == 'ecommerce'  ? 'selected' : '' }}>E-Commerce
                                Store</option>
                            <option value="management" {{ old('budget') == 'management' ? 'selected' : '' }}>Management
                                System</option>
                            <option value="api" {{ old('budget') == 'api'        ? 'selected' : '' }}>API / Backend
                            </option>
                            <option value="laravel" {{ old('budget') == 'laravel'    ? 'selected' : '' }}>PHP Laravel
                                Development</option>
                            <option value="django" {{ old('budget') == 'django'     ? 'selected' : '' }}>Python Django
                                Development</option>
                            <option value="other" {{ old('budget') == 'other'      ? 'selected' : '' }}>Other / Not Sure
                            </option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label>Message *</label>
                        <textarea name="message" required
                            placeholder="Tell me about your project, requirements, timeline — or just say hello 🙂...."
                            class="{{ $errors->has('message') ? 'has-error' : '' }}">{{ old('message') }}</textarea>
                        @error('message')
                        <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="send-btn">
                        Message Bhejo
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
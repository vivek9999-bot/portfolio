@extends('layouts.app')
@section('title', 'Home')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')

<!-- ═══════════════ HERO ═══════════════ -->
<div class="hero">
    <!-- LEFT: Text Content -->
    <div class="hl">
        <div class="hero-badge">
            <span class="gdot"></span> Available for Work & Freelance
        </div>

        <h1>
            Hello, I'm<br>
            <span class="gold">Vivek Kumar</span>
        </h1>

        <p class="hero-sub">
            Passionate Full Stack Developer building modern web applications with
            <strong>PHP, Laravel, Python & Django</strong>.
            Completed 6 months of intensive Full Stack Web Development training at Coding Partner Institute, Sirsa, with
            hands-on experience in developing real-world projects.
        </p>

        <div class="hero-btns">
            <a href="{{ route('projects') }}" class="btn-gold">View Projects →</a>
            <a href="{{ route('contact') }}" class="btn-out">Let's Talk</a>
            @if($portfolio->resume_url ?? null)
            <a href="{{ $portfolio->resume_url }}" target="_blank" class="btn-out">⬇ Resume</a>
            @endif
        </div>

        <div class="stats-bar">
            <div class="st">
                <div class="sn">5+</div>
                <div class="sl">Projects</div>
            </div>
            <div class="st">
                <div class="sn">6</div>
                <div class="sl">Months Exp</div>
            </div>
            <div class="st">
                <div class="sn">10+</div>
                <div class="sl">Skills</div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Profile Cards -->
    <div class="hero-right">
        <div class="profile-card">
            <div class="av">
                @if($portfolio->avatar ?? null)
                <img src="{{ asset('storage/' . $portfolio->avatar) }}" alt="Vivek Kumar">
                @else
                👨‍💻
                @endif
            </div>
            <div>
                <div class="avn">Vivek Kumar</div>
                <div class="avr">Full Stack Developer</div>
                <div class="avl"><span class="gdot"></span>Tohana, Fatehabad, Haryana</div>
            </div>
        </div>

        <div class="hc">
            <div class="hci">🐘</div>
            <div>
                <div class="hct">PHP Laravel · Python Django</div>
                <div class="hcs">Backend development mein 6 months intensive training</div>
            </div>
        </div>

        <div class="hc">
            <div class="hci">⚛️</div>
            <div>
                <div class="hct">React.js · Tailwind · Bootstrap</div>
                <div class="hcs">Responsive aur modern frontend UI development</div>
            </div>
        </div>

        <div class="hc">
            <div class="hci">🗄️</div>
            <div>
                <div class="hct">MySQL · REST APIs</div>
                <div class="hcs">Database design aur API integration experience</div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════ TECH STRIP ═══════════════ -->
<div class="tech-strip">
    <span class="tech-label">Tech Stack:</span>
    @foreach(['HTML','CSS','JavaScript','Bootstrap','Tailwind
    CSS','React.js','PHP','Laravel','Python','Django','MySQL','REST APIs','Git','GitHub'] as $tech)
    <span class="tech-pill">{{ $tech }}</span>
    @endforeach
</div>

<!-- ═══════════════ ABOUT PREVIEW ═══════════════ -->
<div class="section">
    <div class="ey">✦ Mere baare mein</div>
    <div class="about-preview">
        <div class="ap-img">
            👨‍💻
            <div class="ap-badge">
                <div class="ap-badge-t">Vivek Kumar</div>
                <div class="ap-badge-s"><span class="gdot"></span>Available for Freelance</div>
            </div>
        </div>
        <div class="ap-right">
            <h2>Fresher Full Stack Developer<br><span class="gold">6 Months Training</span></h2>
            <p class="ap-text">
                I am Vivek Kumar, a Full Stack Web Developer from Tohana, Haryana. I completed 6 months of intensive
                training at Coding Partner Institute, Sirsa, and gained hands-on experience building real-world projects
                using PHP, Laravel, Python, Django, React.js, and MySQL.
            </p>
            <div class="ap-items">
                <div class="ap-item">PHP Laravel Expert</div>
                <div class="ap-item">Python Django Developer</div>
                <div class="ap-item">React.js Frontend Dev</div>
                <div class="ap-item">MySQL Database Design</div>
                <div class="ap-item">REST API Development</div>
                <div class="ap-item">Responsive UI Design</div>
            </div>
            <a href="{{ route('about') }}" class="btn-gold">Learm more →</a>
        </div>
    </div>
</div>

<div class="divider"></div>

<!-- ═══════════════ FEATURED PROJECTS ═══════════════ -->
<div class="section-alt">
    <div class="ey">✦ Featured Work</div>
    <div class="pt" style="margin-bottom:8px">Top Projects</div>
    <div class="pt-sub">I have built 5 real-world projects — these are the 3 most important ones.</div>

    <div class="feat-grid">
        <div class="feat-card">
            <div class="feat-thumb c1">🏋️<span class="done-badge">Complete</span></div>
            <div class="feat-body">
                <div class="feat-n">Gym Management System</div>
                <div class="feat-d">A complete gym management solution featuring member registration, membership
                    tracking, fee management, attendance monitoring, and detailed reporting.</div>
                <div class="feat-tags">
                    <span class="feat-tag">Python</span>
                    <span class="feat-tag">Django</span>
                    <span class="feat-tag">MySQL</span>
                </div>
            </div>
        </div>

        <div class="feat-card">
            <div class="feat-thumb c2">🏫<span class="done-badge">Complete</span></div>
            <div class="feat-body">
                <div class="feat-n">School Management System</div>
                <div class="feat-d">A complete School ERP system for managing students, teachers, attendance, classes,
                    fee collection, and academic records.</div>
                <div class="feat-tags">
                    <span class="feat-tag">PHP</span>
                    <span class="feat-tag">Laravel</span>
                    <span class="feat-tag">MySQL</span>
                </div>
            </div>
        </div>

        <div class="feat-card">
            <div class="feat-thumb c3">💍<span class="done-badge">Complete</span></div>
            <div class="feat-body">
                <div class="feat-n">Wedding Management System</div>
                <div class="feat-d">A complete wedding management platform for managing bookings, events, customers,
                    services, and event planning efficiently.</div>
                <div class="feat-tags">
                    <span class="feat-tag">Python</span>
                    <span class="feat-tag">Django</span>
                    <span class="feat-tag">MySQL</span>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('projects') }}" class="btn-out">View All Projects →</a>
    </div>
</div>

<div class="divider"></div>

<!-- ═══════════════ SERVICES PREVIEW ═══════════════ -->
<div class="section">
    <div class="ey">✦ Services I Offer</div>
    <div class="pt" style="margin-bottom:8px">My Services</div>
    <div class="pt-sub">The best solution for your project — with affordable pricing.</div>

    <div class="svc-mini-grid">
        <div class="svc-mini">
            <div class="svc-mini-ic">💻</div>
            <div class="svc-mini-n">Full Stack Dev</div>
            <div class="svc-mini-p">₹10,000+</div>
        </div>
        <div class="svc-mini">
            <div class="svc-mini-ic">🏫</div>
            <div class="svc-mini-n">School ERP</div>
            <div class="svc-mini-p">₹15,000+</div>
        </div>
        <div class="svc-mini">
            <div class="svc-mini-ic">🐘</div>
            <div class="svc-mini-n">PHP Laravel</div>
            <div class="svc-mini-p">₹8,000+</div>
        </div>
        <div class="svc-mini">
            <div class="svc-mini-ic">🐍</div>
            <div class="svc-mini-n">Python Django</div>
            <div class="svc-mini-p">₹8,000+</div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('services') }}" class="btn-out">View All Services →</a>
    </div>
</div>

<div class="divider"></div>

<!-- ═══════════════ CTA BANNER ═══════════════ -->
<div class="section-alt">
    <div class="cta-banner">
        <h2>Are You Looking for a <span class="gold">Full Stack Developer</span> ?</h2>
        <p>I may be a fresh talent, but I have hands-on experience working on real-world projects. I am committed to delivering your project on time and within budget.</p>
        <div class="cta-banner-btns">
            <a href="{{ route('contact') }}" class="btn-gold">Contact me →</a>
            <a href="{{ route('projects') }}" class="btn-out">View My Projects First</a>
        </div>
    </div>
</div>

@endsection
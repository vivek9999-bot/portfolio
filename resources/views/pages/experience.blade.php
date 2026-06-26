@extends('layouts.app')
@section('title', 'Experience')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/experience.css') }}">
@endpush

@section('content')

<div class="ex-wrap">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="ex-header">
        <div class="ey">✦ My Journey</div>
        <h1>Work <span class="gold">Experience</span></h1>
    </div>

    <div class="section">
        <div class="ex-grid">

            <!-- ═══ LEFT: Timeline + Education ═══ -->
            <div class="ex-left">

                <!-- Professional Timeline -->
                <div class="ex-sec-title"><span class="ex-line"></span>Professional Timeline</div>

                <div class="timeline">
                    <!-- vertical line -->
                    <div class="tl-line"></div>

                    @if($experiences->count())
                    @foreach($experiences as $exp)
                    <div class="tl-item">
                        <div class="tl-dot {{ $exp->end_date === null ? 'tl-dot-active' : '' }}"></div>
                        <div class="tl-card">
                            <div class="tl-top">
                                <span class="tl-date {{ $exp->end_date === null ? 'tl-date-active' : '' }}">
                                    {{ $exp->start_date?->format('M Y') }} —
                                    {{ $exp->end_date?->format('M Y') ?? 'Present' }}
                                </span>
                                @if($exp->end_date === null)
                                <span class="tl-current"><span class="pulse-dot"></span>Current</span>
                                @endif
                            </div>
                            <div class="tl-pos">{{ $exp->position }}</div>
                            <div class="tl-co">{{ $exp->company }}</div>
                            <div class="tl-desc">{{ $exp->description }}</div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    @foreach([
                    ['active'=>true, 'date'=>'Jan 2025 — Present','pos'=>'Freelance Web Developer','co'=>'Self
                    Employed',
                    'desc'=>'Independently developing client websites and web applications. Projects include a Wedding
                    Management System, Gym Management System, School Management System, and E-Commerce Store using PHP,
                    Laravel, Python, and Django.'],

                    ['active'=>false,'date'=>'Jul 2024 — Dec 2024','pos'=>'Full Stack Web Development
                    Trainee','co'=>'Coding Partner Institute, Sirsa',
                    'desc'=>'Completed 6 months of intensive Full Stack Web Development training. Gained hands-on
                    experience with HTML, CSS, Bootstrap, PHP, Laravel, Python, Django, and MySQL. Successfully built
                    and delivered 5 real-world projects.'],
                    ] as $exp)

                    <div class="tl-item">
                        <div class="tl-dot {{ $exp['active'] ? 'tl-dot-active' : '' }}"></div>
                        <div class="tl-card">
                            <div class="tl-top">
                                <span
                                    class="tl-date {{ $exp['active'] ? 'tl-date-active' : '' }}">{{ $exp['date'] }}</span>

                                @if($exp['active'])
                                <span class="tl-current">
                                    <span class="pulse-dot"></span>Current
                                </span>
                                @endif
                            </div>

                            <div class="tl-pos">{{ $exp['pos'] }}</div>
                            <div class="tl-co">{{ $exp['co'] }}</div>
                            <div class="tl-desc">{{ $exp['desc'] }}</div>
                        </div>
                    </div>

                    @endforeach
                    @endif
                </div>

                <!-- Education -->
                <div class="ex-sec-title" style="margin-top:40px"><span class="ex-line"></span>Education</div>
                <div class="edu-card">
                    <div class="edu-top">
                        <div>
                            <div class="edu-deg">{{ $portfolio->degree ?? '12th Pass — Science (PCM)' }}</div>
                            <div class="edu-uni">{{ $portfolio->university ?? 'Govt. Sr. Secondary School, Tohana' }}
                            </div>
                        </div>
                        <span class="edu-year">{{ $portfolio->graduation_year ?? '2022 — 2023' }}</span>
                    </div>
                    <div class="edu-desc">Completed 12th grade in the Arts stream. After that, I completed 6 months of
                        intensive Full Stack Web Development training at Coding Partner Institute, Sirsa.</div>
                </div>

            </div>

            <!-- ═══ RIGHT: Tech Snapshot + CTA ═══ -->
            <div class="ex-right">

                <div class="ex-sec-title"><span class="ex-line"></span>Tech Snapshot</div>

                <div class="snap-list">
                    @foreach([
                    ['name'=>'HTML / CSS', 'pct'=>85,'level'=>'Confident'],
                    ['name'=>'Bootstrap', 'pct'=>80,'level'=>'Confident'],
                    ['name'=>'PHP', 'pct'=>75,'level'=>'Good'],
                    ['name'=>'Laravel', 'pct'=>70,'level'=>'Good'],
                    ['name'=>'Python', 'pct'=>70,'level'=>'Good'],
                    ['name'=>'Django', 'pct'=>65,'level'=>'Learning'],
                    ['name'=>'MySQL', 'pct'=>75,'level'=>'Good'],
                    ['name'=>'JavaScript', 'pct'=>65,'level'=>'Learning'],
                    ] as $s)
                    <div class="snap-item">
                        <div class="snap-top">
                            <span class="snap-name">{{ $s['name'] }}</span>
                            <span class="snap-badge snap-{{ strtolower($s['level']) }}">{{ $s['level'] }}</span>
                        </div>
                        <div class="snap-bar-bg">
                            <div class="snap-bar" data-width="{{ $s['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Open to work CTA -->
                <div class="cta-box">
                    <div class="cta-status"><span class="pulse-dot"></span>Open to Opportunities</div>
                    <div class="cta-sub">Open to internship opportunities, junior developer positions, and freelance projects. 🚀</div>
                    <a href="{{ route('contact') }}" class="cta-btn">Contact Me →</a>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
const bars = document.querySelectorAll('.snap-bar');
const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.style.width = e.target.dataset.width;
            obs.unobserve(e.target);
        }
    });
}, {
    threshold: 0.2
});
bars.forEach(b => obs.observe(b));
</script>

@endsection
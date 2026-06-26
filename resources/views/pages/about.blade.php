@extends('layouts.app')
@section('title', 'About')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')

<div class="ab-wrap">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="ab-header">
        <div class="ey">✦ Get to Know Me</div>
        <h1>About <span class="gold">Me</span></h1>
    </div>

    <!-- ═══ MAIN GRID ═══ -->
    <div class="section">
        <div class="about-grid">

            <!-- LEFT: Profile Card (sticky) -->
            <div>
                <div class="av-box">
                    <div class="av-big">
                        @if($portfolio->avatar ?? null)
                        <img src="{{ asset('storage/' . $portfolio->avatar) }}" alt="Vivek Kumar">
                        @else
                        👨‍💻
                        @endif
                    </div>
                    <div class="av-name">Vivek Kumar</div>
                    <div class="av-role2">Full Stack Developer</div>

                    <div class="irow"><span class="il">Sheher</span><span class="iv">Tohana, Fatehabad</span></div>
                    <div class="irow"><span class="il">State</span><span class="iv">Haryana</span></div>
                    <div class="irow"><span class="il">Education</span><span class="iv">12th Pass</span></div>
                    <div class="irow"><span class="il">Training</span><span class="iv">6 Months</span></div>
                    <div class="irow"><span class="il">Status</span><span class="iv iv-green">Fresher ✓</span></div>
                    <div class="irow"><span class="il">Freelance</span><span class="iv iv-green">Available ✓</span>
                    </div>
                    <div class="irow"><span class="il">Phone</span><span
                            class="iv">{{ $portfolio->phone ?? '9992632446' }}</span></div>
                    <div class="irow"><span class="il">Email</span><span class="iv iv-gold"
                            style="font-size:10px">{{ $portfolio->email ?? 'vivekkantiwal999@gmail.com' }}</span></div>

                    @if($portfolio->resume_url ?? null)
                    <a href="{{ $portfolio->resume_url }}" target="_blank" class="dl-btn">📄 CV Download karo</a>
                    @else
                    <button class="dl-btn">📄 CV Download karo</button>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Bio + Skills + Facts -->
            <div>
                <p class="bio">
                    {{ $portfolio->about ?? 'I am Vivek Kumar, a passionate Full Stack Developer from Tohana, Fatehabad, Haryana. I have a strong passion for web development and enjoy creating modern, responsive, and user-friendly web applications.' }}
                </p>

                <p class="bio">
                    I completed 6 months of intensive Full Stack Web Development training at Coding Partner Institute,
                    Sirsa. During this training, I gained hands-on experience with PHP, Laravel, Python, Django,
                    React.js, MySQL, and REST APIs, successfully building and delivering 5 real-world projects.
                </p>

                <p class="bio">
                    Although I am a fresher, I have practical experience working on real-world projects. I am committed
                    to delivering high-quality solutions and always focus on understanding client requirements to
                    achieve the best results.
                </p>

                <!-- Tech Interests -->
                <div class="sh">✦ Tech Interests</div>
                <div class="chips">
                    @foreach(['🐘 PHP Laravel','🐍 Python Django','⚛️ React.js','🎨 UI/UX Design','🗄️ MySQL','🔗 REST
                    APIs','🌐 Web Apps','📱 Responsive Design'] as $chip)
                    <span class="chip">{{ $chip }}</span>
                    @endforeach
                </div>

                <!-- Quick Facts -->
                <div class="sh">✦ Quick Facts</div>
                <div class="facts-grid">
                    <div class="fc">
                        <div class="fn">5+</div>
                        <div class="fl">Projects</div>
                    </div>
                    <div class="fc">
                        <div class="fn">6M</div>
                        <div class="fl">Training</div>
                    </div>
                    <div class="fc">
                        <div class="fn">12+</div>
                        <div class="fl">Technologies</div>
                    </div>
                    <div class="fc">
                        <div class="fn">10+</div>
                        <div class="fl">Services</div>
                    </div>
                </div>

                <!-- What I Bring -->
                <div class="sh" style="margin-top:32px">✦ What I Bring</div>
                <div class="bring-grid">
                    @foreach([
                    ['⚡','Quick Learner','I quickly learn new technologies and adapt to project requirements to deliver
                    effective solutions.'],
                    ['🧹','Clean Code','I write clean, readable, and maintainable code while following industry best
                    practices.'],
                    ['📱','Responsive Design','Every project is fully responsive and optimized for mobile, tablet, and
                    desktop devices.'],
                    ['🤝','Team Player','I work effectively in teams and maintain strong communication throughout the
                    development process.'],
                    ] as $item)

                    <div class="bring-card">
                        <span class="bring-ic">{{ $item[0] }}</span>
                        <div class="bring-t">{{ $item[1] }}</div>
                        <div class="bring-d">{{ $item[2] }}</div>
                    </div>

                    @endforeach
                </div>

                <!-- CTA Buttons -->
                <div class="ab-btns">
                    <a href="{{ route('contact') }}" class="btn-gold">Hire Me →</a>
                    <a href="{{ route('projects') }}" class="btn-out">View Projects</a>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection
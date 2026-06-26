@extends('layouts.app')
@section('title', 'Services')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/services.css') }}">
@endpush

@section('content')

<div class="sv-wrap">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="sv-header">
        <div class="ey">✦ What I Offer</div>
        <h1>My <span class="gold">Services</span></h1>
    </div>

    <div class="section">

        <!-- ═══ SERVICES GRID ═══ -->
        <div class="sv-grid">
            @if($services->count())
            @foreach($services as $service)
            <div class="sv-card">
                <div class="sv-glow"></div>
                <div class="sv-ic">{{ $service->icon ?? '⚡' }}</div>
                <div class="sv-title">{{ $service->title }}</div>
                <div class="sv-desc">{{ $service->description }}</div>
                @if($service->price)
                <div class="sv-price">From ₹{{ number_format($service->price) }}</div>
                @endif
                <a href="{{ route('contact') }}" class="sv-btn">Get Started →</a>
            </div>
            @endforeach
            @else
            @foreach([
            ['icon'=>'🌐','title'=>'Website Development', 'desc'=>'Responsive websites using HTML5, CSS3, Bootstrap and
            JavaScript. Clean, fast and mobile-first.', 'price'=>'2,500'],

            ['icon'=>'🐘','title'=>'PHP / Laravel Apps', 'desc'=>'Custom web applications and APIs built using PHP and
            Laravel framework.', 'price'=>'5,000'],

            ['icon'=>'🐍','title'=>'Python / Django Apps', 'desc'=>'Backend web development using Python and Django with
            clean MVC architecture.', 'price'=>'5,000'],

            ['icon'=>'🗄️','title'=>'MySQL Database Design', 'desc'=>'Efficient relational database schemas, query
            optimization and database management.', 'price'=>'2,000'],

            ['icon'=>'📱','title'=>'Responsive UI Design', 'desc'=>'Bootstrap-based responsive layouts optimized for
            mobile, tablet and desktop devices.', 'price'=>'1,500'],

            ['icon'=>'🔧','title'=>'Bug Fixing & Support', 'desc'=>'Debugging, issue fixing and ongoing maintenance for
            existing web projects.', 'price'=>'500'],
            ] as $s)
            <div class="sv-card">
                <div class="sv-glow"></div>
                <div class="sv-ic">{{ $s['icon'] }}</div>
                <div class="sv-title">{{ $s['title'] }}</div>
                <div class="sv-desc">{{ $s['desc'] }}</div>
                <div class="sv-price">From ₹{{ $s['price'] }}</div>
                <a href="{{ route('contact') }}" class="sv-btn">Get Started →</a>
            </div>
            @endforeach
            @endif
        </div>

        <!-- ═══ HOW I WORK ═══ -->
        <div class="process-wrap">
            <div class="process-heading">
                <span class="ph-line"></span>
                How I <span class="gold">Work</span>
                <span class="ph-line"></span>
            </div>

            <div class="process-grid">
                @foreach([
                ['n'=>'01','title'=>'Requirement Analysis','desc'=>'I carefully analyze your project goals, features,
                and target audience to understand the requirements.'],
                ['n'=>'02','title'=>'Design & Planning','desc'=>'I create wireframes, database structures, and a clear
                development roadmap before starting development.'],
                ['n'=>'03','title'=>'Development','desc'=>'I write clean, well-tested code and provide regular progress
                updates throughout the project.'],
                ['n'=>'04','title'=>'Delivery & Support','desc'=>'I deploy the project and provide post-launch support,
                maintenance, and bug fixes.'],
                ] as $step)

                <div class="process-card">
                    <span class="process-bg-n">{{ $step['n'] }}</span>
                    <span class="process-n">{{ $step['n'] }}</span>
                    <div class="process-title">{{ $step['title'] }}</div>
                    <div class="process-desc">{{ $step['desc'] }}</div>
                </div>

                @endforeach
            </div>
        </div>

    </div>
</div>

@endsection
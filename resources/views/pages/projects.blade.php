@extends('layouts.app')
@section('title', 'Projects')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/project.css') }}">
@endpush

@section('content')

<div class="pj-wrap">

    <!-- ═══ PAGE HEADER ═══ -->
    <div class="pj-header">
        <div class="ey">✦ What I've Built</div>
        <h1>My <span class="gold">Projects</span></h1>
    </div>

    <div class="section">

        @if($projects->count())
        @php $featured = $projects->where('featured', true); $others = $projects->where('featured', false); @endphp

        @if($featured->count())
        <div class="pj-section-title"><span class="pj-line"></span>Featured Projects</div>
        <div class="feat-grid">
            @foreach($featured as $project)
            <div class="feat-card">
                <div class="feat-thumb" style="background: linear-gradient(135deg,#1a1200,#2a1e00)">
                    <span class="feat-emoji">{{ $project->emoji ?? '🗂️' }}</span>
                    <span class="feat-badge">Featured</span>
                </div>
                <div class="feat-body">
                    <div class="feat-tags">
                        @foreach(array_slice(explode(',', $project->tech_stack ?? ''), 0, 4) as $t)
                        <span class="ftag">{{ trim($t) }}</span>
                        @endforeach
                    </div>
                    <div class="feat-title">{{ $project->title }}</div>
                    <div class="feat-desc">{{ $project->description }}</div>
                    <div class="feat-links">
                        <a href="{{ $project->live_url ?? '#' }}" target="_blank" class="flink-live">↗ Live Demo</a>
                        <a href="{{ $project->github_url ?? '#' }}" target="_blank" class="flink-gh">GitHub ↗</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @if($others->count())
        <div class="pj-section-title" style="margin-top:40px"><span class="pj-line pj-line-dim"></span><span
                style="color:rgba(232,224,204,0.4)">More Projects</span></div>
        <div class="other-grid">
            @foreach($others as $project)
            <div class="other-card">
                <div class="other-top">
                    <span class="other-emoji">{{ $project->emoji ?? '🗂️' }}</span>
                    <div>
                        <div class="other-title">{{ $project->title }}</div>
                        <div class="other-tags">
                            @foreach(array_slice(explode(',', $project->tech_stack ?? ''), 0, 3) as $t)
                            <span class="otag">{{ trim($t) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="other-desc">{{ $project->description }}</div>
                <div class="other-links">
                    <a href="{{ $project->live_url ?? '#' }}" class="flink-live">Live ↗</a>
                    <a href="{{ $project->github_url ?? '#' }}" class="flink-gh">GitHub ↗</a>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        @else
        @php
        $projects_default = [
        [
        'title' => 'Wedding Management System',
        'emoji' => '💍',
        'featured' => true,
        'desc' => 'A complete wedding management web application for managing venues, guest lists, invitations, vendor
        bookings, and event schedules in one place.',
        'tech' => 'PHP,MySQL,Bootstrap,CSS3,JavaScript',
        'live' => '#',
        'github' => '#'
        ],
        [
        'title' => 'Gym Management System',
        'emoji' => '💪',
        'featured' => true,
        'desc' => 'A full gym management system with member registration, subscription plans, attendance tracking,
        trainer assignments, and monthly billing.',
        'tech' => 'Laravel,PHP,MySQL,Bootstrap,JavaScript',
        'live' => '#',
        'github' => '#'
        ],
        [
        'title' => 'School Management System',
        'emoji' => '🎓',
        'featured' => true,
        'desc' => 'A complete school ERP featuring student enrollment, attendance management, fee tracking, result
        management, and a teacher dashboard. Built with Python Django.',
        'tech' => 'Python,Django,MySQL,Bootstrap,HTML5',
        'live' => '#',
        'github' => '#'
        ],
        [
        'title' => 'Personal Portfolio',
        'emoji' => '🗂️',
        'featured' => false,
        'desc' => 'A developer portfolio built with Laravel, Blade Templates, and Tailwind CSS, showcasing projects,
        skills, and a contact form.',
        'tech' => 'Laravel,Blade,Tailwind CSS,MySQL',
        'live' => '#',
        'github' => '#'
        ],
        [
        'title' => 'E-Commerce Store',
        'emoji' => '🛒',
        'featured' => false,
        'desc' => 'A responsive online shopping platform with a product catalog, shopping cart, order management, and an
        admin panel. Built using PHP and MySQL.',
        'tech' => 'PHP,MySQL,Bootstrap,JavaScript,CSS3',
        'live' => '#',
        'github' => '#'
        ],
        ];

        $featured_d = array_filter($projects_default, fn($p) => $p['featured']);
        $others_d = array_filter($projects_default, fn($p) => !$p['featured']);
        @endphp
        <!-- Featured -->
        <div class="pj-section-title"><span class="pj-line"></span>Featured Projects</div>
        <div class="feat-grid">
            @foreach($featured_d as $p)
            <div class="feat-card">
                <div class="feat-thumb">
                    <span class="feat-emoji">{{ $p['emoji'] }}</span>
                    <span class="feat-badge">Featured</span>
                </div>
                <div class="feat-body">
                    <div class="feat-tags">
                        @foreach(array_slice(explode(',', $p['tech']), 0, 4) as $t)
                        <span class="ftag">{{ trim($t) }}</span>
                        @endforeach
                    </div>
                    <div class="feat-title">{{ $p['title'] }}</div>
                    <div class="feat-desc">{{ $p['desc'] }}</div>
                    <div class="feat-links">
                        <a href="{{ $p['live'] }}" class="flink-live">↗ Live Demo</a>
                        <a href="{{ $p['github'] }}" class="flink-gh">GitHub ↗</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- More Projects -->
        <div class="pj-section-title" style="margin-top:44px">
            <span class="pj-line pj-line-dim"></span>
            <span style="color:rgba(232,224,204,0.4)">More Projects</span>
        </div>
        <div class="other-grid">
            @foreach($others_d as $p)
            <div class="other-card">
                <div class="other-top">
                    <span class="other-emoji">{{ $p['emoji'] }}</span>
                    <div>
                        <div class="other-title">{{ $p['title'] }}</div>
                        <div class="other-tags">
                            @foreach(array_slice(explode(',', $p['tech']), 0, 3) as $t)
                            <span class="otag">{{ trim($t) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="other-desc">{{ $p['desc'] }}</div>
                <div class="other-links">
                    <a href="{{ $p['live'] }}" class="flink-live">Live ↗</a>
                    <a href="{{ $p['github'] }}" class="flink-gh">GitHub ↗</a>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>

@endsection
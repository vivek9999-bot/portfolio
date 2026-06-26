<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio') — {{ $portfolio->name ?? 'Developer' }}</title>
    <meta name="description" content="@yield('meta_desc', $portfolio->tagline ?? 'Full Stack Developer Portfolio')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/nav_footer.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @stack('styles')
</head>

<body>

    <!-- ░░░░░ NAVBAR ░░░░░ -->
    <nav class="nav">
        <a href="{{ route('home') }}" class="logo">VIVEK.DEV</a>

        <!-- Desktop Nav -->
        <div class="nl">
            @foreach([
            ['home', 'Home'],
            ['about', 'About'],
            ['skills', 'Skills'],
            ['projects', 'Projects'],
            ['services', 'Services'],
            ['experience', 'Experience'],
            ['contact', 'Contact'],
            ] as [$route, $label])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'active' : '' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <!-- Hire Me CTA -->
        <a href="{{ route('contact') }}" class="nav-cta">Hire Me</a>

        <!-- Mobile Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu">
        @foreach([
        ['home', 'Home'],
        ['about', 'About'],
        ['skills', 'Skills'],
        ['projects', 'Projects'],
        ['services', 'Services'],
        ['experience', 'Experience'],
        ['contact', 'Contact'],
        ] as [$route, $label])
        <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'active' : '' }}">
            {{ $label }}
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="opacity:0.35">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
        @endforeach
        <a href="{{ route('contact') }}" class="mob-cta">Hire Me →</a>
    </div>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- ░░░░░ FOOTER ░░░░░ -->
    <footer>
        <div class="footer-grid">

            <!-- Brand -->
            <div>
                <a href="{{ route('home') }}" class="footer-logo">VIVEK.DEV</a>
                <p class="footer-desc">
                    I am Vivek Kumar, a passionate Full Stack Developer from Tohana, Haryana. With hands-on experience in PHP, Laravel, Python, Django, and React.js, I am ready to build modern and reliable web solutions for your business. 🚀
                </p>
                <div class="footer-soc">
                    @if($portfolio->github ?? null)
                    <a href="{{ $portfolio->github }}" target="_blank" class="fsoc" title="GitHub">🐙</a>
                    @endif
                    @if($portfolio->linkedin ?? null)
                    <a href="{{ $portfolio->linkedin }}" target="_blank" class="fsoc" title="LinkedIn">💼</a>
                    @endif
                    @if($portfolio->twitter ?? null)
                    <a href="{{ $portfolio->twitter }}" target="_blank" class="fsoc" title="Twitter">🐦</a>
                    @endif
                    <a href="mailto:{{ $portfolio->email ?? 'vivekkantiwal999@gmail.com' }}" class="fsoc"
                        title="Email">📧</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    @foreach([
                    ['home','Home'],
                    ['about','About Me'],
                    ['skills','My Skills'],
                    ['projects','Projects'],
                    ['experience','Experience'],
                    ] as [$route, $label])
                    <li><a href="{{ route($route) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Services -->
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="{{ route('services') }}">Full Stack Dev</a></li>
                    <li><a href="{{ route('services') }}">PHP Laravel</a></li>
                    <li><a href="{{ route('services') }}">Python Django</a></li>
                    <li><a href="{{ route('services') }}">School ERP</a></li>
                    <li><a href="{{ route('services') }}">Bug Fixing</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:vivekkantiwal999@gmail.com">vivekkantiwal999@gmail.com</a></li>
                    <li><a href="tel:+919992632446">+91 9992632446</a></li>
                    <li><a>Tohana, Fatehabad</a></li>
                    <li><a>Haryana, India</a></li>
                    <li><a href="{{ route('contact') }}" style="color:#d4af37;font-weight:600">→ Message Bhejo</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-copy">© {{ date('Y') }} <span>Vivek Kumar</span>. All rights reserved.</div>
            <div class="footer-links">
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="footer-made">Made with <span>✦</span> by Vivek Kumar</div>
        </div>
    </footer>

    <!-- Hamburger JS -->
    <script>
    const btn = document.getElementById('hamburger');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
    });
    </script>

</body>

</html>
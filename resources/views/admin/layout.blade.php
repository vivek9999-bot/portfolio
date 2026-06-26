<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Dashboard') — Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

    <div class="adm-wrap">

        <!-- ═══ SIDEBAR ═══ -->
        <aside class="sidebar" id="sidebar">
            <div class="sb-logo">
                <span class="sb-logo-text">VIVEK.DEV</span>
                <span class="sb-logo-sub">Admin Panel</span>
            </div>

            <nav class="sb-nav">
                <div class="sb-group-label">Main</div>
                <a href="{{ route('admin.dashboard') }}"
                    class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="sb-ic">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.projects') }}"
                    class="sb-link {{ request()->routeIs('admin.projects*') ? 'active' : '' }}">
                    <span class="sb-ic">🗂️</span> Projects
                </a>
                <a href="{{ route('admin.skills') }}"
                    class="sb-link {{ request()->routeIs('admin.skills*') ? 'active' : '' }}">
                    <span class="sb-ic">⚡</span> Skills
                </a>
                <a href="{{ route('admin.services') }}"
                    class="sb-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                    <span class="sb-ic">🛠️</span> Services
                </a>
                <a href="{{ route('admin.experience') }}"
                    class="sb-link {{ request()->routeIs('admin.experience*') ? 'active' : '' }}">
                    <span class="sb-ic">💼</span> Experience
                </a>

                <div class="sb-group-label" style="margin-top:16px">Inbox & Settings</div>
                <a href="{{ route('admin.messages') }}"
                    class="sb-link {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                    <span class="sb-ic">✉️</span> Messages
                    @php $unread = \App\Models\ContactMessage::whereNull('read_at')->count() ?? 0; @endphp @if($unread >
                    0)<span class="sb-badge">{{ $unread }}</span>@endif
                </a>
                <a href="{{ route('admin.settings') }}"
                    class="sb-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                    <span class="sb-ic">⚙️</span> Settings
                </a>

                <div class="sb-divider"></div>
                <a href="{{ route('home') }}" target="_blank" class="sb-link">
                    <span class="sb-ic">🌐</span> Site Dekho
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sb-link sb-logout">
                        <span class="sb-ic">🚪</span> Logout
                    </button>
                </form>
            </nav>

            <div class="sb-user">
                <div class="sb-av">VK</div>
                <div>
                    <div class="sb-uname">Vivek Kumar</div>
                    <div class="sb-urole">Administrator</div>
                </div>
            </div>
        </aside>

        <!-- ═══ MAIN CONTENT ═══ -->
        <div class="adm-main">
            <!-- Topbar -->
            <div class="adm-topbar">
                <button class="mob-toggle" id="mob-toggle">☰</button>
                <div class="adm-page-title">@yield('title','Dashboard')</div>
                <div class="adm-topbar-right">
                    <span class="adm-date">{{ now()->format('d M Y') }}</span>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
            <div class="flash flash-ok">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="flash flash-err">❌ {{ session('error') }}</div>
            @endif

            <!-- Page Content -->
            <div class="adm-content">
                @yield('content')
            </div>
        </div>

    </div>

    <script>
    const tog = document.getElementById('mob-toggle');
    const sb = document.getElementById('sidebar');
    if (tog) tog.addEventListener('click', () => sb.classList.toggle('open'));
    </script>
</body>

</html>
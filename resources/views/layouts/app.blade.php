<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TeamBoard')</title>
    <link rel="stylesheet" href="{{ asset('css/teamboard.css') }}">
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>

    @auth
    <div class="shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand">📌 TeamBoard</div>
            <nav aria-label="Main navigation">
                <p class="nav-label">Menu</p>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
                <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.index', 'announcements.show') ? 'active' : '' }}">📢 Announcements</a>
                <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">👥 Staff Directory</a>
                <a href="{{ route('documents.index') }}" class="{{ request()->routeIs('documents.index') ? 'active' : '' }}">📄 Documents</a>
                <a href="{{ route('documents.create') }}" class="{{ request()->routeIs('documents.create') ? 'active' : '' }}">⬆️ Upload Document</a>

                @if (auth()->user()->isAdmin())
                    <p class="nav-label">Admin</p>
                    <a href="{{ route('announcements.create') }}" class="{{ request()->routeIs('announcements.create') ? 'active' : '' }}">✏️ New Announcement</a>
                @endif
            </nav>
            <div class="sidebar-user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->role }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <button type="button" id="menuBtn" aria-label="Toggle menu">☰</button>
                <span>{{ now()->format('l, d F Y') }}</span>
            </header>
            <main id="content">
                @if (session('success'))
                    <p class="success" role="status">{{ session('success') }}</p>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        document.getElementById('menuBtn').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>
    @else
    <main id="content" class="auth-wrap">
        <div class="auth-brand">📌 TeamBoard</div>
        @yield('content')
    </main>
    @endauth
</body>
</html>

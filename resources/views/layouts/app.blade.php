<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TeamBoard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/teamboard.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>try { var t = localStorage.getItem('tb-theme'); if (t) { document.documentElement.setAttribute('data-theme', t); } } catch (e) {}</script>
    <script src="{{ asset('js/teamboard.js') }}" defer></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>

    @auth
    <div class="shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand"><i data-lucide="layout-grid"></i> TeamBoard</div>
            <nav aria-label="Main navigation">
                <p class="nav-label">Menu</p>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i> Dashboard</a>
                <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.index', 'announcements.show') ? 'active' : '' }}"><i data-lucide="megaphone"></i> Announcements @php $unread = auth()->user()->unreadAnnouncementsCount(); @endphp @if ($unread > 0)<span class="badge-count">{{ $unread }}</span>@endif</a>
                <a href="{{ route('calendar.index') }}" class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}"><i data-lucide="calendar-days"></i> Calendar @php $upcomingCount = auth()->user()->upcomingEventsCount(); @endphp @if ($upcomingCount > 0)<span class="badge-count">{{ $upcomingCount }}</span>@endif</a>
                <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}"><i data-lucide="users"></i> Staff Directory</a>
                <a href="{{ route('documents.index') }}" class="{{ request()->routeIs('documents.index') ? 'active' : '' }}"><i data-lucide="file-text"></i> Documents</a>
                <a href="{{ route('documents.create') }}" class="{{ request()->routeIs('documents.create') ? 'active' : '' }}"><i data-lucide="upload"></i> Upload Document</a>

                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"><i data-lucide="user-round"></i> My Profile</a>

                @if (auth()->user()->isAdmin())
                    <p class="nav-label">Admin</p>
                    <a href="{{ route('announcements.create') }}" class="{{ request()->routeIs('announcements.create') ? 'active' : '' }}"><i data-lucide="square-pen"></i> New Announcement</a>
                    <a href="{{ route('admin.staff.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}"><i data-lucide="shield-check"></i> Manage Staff</a>
                    <a href="{{ route('admin.activity.index') }}" class="{{ request()->routeIs('admin.activity.*') ? 'active' : '' }}"><i data-lucide="activity"></i> Activity Log</a>
                    <a href="{{ route('admin.export.staff') }}"><i data-lucide="download"></i> Export Staff CSV</a>
                @endif
            </nav>
            <div class="sidebar-user">
                @include('partials.avatar', ['user' => auth()->user(), 'class' => 'avatar'])
                <div class="user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->role }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i data-lucide="log-out"></i> Logout</button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <button type="button" class="menu-btn" id="menuBtn" aria-label="Toggle menu"><i data-lucide="menu"></i></button>
                <i data-lucide="calendar"></i>
                <span>{{ now()->format('l, d F Y') }}</span>
                <button type="button" id="themeBtn" class="theme-btn" aria-label="Switch between light and dark theme"><i data-lucide="sun-moon"></i></button>
                <button type="button" class="qs-trigger" id="qsTrigger" aria-label="Open quick search"><i data-lucide="search"></i> <span>Search</span> <kbd>Ctrl K</kbd></button>
                @include('partials.bell')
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
        <div class="auth-brand"><i data-lucide="layout-grid"></i> TeamBoard</div>
        @yield('content')
    </main>
    @endauth

    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>
    <script src="{{ asset('js/sidebar.js') }}"></script>
    @auth
    @include('partials.quick-search')
    @endauth
</body>
</html>

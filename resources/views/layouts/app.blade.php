<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TeamBoard')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #1a1a1a; }
        header { background: #1f3a5f; color: #fff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; margin-right: 16px; }
        main { max-width: 900px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; padding: 16px; margin-bottom: 16px; border-radius: 6px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 8px 16px; background: #1f3a5f; color: #fff; border: 0; cursor: pointer; }
        .error { color: #b00020; }
        .success { color: #1b5e20; }
        .skip { position: absolute; left: -999px; }
        .skip:focus { left: 8px; top: 8px; background: #fff; color: #000; padding: 4px; }
    </style>
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>
    <header>
        <nav aria-label="Main navigation">
            <strong>TeamBoard</strong>
            @auth
                <a href="{{ route('announcements.index') }}">Announcements</a>
                <a href="{{ route('staff.index') }}">Staff Directory</a>
                <a href="{{ route('documents.index') }}">Documents</a>
            @endauth
        </nav>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <span>{{ auth()->user()->name }}</span>
                <button type="submit">Logout</button>
            </form>
        @endauth
    </header>
    <main id="content">
        @if (session('success'))
            <p class="success" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>

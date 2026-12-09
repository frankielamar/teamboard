<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TeamBoard - Your company, in one place</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/teamboard.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="fit-hero" style="--hero: url('{{ asset('images/hero-small.jpg') }}');">
        <header class="land-nav">
            <div class="brand"><i data-lucide="layout-grid"></i> TeamBoard</div>
            <a class="btn" href="{{ route('login') }}" style="margin-top:0;"><i data-lucide="log-in"></i> Staff login</a>
        </header>

        <div class="fit-body">
            <div>
                <h1>Unlock Your <span class="hl">Team's</span> Full Potential</h1>
                <p>One secure place for company news, your staff directory and shared documents. Stay informed and find anyone in seconds.</p>
                <div class="btn-row">
                    <a class="btn" href="{{ route('login') }}"><i data-lucide="arrow-right"></i> Get started</a>
                    <a class="btn btn-ghost" href="#features">See features</a>
                </div>
                <div class="proof">
                    <div class="avatars"><span>A</span><span>B</span><span>C</span><span>D</span></div>
                    <div><strong>{{ \App\Models\User::count() }} staff</strong><small>on TeamBoard</small></div>
                </div>
            </div>
            <div class="glass-stack">
                <div class="glass"><i data-lucide="megaphone"></i><div><strong>Announcements</strong><span>Company news, posted by admins and read by everyone.</span></div></div>
                <div class="glass"><i data-lucide="users"></i><div><strong>Staff directory</strong><span>Search colleagues by name, department or position.</span></div></div>
                <div class="glass"><i data-lucide="folder-up"></i><div><strong>Shared documents</strong><span>Upload and download files securely.</span></div></div>
            </div>
        </div>
    </div>

    <main>
        <section class="trusted" aria-label="Example partner teams">
            <p>Used by teams at (example names)</p>
            <div class="marquee"><div class="marquee-track"><span>Apex Labs</span><span>Northwind Group</span><span>Bluepeak</span><span>Kora Systems</span><span>Summit Works</span><span>Lumen Co</span><span>Vertex Hub</span><span>Orbit Digital</span><span>Apex Labs</span><span>Northwind Group</span><span>Bluepeak</span><span>Kora Systems</span><span>Summit Works</span><span>Lumen Co</span><span>Vertex Hub</span><span>Orbit Digital</span></div></div>
        </section>
        <section class="land-section" id="features">
            <h2>Why <span class="hl">TeamBoard</span>?</h2>
            <p>Everything your staff need, without the clutter.</p>
            <div class="feature-grid">
                <div class="feature"><span class="badge">01</span><h3>Stay informed</h3><p>Important notices are posted once and everyone sees them.</p></div>
                <div class="feature"><span class="badge">02</span><h3>Find anyone fast</h3><p>A searchable directory with department, position and contact details.</p></div>
                <div class="feature"><span class="badge">03</span><h3>Share files safely</h3><p>Uploads are validated and stored privately behind login.</p></div>
                <div class="feature"><span class="badge">04</span><h3>Built secure</h3><p>CSRF protection, hashed passwords, role-based access and login rate limiting.</p></div>
            </div>
        </section>

        <section class="cta">
            <h2>Ready to <span class="hl">get started</span>?</h2>
            <p>Sign in with your staff account to see the latest news and your team.</p>
            <a class="btn" href="{{ route('login') }}"><i data-lucide="log-in"></i> Staff login</a>
        </section>
    </main>

    <footer class="land-foot">
        <span>TeamBoard, internal announcement system</span>
        <span>Built with Laravel</span>
    </footer>

    <script>if (window.lucide) { lucide.createIcons(); }</script>
</body>
</html>

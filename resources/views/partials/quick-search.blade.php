<div class="qs-overlay" id="qsOverlay" data-url="{{ route('search') }}" hidden>
    <div class="qs-box" role="dialog" aria-modal="true" aria-label="Quick search">
        <input type="text" id="qsInput" class="qs-input" placeholder="Search staff, announcements and documents..." autocomplete="off" aria-label="Search">
        <div class="qs-results" id="qsResults"></div>
        <p class="sr-only" id="qsStatus" aria-live="polite"></p>
        <div class="qs-foot">
            <span>↑ ↓ to move</span>
            <span>Enter to open</span>
            <span>Esc to close</span>
        </div>
    </div>
</div>

<script>
(function () {
    var overlay = document.getElementById('qsOverlay');
    var input = document.getElementById('qsInput');
    var results = document.getElementById('qsResults');
    var status = document.getElementById('qsStatus');
    var trigger = document.getElementById('qsTrigger');
    if (!overlay || !input || !results) { return; }

    var timer = null;
    var controller = null;
    var links = [];
    var active = -1;
    var lastFocus = null;

    function setActive(index) {
        if (!links.length) { active = -1; return; }
        active = (index + links.length) % links.length;
        links.forEach(function (a, i) { a.classList.toggle('active', i === active); });
        links[active].scrollIntoView({ block: 'nearest' });
    }

    function message(text) {
        results.textContent = '';
        links = [];
        active = -1;
        var p = document.createElement('p');
        p.className = 'qs-empty';
        p.textContent = text;
        results.appendChild(p);
        status.textContent = text;
    }

    function group(title, rows) {
        if (!rows || !rows.length) { return; }
        var h = document.createElement('p');
        h.className = 'qs-group';
        h.textContent = title;
        results.appendChild(h);

        rows.forEach(function (row) {
            var a = document.createElement('a');
            a.className = 'qs-item';
            a.href = row.url;
            var t = document.createElement('span');
            t.className = 'qs-title';
            t.textContent = row.title;
            var s = document.createElement('small');
            s.className = 'qs-sub';
            s.textContent = row.subtitle || '';
            a.appendChild(t);
            a.appendChild(s);
            results.appendChild(a);
            links.push(a);
        });
    }

    function render(data, q) {
        results.textContent = '';
        links = [];
        active = -1;
        group('Staff', data.staff);
        group('Announcements', data.announcements);
        group('Documents', data.documents);

        if (!links.length) {
            message('No results for "' + q + '".');
            return;
        }
        status.textContent = links.length + ' results';
        setActive(0);
    }

    function search() {
        var q = input.value.trim();
        if (q.length < 2) {
            message('Type at least 2 characters to search.');
            return;
        }
        if (controller) { controller.abort(); }
        controller = new AbortController();

        fetch(overlay.getAttribute('data-url') + '?q=' + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            signal: controller.signal
        })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
            .then(function (data) { render(data, q); })
            .catch(function (err) {
                if (err && err.name === 'AbortError') { return; }
                message('Search is not available right now.');
            });
    }

    function open() {
        lastFocus = document.activeElement;
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
        input.value = '';
        message('Type at least 2 characters to search.');
        input.focus();
    }

    function close() {
        overlay.hidden = true;
        document.body.style.overflow = '';
        if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(search, 200);
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
        else if (e.key === 'Enter' && links[active]) { e.preventDefault(); links[active].click(); }
    });

    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (overlay.hidden) { open(); } else { close(); }
        } else if (e.key === 'Escape' && !overlay.hidden) {
            close();
        }
    });

    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) { close(); }
    });

    if (trigger) { trigger.addEventListener('click', open); }
    if (window.lucide) { lucide.createIcons(); }
})();
</script>

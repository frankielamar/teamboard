(function () {
    var sidebar = document.getElementById('sidebar');
    var btn = document.getElementById('menuBtn');
    if (!sidebar || !btn) { return; }

    document.addEventListener('click', function (e) {
        if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !btn.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { sidebar.classList.remove('open'); }
    });
})();

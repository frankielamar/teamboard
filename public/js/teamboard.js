(function () {
    'use strict';

    var root = document.documentElement;

    /* ---- Dark / light theme toggle ---- */
    var themeBtn = document.getElementById('themeBtn');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('tb-theme', next); } catch (e) {}
        });
    }

    /* ---- CSRF token in JavaScript (Week 4) ----
       The token is read from the <meta name="csrf-token"> tag and sent in the
       X-CSRF-TOKEN header on any fetch() request that changes data. */
    var tokenMeta = document.querySelector('meta[name="csrf-token"]');
    window.csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
    window.postJson = function (url, data) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify(data || {})
        });
    };

    /* ---- Client-side form validation (Week 4) ----
       Server-side validation in Laravel is still the real protection. This
       gives instant feedback before the form is sent. */
    var MAX_FILE_BYTES = 2 * 1024 * 1024;

    function fieldError(field) {
        if (field.disabled || field.type === 'hidden') { return ''; }
        var value = (field.value || '').trim();

        if (field.type === 'file') {
            if (field.required && field.files.length === 0) { return 'Please choose a file.'; }
            if (field.files.length && field.files[0].size > MAX_FILE_BYTES) { return 'File must be 2MB or less.'; }
            return '';
        }
        if (field.required && value === '') { return 'This field is required.'; }
        if (value === '') { return ''; }
        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Enter a valid email address.';
        }
        if (field.minLength > 0 && value.length < field.minLength) {
            return 'Use at least ' + field.minLength + ' characters.';
        }
        if (field.id === 'password_confirmation') {
            var pw = field.form.querySelector('#password');
            if (pw && pw.value !== field.value) { return 'Passwords do not match.'; }
        }
        return '';
    }

    function showError(field, message) {
        clearError(field);
        field.setAttribute('aria-invalid', 'true');
        var span = document.createElement('span');
        span.className = 'error js-error';
        span.setAttribute('role', 'alert');
        span.textContent = message;
        field.insertAdjacentElement('afterend', span);
    }

    function clearError(field) {
        field.removeAttribute('aria-invalid');
        var next = field.nextElementSibling;
        if (next && next.classList.contains('js-error')) { next.remove(); }
    }

    document.querySelectorAll('form').forEach(function (form) {
        var fields = Array.prototype.filter.call(form.elements, function (el) {
            return el.matches && el.matches('input, textarea, select') &&
                (el.required || el.minLength > 0 || el.type === 'email' || el.type === 'file');
        });
        if (fields.length === 0) { return; }

        form.setAttribute('novalidate', 'novalidate');

        fields.forEach(function (field) {
            field.addEventListener('input', function () { clearError(field); });
            field.addEventListener('change', function () { clearError(field); });
        });

        form.addEventListener('submit', function (event) {
            var firstBad = null;
            fields.forEach(function (field) {
                var message = fieldError(field);
                if (message) {
                    showError(field, message);
                    if (!firstBad) { firstBad = field; }
                } else {
                    clearError(field);
                }
            });
            if (firstBad) {
                event.preventDefault();
                firstBad.focus();
            }
        });
    });
})();

// Color mode (docs/koyu-tema-plani.md). Loaded in <head> without defer, so it runs before the body is painted.
(function () {
    if (window.nvColorMode) {
        return;
    }
    window.nvColorMode = true;

    var root = document.documentElement;
    var modes = ['light', 'dark', 'system'];
    var cookieTail = '; Max-Age=31536000; Path=/; SameSite=Lax' + (window.location.protocol === 'https:' ? '; Secure' : '');

    function writeChoice(value) {
        document.cookie = 'nv_color_mode=' + value + cookieTail;
    }

    // Safari keeps cookies written by JS for 7 days only; rewriting the choice on every visit keeps it alive.
    var saved = document.cookie.match(/(?:^|;\s*)nv_color_mode=([a-z]+)/);
    if (saved && modes.indexOf(saved[1]) !== -1) {
        writeChoice(saved[1]);
    }

    // The server renders "system" as light; switch to dark when the operating system prefers it.
    if (root.getAttribute('data-color-mode') === 'system' && window.matchMedia
        && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        root.setAttribute('data-bs-theme', 'dark');
    }

    // Always print in light: browsers do not print backgrounds, so light text would be lost on paper.
    var beforePrint = null;
    window.addEventListener('beforeprint', function () {
        beforePrint = root.getAttribute('data-bs-theme');
        root.setAttribute('data-bs-theme', 'light');
    });
    window.addEventListener('afterprint', function () {
        if (beforePrint === null) {
            root.removeAttribute('data-bs-theme');
        } else {
            root.setAttribute('data-bs-theme', beforePrint);
        }
    });

    // The choice is applied with a reload: colors drawn by JS at load time (charts, popovers) follow it too.
    document.addEventListener('click', function (event) {
        var item = event.target.closest ? event.target.closest('[data-color-mode-value]') : null;
        if (!item || item.disabled) {
            return;
        }
        var value = item.getAttribute('data-color-mode-value');
        if (modes.indexOf(value) === -1) {
            return;
        }
        event.preventDefault();
        writeChoice(value);
        // replace() loads the page with GET; reload() would ask to resend a form on a page shown after a POST.
        if (window.location.hash) {
            window.location.reload();
        } else {
            window.location.replace(window.location.href);
        }
    });
})();

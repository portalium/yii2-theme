/*
 * Standard loading states (CSS: ../css/loading-state.css, guide: docs/loading-standard.md).
 *
 *   nvLoading.region(el, text)   el is busy: a veil + spinner over its content (aria-busy on el)
 *   nvLoading.done(el)           el is ready again
 *   nvLoading.button(btn, true)  the button that sent a request: spinner, same size, disabled
 *   nvLoading.button(btn, false) back to normal
 *   nvLoading.html(text, small)  markup of a region placeholder (.nv-loading) to put into an empty container
 *
 * The whole-page wait stays the theme's Loading widget (window.showLoading / window.hideLoading).
 */
(function () {
    'use strict';

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function html(text, small) {
        return '<div class="nv-loading' + (small ? ' nv-loading-inline' : '') + '" role="status" aria-live="polite">'
            + '<span class="nv-spinner' + (small ? ' nv-spinner-sm' : '') + '" aria-hidden="true"></span>'
            + (text ? '<span class="nv-loading-text">' + escapeHtml(text) + '</span>' : '')
            + '</div>';
    }

    function region(el, text) {
        if (!el) {
            return;
        }
        var veil = el.querySelector(':scope > .nv-busy-veil');
        if (!veil) {
            veil = document.createElement('div');
            veil.className = 'nv-busy-veil';
            veil.setAttribute('role', 'status');
            veil.setAttribute('aria-live', 'polite');
            el.appendChild(veil);
        }
        veil.innerHTML = '<span class="nv-spinner" aria-hidden="true"></span>'
            + (text ? '<span class="nv-loading-text">' + escapeHtml(text) + '</span>' : '');
        el.classList.add('nv-busy');
        el.setAttribute('aria-busy', 'true');
    }

    function done(el) {
        if (!el) {
            return;
        }
        var veil = el.querySelector(':scope > .nv-busy-veil');
        if (veil) {
            veil.remove();
        }
        el.classList.remove('nv-busy');
        el.removeAttribute('aria-busy');
    }

    function button(btn, busy) {
        if (!btn) {
            return;
        }
        if (busy) {
            btn.classList.add('nv-btn-busy');
            btn.setAttribute('aria-busy', 'true');
            btn.dataset.nvWasDisabled = btn.disabled ? '1' : '0';
            btn.disabled = true;
        } else {
            btn.classList.remove('nv-btn-busy');
            btn.removeAttribute('aria-busy');
            if (btn.dataset.nvWasDisabled !== '1') {
                btn.disabled = false;
            }
            delete btn.dataset.nvWasDisabled;
        }
    }

    window.nvLoading = { region: region, done: done, button: button, html: html };
})();

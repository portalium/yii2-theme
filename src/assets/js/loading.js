(function () {
    'use strict';

    var config = window.LoadingConfig || {};
    var modalId = config.modalId || 'portalium-loading-modal';
    var defaultMessage = config.defaultMessage || 'Loading...';

    let loadingModalInstance = null;

    /**
     * Show loading modal
     * @param {string} message - Optional custom message
     */
    window.showLoading = function (message) {
        const modal = document.getElementById(modalId);
        const messageEl = document.getElementById(modalId + '-message');

        if (modal) {
            if (message && messageEl) {
                messageEl.textContent = message;
            } else if (messageEl) {
                messageEl.textContent = defaultMessage;
            }

            // Bootstrap 5 Modal API
            if (!loadingModalInstance) {
                loadingModalInstance = new bootstrap.Modal(modal, {
                    backdrop: 'static',
                    keyboard: false
                });
            }
            loadingModalInstance.show();
        }
    };

    /**
     * Hide loading modal
     */
    window.hideLoading = function () {
        const modal = document.getElementById(modalId);
        const messageEl = document.getElementById(modalId + '-message');

        if (modal && loadingModalInstance) {
            loadingModalInstance.hide();

            // Reset to default message after hiding
            if (messageEl) {
                setTimeout(function () {
                    messageEl.textContent = defaultMessage;
                }, 300);
            }
        }
    };

    /**
     * Show loading with auto-hide after specified duration
     * @param {string} message - Optional custom message
     * @param {number} duration - Duration in milliseconds (default: 2000)
     */
    window.showLoadingFor = function (message, duration) {
        duration = duration || 2000;
        window.showLoading(message);
        setTimeout(function () {
            window.hideLoading();
        }, duration);
    };

    // Listen for other modals opening - hide loading modal
    document.addEventListener('show.bs.modal', function (event) {
        // If another modal is opening and it's not the loading modal
        if (event.target.id !== modalId && loadingModalInstance) {
            const loadingModal = document.getElementById(modalId);
            if (loadingModal && loadingModal.classList.contains('show')) {
                loadingModalInstance.hide();
            }
        }
    });
})();

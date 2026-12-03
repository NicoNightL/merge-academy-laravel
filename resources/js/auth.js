/**
 * Authorization Page - Login/Register Switcher
 * Handles switching between login and register forms
 */

document.addEventListener('DOMContentLoaded', function() {
    // Switcher Tabs
    const switcherButtons = document.querySelectorAll('.auth-switcher-btn');
    const loginPanel = document.getElementById('panel-login');
    const registerPanel = document.getElementById('panel-register');

    function switchAuth(target) {
        // Update buttons
        switcherButtons.forEach(b => {
            b.classList.remove('auth-switcher-btn--active');
            b.setAttribute('aria-selected', 'false');
        });
        const activeBtn = document.querySelector('[data-target="' + target + '"]');
        if (activeBtn) {
            activeBtn.classList.add('auth-switcher-btn--active');
            activeBtn.setAttribute('aria-selected', 'true');
        }

        // Update panels
        if (loginPanel && registerPanel) {
            if (target === 'login') {
                loginPanel.hidden = false;
                loginPanel.classList.add('auth-panel--active');
                registerPanel.hidden = true;
                registerPanel.classList.remove('auth-panel--active');
            } else {
                loginPanel.hidden = true;
                loginPanel.classList.remove('auth-panel--active');
                registerPanel.hidden = false;
                registerPanel.classList.add('auth-panel--active');
            }
        }
    }

    switcherButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.dataset.target;
            switchAuth(target);
        });
    });

    // Check URL for tab parameter (for deep linking)
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    if (tab === 'register') {
        switchAuth('register');
    } else {
        // Default to login
        switchAuth('login');
    }

    // Handle form submissions with loading state
    const forms = document.querySelectorAll('.auth-form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Подождите...';
            }
        });
    });

    // Real-time validation feedback
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.required && !this.value.trim()) {
                this.classList.add('form-input-error');
            } else {
                this.classList.remove('form-input-error');
            }
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('form-input-error') && this.value.trim()) {
                this.classList.remove('form-input-error');
            }
        });
    });

    // Password strength indicator (for register)
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            // Could add password strength meter here
        });
    }
});
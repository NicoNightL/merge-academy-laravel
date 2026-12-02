/**
 * Welcome Page - User Type Switcher
 * Handles switching between Learner and Creator views
 */

document.addEventListener('DOMContentLoaded', function() {
    // User Type Switcher
    const switcherButtons = document.querySelectorAll('.welcome-switcher-btn');
    const learnerPanels = document.querySelectorAll('#panel-learner, #learner-features, #learner-benefits, #learner-audience, #learner-testimonials, #learner-cta');
    const creatorPanels = document.querySelectorAll('#panel-creator, #creator-features, #creator-audience, #creator-cta');
    const platformCapabilities = document.getElementById('platform-capabilities');

    function switchView(target) {
        // Update buttons
        switcherButtons.forEach(b => {
            b.classList.remove('welcome-switcher-btn--active');
            b.setAttribute('aria-selected', 'false');
        });
        const activeBtn = document.querySelector('[data-target="' + target + '"]');
        if (activeBtn) {
            activeBtn.classList.add('welcome-switcher-btn--active');
            activeBtn.setAttribute('aria-selected', 'true');
        }

        // Update hero panels
        const panelLearner = document.getElementById('panel-learner');
        const panelCreator = document.getElementById('panel-creator');
        if (panelLearner) {
            panelLearner.hidden = target !== 'learner';
            panelLearner.classList.toggle('welcome-panel--active', target === 'learner');
        }
        if (panelCreator) {
            panelCreator.hidden = target !== 'creator';
            panelCreator.classList.toggle('welcome-panel--active', target === 'creator');
        }

        // Update content sections
        learnerPanels.forEach(p => {
            p.hidden = target !== 'learner';
        });
        creatorPanels.forEach(p => {
            p.hidden = target !== 'creator';
        });

        // Platform capabilities section - only for creators
        if (platformCapabilities) {
            platformCapabilities.hidden = target !== 'creator';
        }
    }

    switcherButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.dataset.target;
            switchView(target);
        });
    });

    // Initialize - show learner view by default
    switchView('learner');

    // Subscription form
    const subscriptionForm = document.getElementById('subscriptionForm');
    if (subscriptionForm) {
        subscriptionForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            try {
                const response = await fetch('#', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (response.ok) {
                    alert('Спасибо за подписку!');
                    this.reset();
                } else {
                    alert(data.message || 'Ошибка при подписке');
                }
            } catch (error) {
                console.error('Subscription error:', error);
                alert('Ошибка при подписке');
            }
        });
    }
});
// Dashboard Role Switcher

document.addEventListener('DOMContentLoaded', function() {
    const switcherTabs = document.querySelectorAll('.dashboard-switcher-tab');
    const panels = document.querySelectorAll('.dashboard-panel');

    // Initialize from URL hash or default to 'learner'
    const hash = window.location.hash.slice(1);
    const validRoles = ['student', 'creator', 'instructor', 'moderator', 'admin'];
    const initialRole = validRoles.includes(hash) ? hash : 'student';

    function activateRole(role) {
        // Update tabs
        switcherTabs.forEach(tab => {
            const isActive = tab.dataset.role === role;
            tab.classList.toggle('dashboard-switcher-tab--active', isActive);
            tab.setAttribute('aria-selected', isActive);
        });

        // Update panels
        panels.forEach(panel => {
            const isActive = panel.id === 'panel-' + role;
            panel.classList.toggle('dashboard-panel--active', isActive);
        });

        // Update URL hash without scrolling
        history.replaceState(null, '', '#' + role);
    }

    // Set initial role
    activateRole(initialRole);

    // Add click handlers
    switcherTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const role = this.dataset.role;
            activateRole(role);
        });
    });

    // Handle keyboard navigation
    switcherTabs.forEach((tab, index) => {
        tab.addEventListener('keydown', function(e) {
            let newIndex = index;
            switch (e.key) {
                case 'ArrowRight':
                    e.preventDefault();
                    newIndex = (index + 1) % switcherTabs.length;
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    newIndex = (index - 1 + switcherTabs.length) % switcherTabs.length;
                    break;
                case 'Home':
                    e.preventDefault();
                    newIndex = 0;
                    break;
                case 'End':
                    e.preventDefault();
                    newIndex = switcherTabs.length - 1;
                    break;
                default:
                    return;
            }
            switcherTabs[newIndex].focus();
            activateRole(switcherTabs[newIndex].dataset.role);
        });
    });
});

// Track card hover effects (additional interactivity)
document.addEventListener('DOMContentLoaded', function() {
    const trackCards = document.querySelectorAll('.dashboard-track-card');
    
    trackCards.forEach(card => {
        const image = card.querySelector('.dashboard-track-image');
        if (image) {
            card.addEventListener('mouseenter', () => {
                image.style.transform = 'scale(1.05)';
            });
            card.addEventListener('mouseleave', () => {
                image.style.transform = 'scale(1)';
            });
        }
    });
});

// Progress bar animation on scroll
document.addEventListener('DOMContentLoaded', function() {
    const progressBars = document.querySelectorAll('.dashboard-track-progress-fill');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const width = bar.style.width;
                bar.style.width = '0%';
                requestAnimationFrame(() => {
                    bar.style.transition = 'width 800ms ease-out';
                    bar.style.width = width;
                });
                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.5 });

    progressBars.forEach(bar => observer.observe(bar));
});

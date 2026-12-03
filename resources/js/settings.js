// Settings page tab switching
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.settings-tab');
    const panels = document.querySelectorAll('.settings-panel');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const target = this.dataset.target;

            // Update tabs
            tabs.forEach(t => {
                t.classList.remove('settings-tab--active');
                t.setAttribute('aria-selected', 'false');
            });
            this.classList.add('settings-tab--active');
            this.setAttribute('aria-selected', 'true');

            // Update panels
            panels.forEach(panel => {
                panel.classList.remove('settings-panel--active');
                panel.hidden = true;
            });

            const targetPanel = document.getElementById('panel-' + target);
            if (targetPanel) {
                targetPanel.classList.add('settings-panel--active');
                targetPanel.hidden = false;
            }
        });
    });
});

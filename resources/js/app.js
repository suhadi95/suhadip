import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.querySelector('[data-mobile-nav-open]');
    const closeBtn = document.querySelector('[data-mobile-nav-close]');
    const drawer = document.querySelector('[data-mobile-nav-drawer]');

    if (!openBtn || !drawer) {
        return;
    }

    const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const openDrawer = () => {
        if (typeof drawer.showModal === 'function') {
            drawer.showModal();
        } else {
            drawer.setAttribute('open', '');
        }
        openBtn.setAttribute('aria-expanded', 'true');
        const firstLink = drawer.querySelector(focusableSelector);
        if (firstLink) {
            firstLink.focus();
        }
    };

    const closeDrawer = () => {
        if (typeof drawer.close === 'function' && drawer.open) {
            drawer.close();
        } else {
            drawer.removeAttribute('open');
        }
        openBtn.setAttribute('aria-expanded', 'false');
        openBtn.focus();
    };

    openBtn.addEventListener('click', openDrawer);

    if (closeBtn) {
        closeBtn.addEventListener('click', closeDrawer);
    }

    drawer.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeDrawer();
    });

    drawer.addEventListener('click', (event) => {
        if (event.target === drawer) {
            closeDrawer();
        }
    });
});

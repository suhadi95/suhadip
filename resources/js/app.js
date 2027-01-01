import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const STORAGE_KEY = 'theme_preference';
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    const themeButtons = document.querySelectorAll('[data-theme-option]');

    const getPreference = () => {
        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            return saved === 'light' || saved === 'dark' || saved === 'system' ? saved : 'system';
        } catch {
            return 'system';
        }
    };

    const applyTheme = (preference) => {
        const resolved = preference === 'system'
            ? (mediaQuery.matches ? 'dark' : 'light')
            : preference;

        document.documentElement.dataset.theme = resolved;
        document.documentElement.dataset.themePreference = preference;

        themeButtons.forEach((btn) => {
            const isActive = btn.getAttribute('data-theme-option') === preference;
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    };

    applyTheme(getPreference());

    themeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextPref = btn.getAttribute('data-theme-option');
            if (nextPref !== 'system' && nextPref !== 'light' && nextPref !== 'dark') {
                return;
            }
            try {
                localStorage.setItem(STORAGE_KEY, nextPref);
            } catch {
                // Ignore storage quota or private mode restrictions.
            }
            applyTheme(nextPref);
        });
    });

    mediaQuery.addEventListener('change', () => {
        if (getPreference() === 'system') {
            applyTheme('system');
        }
    });

    document.querySelectorAll('[data-nav-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-nav-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-nav-dropdown-menu]');
        const chevron = dropdown.querySelector('[data-nav-dropdown-chevron]');

        if (!trigger || !menu) {
            return;
        }

        const menuLinks = () => Array.from(menu.querySelectorAll('a[href]'));

        const setOpen = (isOpen) => {
            dropdown.dataset.open = isOpen ? 'true' : 'false';
            trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            setOpen(dropdown.dataset.open !== 'true');
        });

        dropdown.addEventListener('mouseenter', () => {
            setOpen(true);
        });

        dropdown.addEventListener('mouseleave', () => {
            setOpen(false);
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                setOpen(true);
                menuLinks()[0]?.focus();
            } else if (event.key === 'Escape' && dropdown.dataset.open === 'true') {
                event.preventDefault();
                setOpen(false);
            }
        });

        menu.addEventListener('keydown', (event) => {
            const links = menuLinks();
            const currentIndex = links.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                event.preventDefault();
                setOpen(false);
                trigger.focus();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                links[(currentIndex + 1) % links.length]?.focus();
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                links[(currentIndex - 1 + links.length) % links.length]?.focus();
            }
        });

        dropdown.addEventListener('focusout', (event) => {
            if (!dropdown.contains(event.relatedTarget)) {
                setOpen(false);
            }
        });

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });
    });

    const headerSearch = document.querySelector('[data-header-search]');
    if (headerSearch) {
        const searchToggle = headerSearch.querySelector('[data-header-search-toggle]');
        const searchPanel = headerSearch.querySelector('[data-header-search-panel]');
        const searchInput = headerSearch.querySelector('[data-header-search-input]');

        if (searchToggle && searchPanel) {
            const setSearchOpen = (isOpen) => {
                searchPanel.hidden = !isOpen;
                searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                if (isOpen && searchInput) {
                    searchInput.focus();
                }
            };

            searchToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                setSearchOpen(searchPanel.hidden);
            });

            headerSearch.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !searchPanel.hidden) {
                    event.preventDefault();
                    setSearchOpen(false);
                    searchToggle.focus();
                }
            });

            headerSearch.addEventListener('focusout', (event) => {
                if (!headerSearch.contains(event.relatedTarget)) {
                    setSearchOpen(false);
                }
            });

            document.addEventListener('click', (event) => {
                if (!headerSearch.contains(event.target)) {
                    setSearchOpen(false);
                }
            });
        }
    }

    const openBtn = document.querySelector('[data-mobile-nav-open]');
    const closeBtn = document.querySelector('[data-mobile-nav-close]');
    const drawer = document.querySelector('[data-mobile-nav-drawer]');

    if (!openBtn || !drawer) {
        return;
    }

    const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';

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

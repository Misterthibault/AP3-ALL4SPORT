import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

const closeMenu = (menuToggle) => {
    const navigationId = menuToggle.getAttribute('aria-controls');
    const headerActions = navigationId ? document.getElementById(navigationId) : null;

    menuToggle.setAttribute('aria-expanded', 'false');
    headerActions?.classList.remove('is-open');
};

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const menuToggle = event.target.closest('.menu-toggle');
    if (menuToggle instanceof HTMLButtonElement) {
        const navigationId = menuToggle.getAttribute('aria-controls');
        const headerActions = navigationId ? document.getElementById(navigationId) : null;

        if (!headerActions) {
            return;
        }

        const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', String(!isOpen));
        headerActions.classList.toggle('is-open', !isOpen);
        return;
    }

    if (event.target.closest('.header-actions a')) {
        const openMenuToggle = document.querySelector('.menu-toggle[aria-expanded="true"]');
        if (openMenuToggle instanceof HTMLButtonElement) {
            closeMenu(openMenuToggle);
        }
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    const openMenuToggle = document.querySelector('.menu-toggle[aria-expanded="true"]');
    if (openMenuToggle instanceof HTMLButtonElement) {
        closeMenu(openMenuToggle);
        openMenuToggle.focus();
    }
});

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

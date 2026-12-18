// Interactive UI behaviors for mobile navigation and gallery modal preview
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }
});

import { initSiteAnimations } from './animations';
import { initAdminAnimations } from './admin-animations';

document.addEventListener('DOMContentLoaded', () => {
    initSiteAnimations();

    if (document.body.hasAttribute('data-admin-layout')) {
        initAdminAnimations();
    }
});
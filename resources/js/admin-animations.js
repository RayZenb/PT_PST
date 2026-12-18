import gsap from 'gsap';

export function initAdminAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const topCards = gsap.utils.toArray('main > .rounded-2xl');
    if (topCards.length) {
        gsap.from(topCards, {
            y: 12,
            opacity: 0,
            duration: 0.35,
            stagger: 0.04,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    document.querySelectorAll('[data-kpi-counter]').forEach((el) => {
        const target = parseInt(el.getAttribute('data-kpi-counter') || el.textContent.trim(), 10);
        if (Number.isNaN(target)) return;

        const state = { val: 0 };
        gsap.to(state, {
            val: target,
            duration: 0.65,
            ease: 'power2.out',
            onUpdate: () => {
                el.textContent = String(Math.round(state.val));
            },
        });
    });
}

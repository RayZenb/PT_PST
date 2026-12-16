import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, stagger } from 'motion';

gsap.registerPlugin(ScrollTrigger);

export function initSiteAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // 1. LENIS SMOOTH SCROLL + SINKRON GSAP
    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    // 2. PROGRESS BAR & SHADOW HEADER SAAT SCROLL
    const header = document.querySelector('header');
    if (header) {
        let bar = document.getElementById('scroll-progress');
        if (!bar) {
            bar = document.createElement('div');
            bar.id = 'scroll-progress';
            bar.className = 'h-0.5 w-full bg-gradient-to-r from-blue-600 via-sky-500 to-blue-700';
            header.prepend(bar);
        }

        gsap.to(bar, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.25,
            },
        });

        ScrollTrigger.create({
            start: 'top -24',
            onUpdate: (self) => header.classList.toggle('shadow-sm', self.scroll() > 24),
        });
    }

// 2B. NAVBAR SLIDING BLUE PILL (HOVER + ANTAR HALAMAN)
    const desktopNav = document.querySelector('header nav[aria-label="Navigasi Utama"]');
    if (desktopNav) {
        const navLinks = Array.from(desktopNav.querySelectorAll('a'));
        const activeLink = navLinks.find((a) => a.classList.contains('bg-white'));

        if (navLinks.length > 0 && activeLink) {
            desktopNav.classList.add('relative');

            const pill = document.createElement('span');
            pill.setAttribute('aria-hidden', 'true');
            pill.className = 'pointer-events-none absolute top-1 bottom-1 left-0 rounded-full bg-blue-600 shadow-xs';
            pill.style.zIndex = '0';
            desktopNav.prepend(pill);

            const setActiveText = (targetLink) => {
                navLinks.forEach((link) => {
                    const isTarget = link === targetLink;
                    link.classList.toggle('text-white', isTarget);
                    link.classList.toggle('text-slate-600', !isTarget);
                    link.classList.remove('bg-white', 'text-slate-900', 'hover:text-slate-900', 'shadow-xs');
                });
            };

            navLinks.forEach((link) => {
                link.classList.add('relative', 'z-10', 'transition-colors', 'duration-200');
            });

            let currentRect = { left: activeLink.offsetLeft, width: activeLink.offsetWidth };

            const movePill = (link, instant = false) => {
                currentRect = { left: link.offsetLeft, width: link.offsetWidth };
                setActiveText(link);
                if (instant) {
                    pill.style.width = `${currentRect.width}px`;
                    pill.style.transform = `translateX(${currentRect.left}px)`;
                } else {
                    animate(
                        pill,
                        { x: currentRect.left, width: currentRect.width },
                        { type: 'spring', stiffness: 420, damping: 32 }
                    );
                }
            };

            const saved = sessionStorage.getItem('pst_nav_rect');
            if (saved) {
                try {
                    const prev = JSON.parse(saved);
                    pill.style.width = `${prev.width}px`;
                    pill.style.transform = `translateX(${prev.left}px)`;
                    requestAnimationFrame(() => movePill(activeLink, false));
                } catch {
                    movePill(activeLink, true);
                }
            } else {
                movePill(activeLink, true);
            }

            navLinks.forEach((link) => {
                link.addEventListener('mouseenter', () => movePill(link, false));
            });
            desktopNav.addEventListener('mouseleave', () => movePill(activeLink, false));

            window.addEventListener('beforeunload', () => {
                if (currentRect.width > 0) {
                    sessionStorage.setItem('pst_nav_rect', JSON.stringify(currentRect));
                }
            });

            window.addEventListener('resize', () => movePill(activeLink, true));
        }
    }

    // 3. ANIMASI MENU MOBILE (MOTION)
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    if (mobileMenu) {
        let wasHidden = mobileMenu.classList.contains('hidden');
        new MutationObserver(() => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (wasHidden && !isHidden) {
                animate(mobileMenu, { opacity: [0, 1], y: [-10, 0] }, { duration: 0.25, ease: [0.22, 1, 0.36, 1] });
            }
            wasHidden = isHidden;
        }).observe(mobileMenu, { attributes: true, attributeFilter: ['class'] });
    }

    // 4. ANIMASI SECTION PERTAMA (HERO / HEADER HALAMAN)
    const sections = gsap.utils.toArray('main > section');
    const firstSection = sections[0];

    if (firstSection) {
        const heroLeft = firstSection.querySelector('.lg\\:col-span-6.space-y-6, .lg\\:col-span-7.space-y-5, .max-w-2xl');
        const heroMockup = firstSection.querySelector('.lg\\:col-span-6 > .relative.rounded-2xl');
        const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (heroLeft) {
            heroTl.from(heroLeft.children, {
                y: 26,
                opacity: 0,
                duration: 0.7,
                stagger: 0.1,
                clearProps: 'transform,opacity',
            });
        }

        if (heroMockup) {
            heroTl.from(
                heroMockup,
                { y: 34, scale: 0.96, opacity: 0, duration: 0.8, clearProps: 'transform,opacity' },
                '-=0.5'
            );

            // Animasi grafik SVG & bar di mockup dashboard
            heroMockup.querySelectorAll('svg path[stroke]').forEach((path) => {
                const len = path.getTotalLength();
                gsap.set(path, { strokeDasharray: len, strokeDashoffset: len });
                heroTl.to(path, { strokeDashoffset: 0, duration: 1, ease: 'power2.out' }, '-=0.55');
            });

            const bars = heroMockup.querySelectorAll('.h-12 > span');
            if (bars.length) {
                heroTl.from(
                    bars,
                    { scaleY: 0, transformOrigin: 'bottom center', duration: 0.55, stagger: 0.08, ease: 'back.out(1.4)', clearProps: 'transform' },
                    '-=0.75'
                );
            }

            // Parallax halus saat scroll
            gsap.to(heroMockup, {
                y: -22,
                ease: 'none',
                scrollTrigger: { trigger: heroMockup, start: 'top 75%', end: 'bottom top', scrub: 1 },
            });
        }
    }

    // 5. ANIMASI SCROLL UNTUK JUDUL, GRID KARTU, & CTA
    gsap.utils.toArray('main section .max-w-2xl, main section .rounded-3xl').forEach((el, idx) => {
        if (idx === 0 && firstSection?.contains(el)) return;
        gsap.from(el, {
            y: 28,
            opacity: 0,
            duration: 0.7,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: { trigger: el, start: 'top 86%', once: true },
        });
    });

    gsap.utils.toArray('main .grid').forEach((grid) => {
        const items = Array.from(grid.children).filter(
            (el) => el.matches('article, button, a, .rounded-2xl') || el.querySelector('.rounded-2xl')
        );
        if (!items.length) return;

        gsap.from(items, {
            y: 24,
            opacity: 0,
            duration: 0.65,
            stagger: 0.08,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: { trigger: grid, start: 'top 85%', once: true },
        });
    });

    // 6. COUNTER ANGKA STATISTIK (200+, 10+, 4 Bidang, 1x24 Jam, 2015)
    gsap.utils.toArray('main .text-blue-600.font-bold').forEach((el) => {
        const text = el.textContent.trim();
        const match = text.match(/^(1×)?(\d+)(.*)$/);
        if (!match) return;

        const [, prefix = '', numStr, suffix = ''] = match;
        const target = parseInt(numStr, 10);
        const state = { val: 0 };

        ScrollTrigger.create({
            trigger: el,
            start: 'top 90%',
            once: true,
            onEnter: () => {
                gsap.to(state, {
                    val: target,
                    duration: 1.3,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = `${prefix}${Math.round(state.val)}${suffix}`;
                    },
                });
            },
        });
    });

    // 7. HOVER LIFT (MOTION SPRING) PADA KARTU
    document.querySelectorAll('main .grid article, main .grid [data-gallery-card], main .grid > .rounded-2xl').forEach((card) => {
        if (card.querySelector('form')) return;
        card.addEventListener('mouseenter', () => animate(card, { y: -5 }, { type: 'spring', stiffness: 360, damping: 24 }));
        card.addEventListener('mouseleave', () => animate(card, { y: 0 }, { type: 'spring', stiffness: 360, damping: 24 }));
    });

    // 8. ANIMASI FILTER & MODAL GALERI (MOTION + PAUSE LENIS)
    document.querySelectorAll('[data-gallery-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            requestAnimationFrame(() => {
                const visible = Array.from(document.querySelectorAll('[data-gallery-card]:not(.hidden)'));
                if (visible.length) {
                    animate(visible, { opacity: [0, 1], y: [14, 0], scale: [0.97, 1] }, { duration: 0.35, delay: stagger(0.05), ease: [0.22, 1, 0.36, 1] });
                }
                ScrollTrigger.refresh();
            });
        });
    });

    const modal = document.getElementById('gallery-modal');
    if (modal) {
        let wasHidden = modal.classList.contains('hidden');
        new MutationObserver(() => {
            const isHidden = modal.classList.contains('hidden');
            if (wasHidden && !isHidden) {
                lenis.stop();
                const panel = modal.firstElementChild;
                if (panel) {
                    animate(panel, { opacity: [0, 1], scale: [0.94, 1], y: [14, 0] }, { type: 'spring', stiffness: 320, damping: 26 });
                }
            } else if (!wasHidden && isHidden) {
                lenis.start();
            }
            wasHidden = isHidden;
        }).observe(modal, { attributes: true, attributeFilter: ['class'] });
    }
}
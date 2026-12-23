import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, stagger } from 'motion';

gsap.registerPlugin(ScrollTrigger);

export function initSiteAnimations() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const isAdminPage = Boolean(document.querySelector('aside'));

    // 1. LENIS SMOOTH SCROLL + SINKRON GSAP
    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    // 2. PROGRESS BAR (KHUSUS PUBLIK) & SHADOW HEADER SAAT SCROLL
    const header = document.querySelector('header');
    if (header) {
        if (!isAdminPage) {
            let bar = document.getElementById('scroll-progress');
            if (!bar) {
                bar = document.createElement('div');
                bar.id = 'scroll-progress';
                bar.className = 'h-0.5 w-full bg-gradient-to-r from-[#06466c] via-sky-500 to-[#f5b816]';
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
        }

        ScrollTrigger.create({
            start: 'top -24',
            onUpdate: (self) => header.classList.toggle('shadow-sm', self.scroll() > 24),
        });
    }

    // 2B. NAVBAR SLIDING PILL (LANGSUNG AKTIF + GESER SAAT HOVER)
    const desktopNav = document.querySelector('header nav[aria-label="Navigasi Utama"]');
    if (desktopNav && !desktopNav.dataset.pillReady) {
        const navLinks = Array.from(desktopNav.querySelectorAll('a'));
        const activeLink = navLinks.find(
            (a) =>
                a.hasAttribute('data-nav-active') ||
                a.classList.contains('text-white') ||
                a.classList.contains('bg-blue-600')
        );

        if (navLinks.length > 0 && activeLink) {
            desktopNav.dataset.pillReady = '1';
            const computedBg = window.getComputedStyle(activeLink).backgroundColor;
            const navPillColor =
                computedBg && computedBg !== 'rgba(0, 0, 0, 0)' ? computedBg : '#06466c';

            desktopNav.classList.add('relative');

            const pill = document.createElement('span');
            pill.setAttribute('aria-hidden', 'true');
            pill.style.position = 'absolute';
            pill.style.top = '0.25rem';
            pill.style.bottom = '0.25rem';
            pill.style.left = '0';
            pill.style.zIndex = '0';
            pill.style.pointerEvents = 'none';
            pill.style.borderRadius = '9999px';
            pill.style.backgroundColor = navPillColor;
            pill.style.transition =
                'transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1)';
            desktopNav.prepend(pill);

            navLinks.forEach((link) => {
                link.style.position = 'relative';
                link.style.zIndex = '1';
                link.style.backgroundColor = 'transparent';
                link.style.boxShadow = 'none';
                link.style.transition = 'color 0.2s ease';
                link.classList.remove('bg-blue-600', 'bg-white', 'text-slate-900', 'hover:text-slate-900', 'shadow-xs');
            });

            const movePill = (link, instant = false) => {
                if (instant) {
                    const prev = pill.style.transition;
                    pill.style.transition = 'none';
                    pill.style.width = `${link.offsetWidth}px`;
                    pill.style.transform = `translateX(${link.offsetLeft}px)`;
                    void pill.offsetWidth;
                    pill.style.transition = prev;
                } else {
                    pill.style.width = `${link.offsetWidth}px`;
                    pill.style.transform = `translateX(${link.offsetLeft}px)`;
                }

                navLinks.forEach((item) => {
                    const isTarget = item === link;
                    item.style.color = isTarget ? '#ffffff' : '#475569';
                });
            };

            movePill(activeLink, true);
            navLinks.forEach((link) => {
                link.addEventListener('mouseenter', () => movePill(link, false));
            });
            desktopNav.addEventListener('mouseleave', () => movePill(activeLink, false));
            window.addEventListener('resize', () => movePill(activeLink, true));
        }
    }

    // 2C. FILTER BERITA SLIDING PILL (OTOMATIS DETEKSI ?kategori=)
    const firstKategoriLink = document.querySelector('main a[href*="kategori="]');
    const newsFilterBar = firstKategoriLink?.parentElement;

    if (newsFilterBar && !newsFilterBar.dataset.pillReady) {
        const filterItems = Array.from(newsFilterBar.querySelectorAll('a'));
        const activeFilter =
            filterItems.find((a) => a.classList.contains('text-white')) || filterItems[0];

        if (filterItems.length > 0 && activeFilter) {
            newsFilterBar.dataset.pillReady = '1';
            const activeBg = window.getComputedStyle(activeFilter).backgroundColor;
            const pillColor =
                activeBg && activeBg !== 'rgba(0, 0, 0, 0)' ? activeBg : '#06466c';

            newsFilterBar.style.position = 'relative';

            const fPill = document.createElement('span');
            fPill.setAttribute('aria-hidden', 'true');
            fPill.style.position = 'absolute';
            fPill.style.top = '0';
            fPill.style.left = '0';
            fPill.style.zIndex = '0';
            fPill.style.pointerEvents = 'none';
            fPill.style.borderRadius = window.getComputedStyle(activeFilter).borderRadius || '0.5rem';
            fPill.style.backgroundColor = pillColor;
            fPill.style.transition =
                'transform 0.34s cubic-bezier(0.22, 1, 0.36, 1), width 0.34s cubic-bezier(0.22, 1, 0.36, 1), height 0.34s cubic-bezier(0.22, 1, 0.36, 1)';
            newsFilterBar.prepend(fPill);

            filterItems.forEach((item) => {
                item.style.position = 'relative';
                item.style.zIndex = '1';
                item.style.backgroundColor = 'transparent';
                item.style.boxShadow = 'none';
                item.style.transition = 'color 0.2s ease';
                item.classList.remove('hover:bg-slate-50', 'hover:text-slate-900');
            });

            const moveFilterPill = (target, instant = false) => {
                if (instant) {
                    const prev = fPill.style.transition;
                    fPill.style.transition = 'none';
                    fPill.style.width = `${target.offsetWidth}px`;
                    fPill.style.height = `${target.offsetHeight}px`;
                    fPill.style.transform = `translate(${target.offsetLeft}px, ${target.offsetTop}px)`;
                    void fPill.offsetWidth;
                    fPill.style.transition = prev;
                } else {
                    fPill.style.width = `${target.offsetWidth}px`;
                    fPill.style.height = `${target.offsetHeight}px`;
                    fPill.style.transform = `translate(${target.offsetLeft}px, ${target.offsetTop}px)`;
                }

                filterItems.forEach((item) => {
                    const isTarget = item === target;
                    item.style.color = isTarget ? '#ffffff' : '#475569';
                });
            };

            moveFilterPill(activeFilter, true);
            filterItems.forEach((item) => {
                item.addEventListener('mouseenter', () => moveFilterPill(item, false));
            });
            newsFilterBar.addEventListener('mouseleave', () => moveFilterPill(activeFilter, false));
            window.addEventListener('resize', () => moveFilterPill(activeFilter, true));
        }
    }

    // 3. ANIMASI MENU MOBILE (MOTION)
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    if (mobileMenu) {
        let wasHidden = mobileMenu.classList.contains('hidden');
        new MutationObserver(() => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (wasHidden && !isHidden) {
                animate(
                    mobileMenu,
                    { opacity: [0, 1], y: [-10, 0] },
                    { duration: 0.25, ease: [0.22, 1, 0.36, 1] }
                );
            }
            wasHidden = isHidden;
        }).observe(mobileMenu, { attributes: true, attributeFilter: ['class'] });
    }

    if (isAdminPage) return;

    // 4. ANIMASI SECTION PERTAMA (HERO / HEADER HALAMAN)
    const sections = gsap.utils.toArray('main > section');
    const firstSection = sections[0];

    if (firstSection) {
        const heroLeft = firstSection.querySelector('.lg\\:col-span-6.space-y-6, .lg\\:col-span-7.space-y-5, .max-w-2xl');
        const heroMockup = firstSection.querySelector('.lg\\:col-span-6 > .relative.rounded-2xl');
        const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (heroLeft) {
            heroTl.from(heroLeft.children, {
                y: 24,
                opacity: 0,
                duration: 0.65,
                stagger: 0.08,
                clearProps: 'transform,opacity',
            });
        }

        if (heroMockup) {
            heroTl.from(
                heroMockup,
                { y: 30, scale: 0.96, opacity: 0, duration: 0.75, clearProps: 'transform,opacity' },
                '-=0.45'
            );

            heroMockup.querySelectorAll('svg path[stroke]').forEach((path) => {
                const len = path.getTotalLength();
                gsap.set(path, { strokeDasharray: len, strokeDashoffset: len });
                heroTl.to(path, { strokeDashoffset: 0, duration: 0.95, ease: 'power2.out' }, '-=0.5');
            });

            const bars = heroMockup.querySelectorAll('.h-12 > span');
            if (bars.length) {
                heroTl.from(
                    bars,
                    {
                        scaleY: 0,
                        transformOrigin: 'bottom center',
                        duration: 0.55,
                        stagger: 0.08,
                        ease: 'back.out(1.4)',
                        clearProps: 'transform',
                    },
                    '-=0.7'
                );
            }

            // Parallax halus baru aktif saat halaman mulai di-scroll
            gsap.to(heroMockup, {
                y: -18,
                ease: 'none',
                scrollTrigger: { trigger: firstSection, start: 'top 80px', end: 'bottom top', scrub: 1 },
            });
        }
    }

    // 5. ANIMASI SCROLL UNTUK JUDUL, GRID KARTU, & CTA
    gsap.utils.toArray('main section .max-w-2xl, main section .rounded-3xl').forEach((el, idx) => {
        if (idx === 0 && firstSection?.contains(el)) return;
        gsap.from(el, {
            y: 24,
            opacity: 0,
            duration: 0.65,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });

    gsap.utils.toArray('main .grid').forEach((grid) => {
        const items = Array.from(grid.children).filter(
            (el) => el.matches('article, button, a, .rounded-2xl') || el.querySelector('.rounded-2xl')
        );
        if (!items.length) return;

        gsap.from(items, {
            y: 22,
            opacity: 0,
            duration: 0.6,
            stagger: 0.07,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: { trigger: grid, start: 'top 86%', once: true },
        });
    });

    // 6. COUNTER ANGKA STATISTIK (200+, 10+, 4 Bidang, 1x24 Jam, 2021)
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
                    duration: 1.25,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = `${prefix}${Math.round(state.val)}${suffix}`;
                    },
                });
            },
        });
    });

    // 7. ANIMASI FILTER & MODAL GALERI (MOTION + PAUSE LENIS)
    document.querySelectorAll('[data-gallery-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            requestAnimationFrame(() => {
                const visible = Array.from(document.querySelectorAll('[data-gallery-card]:not(.hidden)'));
                if (visible.length) {
                    animate(
                        visible,
                        { opacity: [0, 1], y: [14, 0], scale: [0.97, 1] },
                        { duration: 0.35, delay: stagger(0.05), ease: [0.22, 1, 0.36, 1] }
                    );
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
                    animate(
                        panel,
                        { opacity: [0, 1], scale: [0.94, 1], y: [14, 0] },
                        { type: 'spring', stiffness: 320, damping: 26 }
                    );
                }
            } else if (!wasHidden && isHidden) {
                lenis.start();
            }
            wasHidden = isHidden;
        }).observe(modal, { attributes: true, attributeFilter: ['class'] });
    }
}
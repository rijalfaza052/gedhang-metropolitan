if (!window.location.hash) {
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }
    window.scrollTo(0, 0);
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileNav();
    initStickyHeader();

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        return;
    }

    initLenisAndGsap();
    initHeroMouseParallax();
    initWordReveal();
    initMotionCards();
    initHorizontalScrollButtons();

    window.addEventListener('load', () => {
        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.refresh();
        }
    });
});

function initHeroMouseParallax() {
    if (!window.matchMedia('(pointer: fine)').matches) return;

    const hero = document.querySelector('[data-hero-section]');
    const img = document.querySelector('[data-hero-parallax-img]');
    if (!hero || !img) return;

    const maxShiftX = 12;
    const maxShiftY = 10;
    let rafId = null;
    let targetX = 0;
    let targetY = 0;

    const applyTransform = () => {
        img.style.transform = `translate3d(${targetX.toFixed(2)}px, ${targetY.toFixed(2)}px, 0) scale(1.06)`;
        rafId = null;
    };

    const schedule = (x, y) => {
        targetX = x;
        targetY = y;
        if (rafId === null) {
            rafId = window.requestAnimationFrame(applyTransform);
        }
    };

    const reset = () => {
        schedule(0, 0);
    };

    const handleMove = (event) => {
        const rect = hero.getBoundingClientRect();
        if (!rect.width || !rect.height) return;

        const localX = event.clientX - rect.left;
        const halfWidth = rect.width / 2;

        if (localX < halfWidth) {
            reset();
            return;
        }

        const normX = Math.max(-1, Math.min(1, ((localX - halfWidth) / halfWidth - 0.5) * 2));
        const normY = Math.max(-1, Math.min(1, ((event.clientY - rect.top) / rect.height - 0.5) * 2));
        schedule(-normX * maxShiftX, -normY * maxShiftY);
    };

    hero.addEventListener('mousemove', handleMove, { passive: true });
    hero.addEventListener('mouseleave', reset, { passive: true });
}

function initStickyHeader() {
    const header = document.getElementById('site-header');
    if (!header || header.dataset.headerTransparent !== 'true') return;

    const scrolledClasses = ['bg-[#3B1B0B]', 'dark:bg-[#2B150A]', 'shadow-lg'];
    const topClasses = ['bg-transparent', 'border-b-0'];

    const syncHeader = () => {
        const isScrolled = window.scrollY > 24;
        if (isScrolled) {
            header.classList.remove(...topClasses);
            header.classList.add(...scrolledClasses);
        } else {
            header.classList.remove(...scrolledClasses);
            header.classList.add(...topClasses);
        }
    };

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}

function initThemeToggle() {
    const btn = document.getElementById('theme-toggle');
    if (!btn) return;

    const iconMoon = btn.querySelector('[data-icon="moon"]');
    const iconSun = btn.querySelector('[data-icon="sun"]');

    const syncState = () => {
        const isDark = document.documentElement.classList.contains('dark');
        const label = isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
        btn.setAttribute('aria-label', label);
        btn.setAttribute('title', label);
        if (iconMoon) iconMoon.classList.toggle('hidden', isDark);
        if (iconSun) iconSun.classList.toggle('hidden', !isDark);
    };

    syncState();
    btn.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
            localStorage.setItem('gm_theme', isDark ? 'dark' : 'light');
        } catch (e) {}
        syncState();
    });
}

function initMobileNav() {
    const toggle = document.getElementById('mobile-nav-toggle');
    const drawer = document.getElementById('mobile-nav-drawer');
    if (!toggle || !drawer) return;

    const closeDrawer = () => {
        drawer.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = !drawer.classList.contains('hidden');
        drawer.classList.toggle('hidden', isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
            toggle.focus();
        }
    });
}

function initLenisAndGsap() {
    if (typeof Lenis === 'undefined') return;

    const lenis = new Lenis({
        lerp: 0.1,
        smoothWheel: true,
    });
    window.gedhangLenis = lenis;

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
    } else {
        const raf = (time) => {
            lenis.raf(time);
            requestAnimationFrame(raf);
        };
        requestAnimationFrame(raf);
    }
}

function initWordReveal() {
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

    document.querySelectorAll('[data-animate="words"]').forEach((heading) => {
        const originalText = heading.textContent.trim();
        if (!originalText) return;

        heading.setAttribute('aria-label', originalText);
        const words = originalText.split(/\s+/);

        heading.innerHTML = words
            .map(
                (word) =>
                    `<span class="inline-block overflow-hidden align-bottom mr-[0.26em]"><span class="word-inner inline-block" aria-hidden="true">${escapeHtml(word)}</span></span>`
            )
            .join('');

        const targets = heading.querySelectorAll('.word-inner');
        gsap.from(targets, {
            yPercent: 105,
            opacity: 0,
            duration: 0.5,
            stagger: 0.045,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: heading,
                start: 'top 90%',
                once: true,
            },
        });
    });
}

function initMotionCards() {
    if (typeof window.Motion === 'undefined') return;
    const { animate, inView, hover } = window.Motion;

    const attachHoverLift = (target) => {
        hover(target, (element) => {
            animate(element, { y: -4, scale: 1.01 }, { duration: 0.18 });
            return () => animate(element, { y: 0, scale: 1 }, { duration: 0.18 });
        });
    };

    document.querySelectorAll('[data-animate="card"]').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(14px)';

        inView(
            card,
            () => {
                if (card.dataset.revealed === '1') return;
                card.dataset.revealed = '1';

                animate(
                    card,
                    { opacity: 1, y: 0 },
                    { duration: 0.38, delay: Math.min((index % 4) * 0.05, 0.15), easing: 'ease-out' }
                );
            },
            { amount: 0.1 }
        );

        attachHoverLift(card);
    });

    document.querySelectorAll('[data-animate="hover"]').forEach((el) => {
        attachHoverLift(el);
    });
}

function initHorizontalScrollButtons() {
    document.querySelectorAll('[data-scroll-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-scroll-target');
            const direction = btn.getAttribute('data-scroll-dir') === 'prev' ? -280 : 280;
            const strip = document.getElementById(targetId);
            if (strip) {
                strip.scrollBy({ left: direction, behavior: 'smooth' });
            }
        });
    });
}

function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
    return text.replace(/[&<>"']/g, (char) => map[char]);
}
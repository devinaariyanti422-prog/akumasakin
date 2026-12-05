import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, inView, hover } from 'motion';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ============================================================================
 * 1. LENIS SMOOTH SCROLL (lenis.dev) + Sinkronisasi dengan GSAP ScrollTrigger
 * ========================================================================== */
function initLenis() {
    if (prefersReducedMotion) return null;

    const lenis = new Lenis({
        duration: 1.25,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        wheelMultiplier: 0.95,
        touchMultiplier: 1.5,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // Smooth anchor navigation
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                lenis.scrollTo(target, { offset: -96 });
            }
        });
    });

    return lenis;
}

/* ============================================================================
 * 2. GSAP + SCROLLTRIGGER (gsap.com) — Judul muncul per kata saat discroll
 * ========================================================================== */
function splitElementIntoWords(el) {
    if (el.dataset.splitReady === 'true') return el.querySelectorAll('.word-inner');

    const walk = (node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            const text = node.textContent;
            if (!text || !text.trim()) return;

            const fragment = document.createDocumentFragment();
            const tokens = text.split(/(\s+)/);

            tokens.forEach((token) => {
                if (!token) return;
                if (/^\s+$/.test(token)) {
                    fragment.appendChild(document.createTextNode(token));
                } else {
                    const mask = document.createElement('span');
                    mask.className = 'word-mask';
                    const inner = document.createElement('span');
                    inner.className = 'word-inner';
                    inner.textContent = token;
                    mask.appendChild(inner);
                    fragment.appendChild(mask);
                }
            });

            node.parentNode.replaceChild(fragment, node);
        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
            Array.from(node.childNodes).forEach(walk);
        }
    };

    Array.from(el.childNodes).forEach(walk);
    el.dataset.splitReady = 'true';

    return el.querySelectorAll('.word-inner');
}

function initGsapWordReveals() {
    const headings = document.querySelectorAll('[data-split-words]');
    if (!headings.length) return;

    headings.forEach((el) => {
        const words = splitElementIntoWords(el);
        if (!words.length) return;

        if (prefersReducedMotion) return;

        const isHero = el.hasAttribute('data-hero-reveal');

        gsap.set(words, {
            yPercent: 115,
            opacity: 0,
        });

        const animConfig = {
            yPercent: 0,
            opacity: 1,
            duration: 0.95,
            stagger: 0.065,
            ease: 'power3.out',
            clearProps: 'transform',
        };

        if (isHero) {
            gsap.to(words, {
                ...animConfig,
                delay: 0.15,
            });
        } else {
            gsap.to(words, {
                ...animConfig,
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            });
        }
    });

    // Gold hairline rule draw-in via GSAP ScrollTrigger
    document.querySelectorAll('[data-gold-rule]').forEach((rule) => {
        if (prefersReducedMotion) return;

        gsap.fromTo(
            rule,
            { scaleX: 0, transformOrigin: 'center center' },
            {
                scaleX: 1,
                duration: 1.0,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: rule,
                    start: 'top 90%',
                    once: true,
                },
            }
        );
    });

    // Subtle GSAP editorial fade for sub-copy / kickers
    document.querySelectorAll('[data-gsap-fade]').forEach((el) => {
        if (prefersReducedMotion) return;

        const isHero = el.hasAttribute('data-hero-reveal');
        gsap.fromTo(
            el,
            { opacity: 0, y: 18 },
            {
                opacity: 1,
                y: 0,
                duration: 0.85,
                delay: isHero ? 0.35 : 0.08,
                ease: 'power2.out',
                scrollTrigger: isHero
                    ? undefined
                    : {
                          trigger: el,
                          start: 'top 90%',
                          once: true,
                      },
            }
        );
    });
}

/* ============================================================================
 * 3. MOTION (motion.dev) — Animasi masuk card & hover yang halus dan elegan
 * ========================================================================== */
function initMotionCards() {
    const cards = document.querySelectorAll('[data-motion-card]');
    if (!cards.length || prefersReducedMotion) return;

    cards.forEach((card, idx) => {
        // Stagger delay berdasarkan posisi kolom (maks 3-4 item per baris)
        const staggerDelay = (idx % 3) * 0.08;

        // Kondisi awal sebelum masuk viewport
        card.style.opacity = '0';
        card.style.transform = 'translateY(28px) scale(0.985)';

        // Animasi masuk card saat terlihat di layar (Motion inView + animate)
        inView(
            card,
            () => {
                animate(
                    card,
                    {
                        opacity: [0, 1],
                        y: [28, 0],
                        scale: [0.985, 1],
                    },
                    {
                        duration: 0.72,
                        delay: staggerDelay,
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            },
            { amount: 0.12 }
        );

        // Animasi hover card + zoom halus pada foto di dalam card (Motion hover + animate)
        const img = card.querySelector('[data-motion-img]');

        hover(card, () => {
            animate(
                card,
                { y: -6 },
                { duration: 0.38, ease: [0.22, 1, 0.36, 1] }
            );
            if (img) {
                animate(
                    img,
                    { scale: 1.06 },
                    { duration: 0.6, ease: [0.22, 1, 0.36, 1] }
                );
            }

            return () => {
                animate(
                    card,
                    { y: 0 },
                    { duration: 0.38, ease: [0.22, 1, 0.36, 1] }
                );
                if (img) {
                    animate(
                        img,
                        { scale: 1 },
                        { duration: 0.5, ease: [0.22, 1, 0.36, 1] }
                    );
                }
            };
        });
    });

    // Subtle Motion hover lift untuk tombol utama
    document.querySelectorAll('[data-motion-btn]').forEach((btn) => {
        hover(btn, () => {
            animate(btn, { y: -2 }, { duration: 0.25, ease: [0.22, 1, 0.36, 1] });
            return () => {
                animate(btn, { y: 0 }, { duration: 0.25, ease: [0.22, 1, 0.36, 1] });
            };
        });
    });
}

/* ============================================================================
 * INIT ALL
 * ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    initLenis();
    initGsapWordReveals();
    initMotionCards();

    // Hamburger menu toggle untuk mobile
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-nav-menu');
    const iconOpen   = document.getElementById('hamburger-icon-open');
    const iconClose  = document.getElementById('hamburger-icon-close');

    if (menuToggle && mobileMenu) {
        const setMenuOpen = (isOpen) => {
            mobileMenu.classList.toggle('hidden', !isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            if (iconOpen) iconOpen.classList.toggle('hidden', isOpen);
            if (iconClose) iconClose.classList.toggle('hidden', !isOpen);
        };

        menuToggle.addEventListener('click', () => {
            const willOpen = mobileMenu.classList.contains('hidden');
            setMenuOpen(willOpen);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setMenuOpen(false);
        });
    }

    // Quantity +/- stepper pada halaman Menu
    document.querySelectorAll('[data-qty-minus]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input[type="number"]');
            if (input) input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
        });
    });
    document.querySelectorAll('[data-qty-plus]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input[type="number"]');
            if (input) input.value = Math.min(500, (parseInt(input.value, 10) || 1) + 1);
        });
    });

    // Refresh ScrollTrigger setelah font & gambar siap
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });
});

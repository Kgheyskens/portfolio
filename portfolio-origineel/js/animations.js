// ─────────────────────────────────────────────────────────────────────────────
// Progressive-enhancement animation layer (Anime.js + Motion).
// Everything here is additive: it never hides content by default and always
// feature-detects, so a blocked CDN or JS-off simply means "no extra motion",
// never a broken page.
// ─────────────────────────────────────────────────────────────────────────────
(function () {
    function prefersReducedMotion() {
        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    // ── Deep-link scroll (page loads with a #hash, e.g. a "Read My Story" link) ──
    // Relying on the browser's native fragment scroll is unreliable here: with
    // scroll-smooth on <html>, that jump can get cancelled by layout still
    // settling right after load (reveal animations, images, the hero canvas),
    // leaving the page stuck at the top. Scrolling explicitly, once, after
    // load sidesteps that. Uses instant behavior so it isn't fighting the same
    // layout-shift problem all over again.
    function initDeepLinkScroll() {
        if (!window.location.hash) return;
        let target;
        try { target = document.querySelector(window.location.hash); } catch (e) { return; }
        if (!target) return;
        window.addEventListener('load', function () {
            setTimeout(function () {
                target.scrollIntoView({ behavior: 'instant', block: 'start' });
            }, 50);
        });
    }

    // ── Hero entrance (home page only) ──────────────────────────────────────
    function initHeroIntro() {
        if (window.CURRENT_PAGE !== 'home' || prefersReducedMotion() || !window.Motion) return;
        const line = document.querySelector('.hero-line');
        const letters = document.querySelectorAll('.hero-letter');
        const hint = document.querySelector('.hero-scroll-hint');

        if (line) {
            window.Motion.animate(
                line,
                { opacity: [0, 1], y: [20, 0], filter: ['blur(6px)', 'blur(0px)'] },
                { duration: 0.7, easing: [0.16, 1, 0.3, 1] }
            );
        }
        if (letters.length) {
            window.Motion.animate(
                letters,
                { opacity: [0, 1], y: [30, 0], rotate: [8, 0], scale: [0.6, 1] },
                { delay: window.Motion.stagger(0.045, { start: 0.35 }), duration: 0.6, easing: [0.34, 1.56, 0.64, 1] }
            );
        }
        if (hint) {
            window.Motion.animate(
                hint,
                { opacity: [0, 1], y: [18, 0] },
                { delay: 1.2, duration: 0.6, easing: [0.16, 1, 0.3, 1] }
            );
        }
    }

    // ── Hero particle field (home page only) ────────────────────────────────
    // Small drifting "stardust" pixels on a <canvas> behind the hero text.
    // Particles gently wander and wrap around the edges; the ones near the
    // cursor get nudged away, then drift back on their own. Pauses via
    // IntersectionObserver (scrolled out of view) and visibilitychange (tab
    // hidden) so the rAF loop never runs for nothing. Reduced-motion draws
    // one static frame — no loop, no mouse tracking.
    function initHeroParticles() {
        if (window.CURRENT_PAGE !== 'home') return;
        const canvas = document.getElementById('hero-particles');
        if (!canvas || !canvas.getContext) return;
        const ctx = canvas.getContext('2d');
        const container = canvas.parentElement;
        const reduced = prefersReducedMotion();

        let width = 0, height = 0, dpr = 1;
        let particles = [];
        let mouseX = -9999, mouseY = -9999;
        let running = false;
        let rafId = null;

        const DENSITY = 3500; // px^2 per particle
        const MAX_PARTICLES = 440;
        const REPEL_RADIUS = 110;
        const REPEL_STRENGTH = 2.2;
        // Two tone sets. Dark mode: bright cool dots on a dark background
        // (~12:1 contrast). Light mode background is pale cyan (#dcf1f7,
        // luminance ~0.84), so anything mid-toned (even "dark" amber/blue)
        // still sits too close to it. Go near-black slate plus a deep
        // brand blue, both with solid contrast against the background.
        const TONES_DARK = ['98,181,229', '150,201,199'];
        const TONES_LIGHT = ['30,41,59', '44,106,160'];

        function makeParticles() {
            const count = Math.min(MAX_PARTICLES, Math.max(24, Math.floor((width * height) / DENSITY)));
            particles = new Array(count).fill(0).map(function () {
                return {
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.15,
                    vy: (Math.random() - 0.5) * 0.15,
                    size: Math.random() < 0.8 ? (Math.random() * 1.4 + 1) : (Math.random() * 1.6 + 2),
                    phase: Math.random() * Math.PI * 2,
                    toneIndex: Math.random() < 0.5 ? 0 : 1,
                };
            });
        }

        function resize() {
            const rect = container.getBoundingClientRect();
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = rect.width;
            height = rect.height;
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            makeParticles();
        }

        function drawFrame(t) {
            ctx.clearRect(0, 0, width, height);
            const isDark = document.documentElement.classList.contains('dark');
            const tones = isDark ? TONES_DARK : TONES_LIGHT;
            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];

                if (!reduced) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x < -5) p.x = width + 5; else if (p.x > width + 5) p.x = -5;
                    if (p.y < -5) p.y = height + 5; else if (p.y > height + 5) p.y = -5;

                    const dx = p.x - mouseX;
                    const dy = p.y - mouseY;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < REPEL_RADIUS && dist > 0.01) {
                        const force = (1 - dist / REPEL_RADIUS) * REPEL_STRENGTH;
                        p.x += (dx / dist) * force;
                        p.y += (dy / dist) * force;
                    }
                }

                const twinkle = reduced
                    ? 0.6
                    : (isDark ? 0.4 : 0.8) + (isDark ? 0.4 : 0.15) * Math.sin(t / 900 + p.phase);
                ctx.fillStyle = 'rgba(' + tones[p.toneIndex] + ',' + twinkle + ')';
                const drawSize = isDark ? p.size : p.size + 1;
                ctx.fillRect(p.x, p.y, drawSize, drawSize);
            }
        }

        function loop(t) {
            if (!running) return;
            drawFrame(t);
            rafId = requestAnimationFrame(loop);
        }

        function start() {
            if (running) return;
            running = true;
            rafId = requestAnimationFrame(loop);
        }

        function stop() {
            running = false;
            if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
        }

        resize();
        if (reduced) {
            drawFrame(0);
        } else {
            let inView = true;
            start();
            document.addEventListener('pointermove', function (e) {
                const rect = container.getBoundingClientRect();
                mouseX = e.clientX - rect.left;
                mouseY = e.clientY - rect.top;
            }, { passive: true });

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) stop(); else if (inView) start();
            });

            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    inView = entries[0].isIntersecting;
                    if (inView && !document.hidden) start(); else stop();
                }).observe(container);
            }

            let resizeTimer = null;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(resize, 200);
            });
        }
    }

    // ── Spotlight hover glow on cards (single delegated listener) ──────────
    function initSpotlight() {
        if (prefersReducedMotion()) return;
        let ticking = false;
        let lastEvent = null;

        function apply() {
            ticking = false;
            if (!lastEvent || !(lastEvent.target instanceof Element)) return;
            const card = lastEvent.target.closest('.glass-card, .spotlight-card');
            if (!card) return;
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--spot-x', (lastEvent.clientX - rect.left) + 'px');
            card.style.setProperty('--spot-y', (lastEvent.clientY - rect.top) + 'px');
        }

        document.addEventListener('pointermove', function (e) {
            lastEvent = e;
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(apply);
            }
        }, { passive: true });
    }

    // ── Subtle tilt on image-forward cards (opt-in via .tilt-card) ─────────
    // A CSS `transition` on .tilt-card (see input.css) smooths every direct
    // style write below — no per-frame animation-library calls, so rapid
    // mouse movement never stacks up competing animations (that was the
    // cause of visible stutter in an earlier version of this effect).
    function initTiltCards() {
        if (prefersReducedMotion()) return;
        document.querySelectorAll('.tilt-card').forEach(function (card) {
            let rect = null;
            let raf = null;
            let lastEvent = null;
            card.style.transformStyle = 'preserve-3d';

            function apply() {
                raf = null;
                if (!rect || !lastEvent) return;
                const relX = (lastEvent.clientX - rect.left) / rect.width - 0.5;
                const relY = (lastEvent.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = 'perspective(800px) rotateY(' + (relX * 6) + 'deg) rotateX(' + (relY * -6) + 'deg) scale(1.015)';
            }

            card.addEventListener('pointerenter', function () {
                rect = card.getBoundingClientRect();
            });
            card.addEventListener('pointermove', function (e) {
                lastEvent = e;
                if (raf === null) raf = requestAnimationFrame(apply);
            });
            card.addEventListener('pointerleave', function () {
                rect = null;
                if (raf !== null) { cancelAnimationFrame(raf); raf = null; }
                card.style.transform = '';
            });
        });
    }

    // ── Scroll-in stagger for a grid of items (used by the creations page) ─
    window.staggerReveal = function (containerSelector, itemSelector) {
        const container = document.querySelector(containerSelector);
        if (!container) return;
        const items = container.querySelectorAll(itemSelector);
        if (!items.length) return;

        if (prefersReducedMotion() || !window.Motion) return;

        items.forEach(function (el) { el.style.opacity = '0'; });
        window.Motion.inView(container, function () {
            window.Motion.animate(
                items,
                { opacity: [0, 1], y: [20, 0] },
                { delay: window.Motion.stagger(0.06), duration: 0.5, easing: [0.16, 1, 0.3, 1] }
            );
        }, { amount: 0.1 });
    };

    document.addEventListener('DOMContentLoaded', function () {
        initDeepLinkScroll();
        initHeroIntro();
        initHeroParticles();
        initSpotlight();
        initTiltCards();
    });
})();

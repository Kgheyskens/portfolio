// ─────────────────────────────────────────────────────────────────────────────
// Sketchbook details, on every page.
//  - .kg-draw images "draw themselves" when they scroll into view (css: .kg-draw):
//    pencil frame → grey hatched sketch → colour. Each image plays once.
//  - [data-filter] buttons filter [data-cat] items (used on /creations and /projects).
//  - [data-cue] links hide themselves once their target is in view (project page).
//  - [data-loop] photo rows go round and round: swipe on a phone, drag with the mouse or use the
//    arrow keys. The next photo always peeks in, so you can see there are more.
//  - [data-write] timelines (About · My story) are written while you scroll: the pencil line
//    grows with the scroll position, and each step is written when it comes into view:
//    the year in handwriting, then the title and text typed letter by letter. Once each.
// ─────────────────────────────────────────────────────────────────────────────
(function () {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

    function initDraw(root) {
        const items = (root || document).querySelectorAll('.kg-draw:not(.is-drawn)');
        if (!items.length) return;
        if (reduced || !('IntersectionObserver' in window)) {
            items.forEach((el) => el.classList.add('is-drawn', 'is-done'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (!en.isIntersecting) return;
                const el = en.target;
                io.unobserve(el);
                const img = el.querySelector('img');
                const go = () => {
                    el.classList.add('is-drawn');
                    img.addEventListener('animationend', () => el.classList.add('is-done'), { once: true });
                };
                // wait for the photo itself, so the drawing never runs on an empty frame
                if (img.complete) go(); else img.addEventListener('load', go, { once: true });
            });
        }, { threshold: 0.25 });
        items.forEach((el) => io.observe(el));
    }

    function initFilters() {
        document.querySelectorAll('[data-filter-group]').forEach((group) => {
            const target = document.querySelector(group.dataset.filterGroup);
            const buttons = group.querySelectorAll('[data-filter]');
            const status = group.querySelector('[data-filter-status]');
            // empty state: shown when a filter matches nothing (e.g. an old link /creations?cat=video)
            const empty = document.querySelector('[data-filter-empty]');
            const all = group.querySelector('[data-filter="all"]');
            empty?.querySelector('[data-filter-reset]')?.addEventListener('click', () => { all.click(); all.focus(); });
            const apply = (f, btn) => {
                buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
                let shown = 0;
                target.querySelectorAll('[data-cat]').forEach((item) => {
                    const show = f === 'all' || item.dataset.cat === f;
                    item.hidden = !show;
                    if (show) shown++;
                });
                if (status) status.textContent = status.dataset.template.replace('{n}', shown);
                if (empty) empty.hidden = shown > 0;
                // newly visible images draw themselves too
                initDraw(target);
                const url = new URL(location.href);
                if (f === 'all') url.searchParams.delete('cat'); else url.searchParams.set('cat', f);
                history.replaceState(null, '', url);
            };
            buttons.forEach((btn) => btn.addEventListener('click', () => apply(btn.dataset.filter, btn)));
            // a link like /creations?cat=food opens with that filter; an unknown one shows the empty state
            const start = new URL(location.href).searchParams.get('cat');
            if (start) apply(start, group.querySelector(`[data-filter="${CSS.escape(start)}"]`));
        });
    }

    function initWrite() {
        document.querySelectorAll('[data-write]').forEach((list) => {
            if (reduced || !('IntersectionObserver' in window)) return;
            list.classList.add('is-writing');
            // every title and paragraph of a step gets: a typed part, a blinking cursor and the
            // rest of the text (invisible, so the layout never jumps). Screen readers get the
            // full text from a hidden copy.
            const steps = [...list.querySelectorAll(':scope > li')].map((li) => {
                const parts = [...li.querySelectorAll('h3, p:not(.kg-year)')].map((el) => {
                    const text = el.textContent;
                    el.textContent = '';
                    const sr = document.createElement('span');
                    sr.className = 'sr-only';
                    sr.textContent = text;
                    const typed = document.createElement('span');
                    const rest = document.createElement('span');
                    typed.setAttribute('aria-hidden', 'true');
                    rest.setAttribute('aria-hidden', 'true');
                    rest.className = 'kg-type-rest';
                    rest.textContent = text;
                    el.append(sr, typed, rest);
                    return { el, text, typed, rest };
                });
                return { li, parts };
            });
            const caret = document.createElement('span');
            caret.className = 'kg-caret';
            caret.setAttribute('aria-hidden', 'true');
            let queue = Promise.resolve();

            function type(step) {
                const total = step.parts.reduce((n, p) => n + p.text.length, 0);
                const cps = Math.max(180, total / 1.6); // letters per second: fast, long steps even faster
                // never behind the reader: whatever has scrolled past the reading line is typed at once
                const scrolled = () => {
                    const r = step.li.getBoundingClientRect();
                    return Math.max(0, Math.min(1, (innerHeight * 0.7 - r.top) / Math.max(1, r.height)));
                };
                return new Promise((done) => {
                    let typed = 0, last = performance.now();
                    const frame = (now) => {
                        typed = Math.max(typed + ((now - last) / 1000) * cps, scrolled() * total);
                        last = now;
                        // spread the typed letters over the title and paragraphs
                        let left = Math.floor(typed), current = null;
                        for (const p of step.parts) {
                            const n = Math.min(p.text.length, left);
                            left -= n;
                            if (p.typed.textContent.length !== n) {
                                p.typed.textContent = p.text.slice(0, n);
                                p.rest.textContent = p.text.slice(n);
                            }
                            if (!current && n < p.text.length) current = p;
                        }
                        if (!current) { caret.remove(); done(); return; }
                        if (caret.nextSibling !== current.rest) current.el.insertBefore(caret, current.rest);
                        requestAnimationFrame(frame);
                    };
                    requestAnimationFrame(frame);
                });
            }

            // a step in view also writes every step above it that was skipped (e.g. after a jump
            // or a fast scroll); those are past the reading line, so they appear at once
            const io = new IntersectionObserver((entries) => entries.forEach((en) => {
                if (!en.isIntersecting) return;
                const upTo = steps.findIndex((s) => s.li === en.target);
                steps.slice(0, upTo + 1).forEach((step) => {
                    if (step.started) return;
                    step.started = true;
                    io.unobserve(step.li);
                    // steps type one after the other, after the year has been written
                    queue = queue.then(() => {
                        step.li.classList.add('is-written');
                        return new Promise((r) => setTimeout(r, 200)).then(() => type(step));
                    });
                });
            }), { rootMargin: '0% 0% -15% 0%' });
            steps.forEach((s) => io.observe(s.li));
            // the pencil line follows the scroll position
            let queued = false;
            const line = () => {
                queued = false;
                const r = list.getBoundingClientRect();
                const k = (innerHeight * 0.8 - r.top) / r.height;
                list.style.setProperty('--kg-progress', Math.max(0, Math.min(1, k)).toFixed(3));
            };
            const onScroll = () => { if (!queued) { queued = true; requestAnimationFrame(line); } };
            addEventListener('scroll', onScroll, { passive: true });
            addEventListener('resize', onScroll);
            line();
        });
    }

    // [data-cue] (project page): "the story continues" stays visible
    // until the first heading of the part it points to is on screen, then it fades away.
    function initCue() {
        document.querySelectorAll('[data-cue]').forEach((cue) => {
            const target = document.querySelector(cue.dataset.cue);
            if (!target) return;
            let queued = false;
            const update = () => {
                queued = false;
                cue.classList.toggle('is-gone', target.getBoundingClientRect().top < innerHeight - 80);
            };
            addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(update); } }, { passive: true });
            addEventListener('resize', update);
            update();
        });
    }

    function initLoops() {
        document.querySelectorAll('[data-loop]').forEach((row) => {
            const items = [...row.children];
            if (items.length < 2) return;
            // one copy of every photo before and after, so there is always one more to swipe to.
            // The copies are only for looks: hidden for screen readers, a click opens the real photo.
            const copy = (el) => {
                const c = el.cloneNode(true);
                c.setAttribute('aria-hidden', 'true');
                c.querySelectorAll('img').forEach((img) => { img.setAttribute('data-no-zoom', ''); img.removeAttribute('loading'); });
                c.addEventListener('click', () => el.querySelector('img')?.click());
                return c;
            };
            row.prepend(...items.map(copy));
            row.append(...items.map(copy));
            const n = items.length;
            const set = () => row.children[n * 2].offsetLeft - row.children[n].offsetLeft;
            const centre = (el) => el.offsetLeft + el.offsetWidth / 2 - row.clientWidth / 2;
            const home = () => { row.scrollLeft = centre(row.children[n]); };
            home();
            addEventListener('resize', home);
            addEventListener('load', home);

            // when it comes to rest on a copy, jump (invisibly) to the same photo in the middle set
            const settle = () => {
                if (dragging) return;
                const w = set(), lo = centre(row.children[n]) - row.clientWidth / 2;
                if (row.scrollLeft < lo) row.scrollLeft += w;
                else if (row.scrollLeft >= lo + w) row.scrollLeft -= w;
            };
            let t = 0;
            row.addEventListener('scroll', () => { clearTimeout(t); t = setTimeout(settle, 140); }, { passive: true });

            // drag with the mouse (touch scrolls by itself)
            let dragging = false, startX = 0, startLeft = 0, moved = 0;
            // the row only takes over the mouse once you really drag: a plain click still reaches the photo
            let pressed = false, pointer = 0;
            row.addEventListener('pointerdown', (e) => {
                if (e.pointerType !== 'mouse' || e.button !== 0) return;
                pressed = true; moved = 0; startX = e.clientX; startLeft = row.scrollLeft; pointer = e.pointerId;
            });
            row.addEventListener('pointermove', (e) => {
                if (!pressed) return;
                moved = Math.max(moved, Math.abs(e.clientX - startX));
                if (!dragging && moved > 6) {
                    dragging = true;
                    row.classList.add('is-dragging');
                    row.setPointerCapture(pointer);
                }
                if (dragging) row.scrollLeft = startLeft - (e.clientX - startX);
            });
            const stop = () => {
                pressed = false;
                if (!dragging) return;
                dragging = false;
                // snap to the photo nearest the middle
                const mid = row.scrollLeft + row.clientWidth / 2;
                const near = [...row.children].reduce((a, b) => (Math.abs(b.offsetLeft + b.offsetWidth / 2 - mid) < Math.abs(a.offsetLeft + a.offsetWidth / 2 - mid) ? b : a));
                row.classList.remove('is-dragging');
                row.scrollTo({ left: centre(near), behavior: reduced ? 'auto' : 'smooth' });
            };
            row.addEventListener('pointerup', stop);
            row.addEventListener('pointercancel', stop);
            // a drag is not a click: do not open the photo
            row.addEventListener('click', (e) => { if (moved > 6) { e.preventDefault(); e.stopPropagation(); moved = 0; } }, true);
            row.addEventListener('dragstart', (e) => e.preventDefault());
        });
    }

    // ── "swipe for more" under a row that scrolls sideways on a phone ([data-swipe-hint]) ──
    // Only shown when the row really is wider than the screen, and gone once you swiped to the end.
    function initSwipeHints() {
        document.querySelectorAll('[data-swipe-hint]').forEach((row) => {
            const hint = document.createElement('p');
            hint.className = 'kg-swipe-hint is-end';
            hint.setAttribute('aria-hidden', 'true');
            hint.append(row.dataset.swipeHint + ' ');
            const arrow = document.createElement('span');
            arrow.textContent = '→';
            hint.append(arrow);
            row.after(hint);
            const check = () => {
                hint.hidden = row.scrollWidth <= row.clientWidth + 2;
                hint.classList.toggle('is-used', row.scrollLeft + row.clientWidth >= row.scrollWidth - 8);
            };
            row.addEventListener('scroll', check, { passive: true });
            addEventListener('resize', check);
            check();
        });
    }

    document.addEventListener('DOMContentLoaded', () => { initFilters(); initDraw(); initWrite(); initCue(); initLoops(); initSwipeHints(); });
})();

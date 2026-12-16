// ─────────────────────────────────────────────────────────────────────────────
// Skills on the CV, as one machine (needs js/gears.js for the gear geometry).
//  - [data-skillgears]  a train of real gears, one per thing I can build (bigger = more projects).
//    Tap a gear: the whole train turns and its sheet shows. /cv#stack-plc opens that one.
//  - [data-belt]        "How I work": a conveyor belt driven by the same train. It moves when
//    you scroll, when you pick a gear, and keeps running after you tap a pulley (tap again to stop).
//  - [data-school]      "Basics at school": tabs with one panel, its gear turns when you switch.
//  - [data-drawer]      a tool opens a side panel with its projects (from the right on a laptop,
//    from below on a phone). Close it (✕, Esc, or beside it) and you are where you were.
//    Without JS these are plain links to /projects?tool=...
// One angle drives everything: scroll position + the extra turns from taps.
// ─────────────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const G = window.kgGear;
    const box = document.querySelector('[data-skillgears]');
    if (!G || !box) return;
    const NS = 'http://www.w3.org/2000/svg';
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const el = (tag, attrs = {}) => { const e = document.createElementNS(NS, tag); for (const k in attrs) e.setAttribute(k, attrs[k]); return e; };
    const tip = (g, m) => g.r + G.ADD * m;
    const clash = (a, b, m) => Math.hypot(a.x - b.x, a.y - b.y) < tip(a, m) + tip(b, m) + m * 0.8;
    const hubR = (g, m) => g.r - G.DED * m - m * 1.2;
    function drawGear(g, m, cls, hub) {
        const grp = el('g', { class: cls, transform: `translate(${g.x.toFixed(2)} ${g.y.toFixed(2)})` });
        const rot = el('g');
        rot.append(el('path', { class: 'kg-sg-body', d: G.toPath(G.outline(g.n, m)) }));
        rot.append(el('path', { class: 'kg-sg-hole', d: G.toPath(G.circle(hub ? hubR(g, m) : Math.max(m * 1.2, g.r * 0.18), 40)) }));
        grp.append(rot);
        g.rot = rot;
        return grp;
    }

    box.classList.add('is-js');
    const svg = box.querySelector('svg');
    const sheets = [...box.querySelectorAll('[data-gear-n]')];
    const spec = sheets.map((s) => ({ id: s.id, n: +s.dataset.gearN, label: s.dataset.gearLabel }));
    let train = [], m = 6, extra = 0, chosen = Math.max(0, sheets.findIndex((s) => '#' + s.id === location.hash));

    // ── the train: a zigzag that fits the width, turning down at the edge ──
    function build() {
        svg.textContent = '';
        const W = svg.parentElement.clientWidth;
        m = W < 480 ? 4.4 : 6.5;
        const gears = [];
        let dir = 1;
        const top = Math.max(...spec.map((q) => m * q.n / 2)) * 1.25 + m * 2;
        spec.forEach((s, i) => {
            const r = m * s.n / 2;
            if (!i) { gears.push({ ...s, r, x: r + m * 2, y: top }); return; }
            const p = gears[i - 1], d = p.r + r, zig = i % 2 ? 28 : -28;
            const tries = dir > 0 ? [zig, -zig, 0, 50, -50, 90, 70, 110] : [180 - zig, 180 + zig, 180, 130, 230, 90, 110, 70];
            let ok = null;
            for (const a of tries) {
                const t = a * Math.PI / 180;
                // two gears touch on their pitch circles: centres exactly r1 + r2 apart
                const g = { ...s, r, x: p.x + Math.cos(t) * d, y: p.y + Math.sin(t) * d, parent: i - 1, theta: t };
                if (g.x - tip(g, m) < 0 || g.x + tip(g, m) > W || g.y - tip(g, m) < 0) continue;
                if (gears.slice(0, -1).some((o) => clash(o, g, m))) continue;
                ok = g;
                if (a === 90 || a === 70 || a === 110) dir = -dir;
                break;
            }
            gears.push(ok || { ...s, r, x: p.x, y: p.y + d, parent: i - 1, theta: Math.PI / 2 });
        });
        const H = Math.max(...gears.map((g) => g.y + tip(g, m))) + m * 2;
        svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
        gears.forEach((g, i) => {
            const grp = drawGear(g, m, 'kg-sg-pick', true);
            grp.setAttribute('tabindex', '0');
            grp.setAttribute('role', 'button');
            grp.setAttribute('aria-label', g.label);
            grp.setAttribute('aria-controls', g.id);
            const hub = hubR(g, m), label = el('text', { 'font-size': Math.min(20, (hub * 1.8) / (g.label.length * 0.5)).toFixed(1) });
            label.textContent = g.label;
            grp.append(label);
            grp.addEventListener('click', () => choose(i, true));
            grp.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); choose(i, true); } });
            svg.append(grp);
        });
        train = gears;
        choose(chosen, false);
        turn();
    }

    // ── everything turns from one angle ──
    const belt = document.querySelector('[data-belt]');
    const items = belt?.querySelector('.kg-belt-items');
    const pm = 2.6, pn = 14, pr = pm * pn / 2;
    let period = 0; // the length of one copy of the belt, measured on first use and after a resize
    const pulleys = belt ? [...belt.querySelectorAll('.kg-pulley svg')].map((sv) => {
        const t = pr + pm * 1.2;
        sv.setAttribute('viewBox', `${-t} ${-t} ${t * 2} ${t * 2}`);
        sv.append(drawGear({ n: pn, r: pr, x: 0, y: 0 }, pm, 'kg-sg-pulley'));
        return sv;
    }) : [];
    function turn() {
        const a = (reduced ? 0 : scrollY * 0.003) + extra;
        if (train.length) {
            const ang = G.angles(train, a);
            train.forEach((g, i) => g.rot.setAttribute('transform', `rotate(${(ang[i] * 180 / Math.PI).toFixed(2)})`));
        }
        if (items && pulleys.length) {
            // the belt moves as far as the rim of its pulley turns: angle × radius (in screen pixels)
            const rimPx = pulleys[0].clientWidth / 2 * (pr / (pr + pm * 1.2));
            // one round = from a box to the same box in the next copy (measured, so it never jumps)
            if (!period) { const k = items.children; period = k[k.length / 3].offsetLeft - k[0].offsetLeft; }
            const set = period;
            const px = ((a * rimPx) % set + set) % set;
            items.style.transform = `translateX(${(-set - px).toFixed(1)}px)`;
            pulleys.forEach((sv) => sv.lastChild.firstChild.setAttribute('transform', `rotate(${(a * 180 / Math.PI).toFixed(2)})`));
        }
    }
    // an extra turn, eased (instant with reduced motion)
    function push(by) {
        const from = extra, to = extra + by, t0 = performance.now();
        if (reduced) { extra = to; turn(); return; }
        const step = (t) => {
            const k = Math.min(1, (t - t0) / 900), e = 1 - Math.pow(1 - k, 3);
            extra = from + (to - from) * e;
            turn();
            if (k < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }
    function choose(i, animate) {
        chosen = i;
        svg.querySelectorAll('.kg-sg-pick').forEach((g, k) => { g.classList.toggle('is-on', k === i); g.setAttribute('aria-pressed', String(k === i)); });
        sheets.forEach((s, k) => (s.hidden = k !== i));
        // the chosen gear makes a quarter turn, the rest of the train follows
        if (animate) push((Math.PI / 2) * (train[i].n / train[0].n));
    }
    // a pulley is the motor switch: tap once and the belt (and the whole train) keeps running, tap again to stop
    const pulleyBtns = belt ? [...belt.querySelectorAll('.kg-pulley')] : [];
    const offLabel = pulleyBtns[0]?.getAttribute('aria-label');
    let running = false, last = 0;
    const run = (t) => {
        if (!running) return;
        if (last) extra += Math.min(t - last, 50) / 1000 * 2.4; // about one turn every 2.5 seconds
        last = t;
        turn();
        requestAnimationFrame(run);
    };
    pulleyBtns.forEach((b) => b.addEventListener('click', () => {
        running = !running;
        last = 0;
        belt.classList.toggle('is-running', running);
        pulleyBtns.forEach((p) => { p.setAttribute('aria-pressed', String(running)); p.setAttribute('aria-label', running ? p.dataset.on : offLabel); });
        if (running) requestAnimationFrame(run);
    }));

    // ── school basics: tabs, the gear in the panel turns when you switch ──
    const school = document.querySelector('[data-school]');
    if (school) {
        school.classList.add('is-js');
        const tabs = [...school.querySelectorAll('[role="tab"]')], panels = [...school.querySelectorAll('[role="tabpanel"]')];
        const sg = drawGear({ n: 16, r: 2.6 * 8, x: 0, y: 0 }, 2.6, 'kg-sg-school'), sv = school.querySelector('.kg-school-panel svg'), t = 2.6 * 8 + 2.6 * 1.2;
        sv.setAttribute('viewBox', `${-t} ${-t} ${t * 2} ${t * 2}`);
        sv.append(sg);
        let ang = 0;
        const show = (i, focus) => {
            tabs.forEach((b, k) => { b.setAttribute('aria-selected', String(k === i)); b.tabIndex = k === i ? 0 : -1; });
            panels.forEach((p, k) => (p.hidden = k !== i));
            if (focus) tabs[i].focus();
            const from = ang; ang += 120;
            if (reduced) return sg.rot.setAttribute('transform', `rotate(${ang})`);
            const t0 = performance.now();
            const step = (now) => { const k = Math.min(1, (now - t0) / 700), e = 1 - Math.pow(1 - k, 3); sg.rot.setAttribute('transform', `rotate(${(from + (ang - from) * e).toFixed(1)})`); if (k < 1) requestAnimationFrame(step); };
            requestAnimationFrame(step);
        };
        tabs.forEach((b, i) => {
            b.addEventListener('click', () => show(i));
            // arrow keys move between the tabs, like any tab list
            b.addEventListener('keydown', (e) => {
                const d = { ArrowRight: 1, ArrowLeft: -1, Home: -i, End: tabs.length - 1 - i }[e.key];
                if (d === undefined) return;
                e.preventDefault();
                show((i + d + tabs.length) % tabs.length, true);
            });
        });
        show(0);
    }

    // ── the side panel with a tool's projects ──
    const dataEl = document.getElementById('kg-tool-data');
    const drawer = document.querySelector('.kg-drawer'), back = document.querySelector('.kg-drawer-back');
    if (dataEl && drawer) {
        const { tools, part } = JSON.parse(dataEl.textContent);
        // <main> is its own layer (z-10), so the panel moves to <body> to sit above the navbar
        document.body.append(back, drawer);
        let opener = null;
        const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
        const close = () => {
            drawer.classList.remove('is-open'); back.classList.remove('is-open');
            setTimeout(() => { drawer.hidden = true; back.hidden = true; }, reduced ? 0 : 300);
            document.documentElement.classList.remove('kg-no-scroll');
            opener?.focus();
        };
        document.querySelectorAll('[data-drawer]').forEach((a) => a.addEventListener('click', (e) => {
            const t = tools[a.dataset.drawer];
            if (!t) return;
            e.preventDefault();
            opener = a;
            drawer.querySelector('#kg-drawer-title').textContent = t.name;
            drawer.querySelector('[data-drawer-line]').textContent = t.count + (t.part ? ` · ${part} ${t.part}` : '');
            drawer.querySelector('[data-drawer-list]').innerHTML = t.projects.map((p) =>
                `<a class="kg-drawer-p" href="${esc(p.u)}">${p.i ? `<img src="${esc(p.i)}" alt="" data-no-zoom>` : '<span></span>'}<span><b>${esc(p.t)}</b><small>${esc(p.w)}</small></span></a>`).join('');
            drawer.querySelector('[data-drawer-page]').href = a.getAttribute('href');
            drawer.hidden = false; back.hidden = false;
            document.documentElement.classList.add('kg-no-scroll');
            requestAnimationFrame(() => { drawer.classList.add('is-open'); back.classList.add('is-open'); drawer.focus(); });
        }));
        document.querySelectorAll('[data-drawer-close]').forEach((b) => b.addEventListener('click', close));
        addEventListener('keydown', (e) => {
            if (drawer.hidden) return;
            if (e.key === 'Escape') close();
            if (e.key === 'Tab') {
                // keep focus inside the panel
                const f = [...drawer.querySelectorAll('a, button')], first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    let queued = false;
    addEventListener('scroll', () => { if (queued) return; queued = true; requestAnimationFrame(() => { queued = false; turn(); }); }, { passive: true });
    let w = innerWidth;
    addEventListener('resize', () => { period = 0; if (innerWidth !== w) { w = innerWidth; build(); } });
    build();
    document.fonts?.ready.then(() => { period = 0; build(); });
});

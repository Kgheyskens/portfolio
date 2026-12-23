// ─────────────────────────────────────────────────────────────────────────────
// Skills on the CV, as one machine (needs js/gears.js for the gear geometry).
//  - [data-skillgears]  a train of real gears, one per thing I can build (bigger = more projects).
//    Tap a gear: the whole train turns and its sheet shows. /cv#stack-plc opens that one.
//    Until you tapped one, a handwritten "tap a gear" with an arrow points at a gear and bobs now and then.
//  - [data-belt]        "My tools": a conveyor belt you move yourself, at your own pace: swipe it,
//    drag it with the mouse or scroll it sideways. It goes round, and the gears at its ends turn
//    as far as it moves. A hint ("drag the belt") nudges it once and goes when you used it.
//  - [data-drawer]      a tool opens a side panel with its projects (from the right on a laptop,
//    from below on a phone). Close it (✕, Esc, or beside it) and you are where you were.
//    Without JS these are plain links to /projects?tool=...
// The gear train turns with the page scroll plus the extra turns from taps.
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
        placeHint(W, H);
    }

    // ── the hint: a note above the train and a hand-drawn arrow that ends just outside a gear's teeth ──
    const hint = box.querySelector('.kg-gear-hint');
    let hinted = !hint;
    function placeHint(W, H) {
        if (hinted) return;
        svg.parentElement.classList.add('has-hint');
        // (an <svg> has no offsetTop, so measure the room above it)
        const pad = svg.getBoundingClientRect().top - svg.parentElement.getBoundingClientRect().top, note = hint.querySelector('span'), arrow = hint.querySelector('svg');
        hint.hidden = false;
        // point at the third gear (a big one near the top), or else the first one that is not chosen
        const target = train[2] && chosen !== 2 ? train[2] : train.find((g, i) => i !== chosen);
        const w = note.offsetWidth, h = note.offsetHeight, out = target.r + G.ADD * m;
        let nx = target.x + out * 0.55 + 64, ny = target.y - out - h - 28;
        const right = nx + w <= W;
        if (!right) nx = target.x - out * 0.55 - 64 - w;
        nx = Math.max(0, Math.min(W - w, nx));
        ny = Math.max(-pad + 2, ny);
        note.style.left = `${nx}px`;
        note.style.top = `${ny + pad}px`;
        // the line starts under the note, on the side of the gear, and curves down to the gear
        const sx = right ? nx + w * 0.3 : nx + w * 0.7, sy = ny + h + 6;
        const dx = sx - target.x, dy = sy - target.y, len = Math.hypot(dx, dy);
        const ex = target.x + dx / len * (out + 7), ey = target.y + dy / len * (out + 7);
        const bow = (right ? -1 : 1) * 0.38, cx = (sx + ex) / 2 - (ey - sy) * bow, cy = (sy + ey) / 2 + (ex - sx) * bow;
        // the arrow head follows the direction the line arrives in
        const tx = ex - cx, ty = ey - cy, tl = Math.hypot(tx, ty), ux = tx / tl, uy = ty / tl, L = 15, a = 0.5;
        const hx = (s) => ex - L * (ux * Math.cos(a) - s * uy * Math.sin(a)), hy = (s) => ey - L * (uy * Math.cos(a) + s * ux * Math.sin(a));
        arrow.setAttribute('viewBox', `0 ${-pad} ${W} ${H + pad}`);
        arrow.style.height = `${H + pad}px`;
        arrow.querySelector('.kg-gear-hint-line').setAttribute('d', `M ${sx.toFixed(1)} ${sy.toFixed(1)} Q ${cx.toFixed(1)} ${cy.toFixed(1)} ${ex.toFixed(1)} ${ey.toFixed(1)}`);
        arrow.querySelector('.kg-gear-hint-head').setAttribute('d', `M ${hx(1).toFixed(1)} ${hy(1).toFixed(1)} L ${ex.toFixed(1)} ${ey.toFixed(1)} L ${hx(-1).toFixed(1)} ${hy(-1).toFixed(1)}`);
        // it bobs along the line, towards the gear
        hint.style.setProperty('--hint-x', `${(ux * 7).toFixed(1)}px`);
        hint.style.setProperty('--hint-y', `${(uy * 7).toFixed(1)}px`);
    }
    function dropHint() {
        if (hinted) return;
        hinted = true;
        hint.classList.add('is-gone');
        setTimeout(() => { hint.hidden = true; }, 400);
    }

    // ── the gear train turns with the scroll ──
    function turn() {
        const a = (reduced ? 0 : scrollY * 0.003) + extra;
        if (train.length) {
            const ang = G.angles(train, a);
            train.forEach((g, i) => g.rot.setAttribute('transform', `rotate(${(ang[i] * 180 / Math.PI).toFixed(2)})`));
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
        if (animate) { push((Math.PI / 2) * (train[i].n / train[0].n)); dropHint(); }
    }
    // ── My tools: a belt you move yourself ──
    // The track is a normal sideways-scrolling row (so swipe, touchpad, Tab and screen readers just
    // work). Three copies of the tools: after a move we jump back into the middle copy, which looks
    // the same, so the belt never ends. The pulleys turn as far as the belt moved: distance / radius.
    const belt = document.querySelector('[data-belt]');
    if (belt) {
        const track = belt.querySelector('.kg-belt-track'), items = track.querySelector('.kg-belt-items');
        const hint = document.querySelector('[data-belt-hint]');
        const pm = 2.6, pn = 14, pr = pm * pn / 2;
        const pulleys = [...belt.querySelectorAll('.kg-pulley svg')].map((sv) => {
            const t = pr + pm * 1.2;
            sv.setAttribute('viewBox', `${-t} ${-t} ${t * 2} ${t * 2}`);
            sv.append(drawGear({ n: pn, r: pr, x: 0, y: 0 }, pm, 'kg-sg-pulley'));
            return sv.lastChild.firstChild;
        });
        belt.classList.add('is-js');
        let period = 0;
        const measure = () => { const k = items.children; period = k[k.length / 3].offsetLeft - k[0].offsetLeft; track.scrollLeft = period; };
        const spin = () => {
            const rimPx = belt.querySelector('.kg-pulley').clientWidth / 2 * (pr / (pr + pm * 1.2));
            pulleys.forEach((g) => g.setAttribute('transform', `rotate(${(track.scrollLeft / rimPx * 180 / Math.PI).toFixed(1)})`));
        };
        // back into the middle copy once the belt stands still (not while a finger is still moving it)
        let settle = 0, used = false;
        track.addEventListener('scroll', () => {
            spin();
            if (!used && Math.abs(track.scrollLeft - period) > 30 && !nudging) { used = true; hint?.classList.add('is-used'); }
            clearTimeout(settle);
            settle = setTimeout(() => {
                if (dragging) return;
                if (track.scrollLeft < period * 0.5) track.scrollLeft += period;
                else if (track.scrollLeft > period * 1.5) track.scrollLeft -= period;
            }, 140);
        }, { passive: true });

        // the mouse: drag it. Only after 6 px it counts as a drag, so a click still opens a tool.
        let dragging = false, startX = 0, startL = 0, moved = false;
        track.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            startX = e.clientX; startL = track.scrollLeft; moved = false; dragging = true;
        });
        track.addEventListener('pointermove', (e) => {
            if (!dragging) return;
            const dx = e.clientX - startX;
            if (!moved && Math.abs(dx) > 6) { moved = true; track.setPointerCapture(e.pointerId); track.classList.add('is-dragging'); }
            if (moved) track.scrollLeft = startL - dx;
        });
        const stop = () => { if (!dragging) return; dragging = false; track.classList.remove('is-dragging'); track.dispatchEvent(new Event('scroll')); };
        track.addEventListener('pointerup', stop);
        track.addEventListener('pointercancel', stop);
        // after a drag, the click that follows is not a click on a tool
        track.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
        // a mouse wheel scrolls the page, unless you scroll sideways (touchpad, shift + wheel)
        // Tab: the focused tool comes into view by itself (the browser scrolls the row)

        // the hint: once, when the belt comes into view, it moves a little and back
        let nudging = false;
        if (hint && !reduced && 'IntersectionObserver' in window) {
            const io = new IntersectionObserver(([en]) => {
                if (!en.isIntersecting || used) return;
                io.disconnect();
                nudging = true;
                const from = track.scrollLeft, t0 = performance.now();
                const step = (t) => {
                    const k = Math.min(1, (t - t0) / 1400);
                    track.scrollLeft = from + Math.sin(k * Math.PI) * 70;
                    if (k < 1) requestAnimationFrame(step); else nudging = false;
                };
                setTimeout(() => requestAnimationFrame(step), 500);
            }, { threshold: 0.8 });
            io.observe(track);
        }
        measure(); spin();
        // only when the width changes: on a phone the address bar changes the height while you scroll
        let bw = innerWidth;
        addEventListener('resize', () => { if (innerWidth !== bw) { bw = innerWidth; measure(); spin(); } });
        document.fonts?.ready.then(() => { measure(); spin(); });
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
    addEventListener('resize', () => { if (innerWidth !== w) { w = innerWidth; build(); } });
    build();
    document.fonts?.ready.then(build);
});

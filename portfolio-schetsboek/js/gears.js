// ─────────────────────────────────────────────────────────────────────────────
// Gears, on every page (the gears from my CV).
//  - [data-gears="home"|"page"]  big gears in the background. Clear on the home page,
//    small and in the corners on the other pages. They turn while you scroll.
//  - [data-gears="nav"]          the three coloured gears from my CV, in the header.
//    They turn with the scroll too, and take an extra turn when the lights switch.
//  - [data-write] timelines      the pencil line becomes a rack, and a gear (a pinion)
//    rolls down it while you scroll.
//
// Clean lines like on my CV (the pencil() helper can still make them wobble, wobble = 0 now).
// Every gear is a real gear: all gears in a train share one module (tooth size), two gears
// sit exactly the sum of their pitch radii apart, a driven gear turns n1/n2 as fast and the
// other way round, and its teeth are phased so they fall into the gaps of its neighbour.
// Colours and line widths come from css (tokens.css), this file only does geometry.
// ─────────────────────────────────────────────────────────────────────────────
(function () {
    const NS = 'http://www.w3.org/2000/svg';
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const TAU = Math.PI * 2;
    const deg = (rad) => rad * 180 / Math.PI;

    // ── geometry ─────────────────────────────────────────────────────────────
    // A straight-toothed gear like on my CV, centred on 0,0, first tooth pointing right.
    // module m: pitch radius = m·n/2, teeth reach m outside it and 1.25·m inside it.
    // A real (involute) gear, like the ones in a gearbox: pressure angle 20°, the tooth reaches
    // 1·m outside the pitch circle and 1.25·m inside it, and on the pitch circle a tooth is half a
    // step thick (minus a little play). Centred on 0,0, the first tooth points right.
    const PRESSURE = 20 * Math.PI / 180, ADD = 1, DED = 1.25, PLAY = 0.04; // play (backlash) in modules
    const inv = (al) => Math.tan(al) - al;
    function outline(n, m) {
        const r = m * n / 2, rb = r * Math.cos(PRESSURE), tip = r + ADD * m, root = r - DED * m, a = TAU / n;
        // half the tooth thickness as an angle, on the pitch circle and at any radius on the flank
        const halfP = (Math.PI / 2 - PLAY) / n;
        const half = (rho) => halfP + inv(PRESSURE) - inv(Math.acos(Math.min(1, rb / rho)));
        const start = Math.max(root, rb), flank = [];
        for (let k = 0; k <= 8; k++) { const rho = start + (tip - start) * k / 8; flank.push([rho, half(rho)]); }
        // below the base circle the flank runs straight down to the root
        if (root < rb) flank.unshift([root, half(rb)]);
        const pts = [];
        for (let i = 0; i < n; i++) {
            const c = i * a;
            flank.forEach(([rho, h]) => pts.push([c - h, rho]));           // up the left flank
            for (let k = 1; k < 4; k++) pts.push([c - half(tip) + 2 * half(tip) * k / 4, tip]);  // the tip
            [...flank].reverse().forEach(([rho, h]) => pts.push([c + h, rho])); // down the right flank
            const g0 = c + flank[0][1], g1 = c + a - flank[0][1];             // the root between two teeth
            for (let k = 1; k < 4; k++) pts.push([g0 + (g1 - g0) * k / 4, root]);
        }
        return pts.map(([t, rad]) => [Math.cos(t) * rad, Math.sin(t) * rad]);
    }
    // the rack that fits it: straight flanks at 20°, a tooth half a step thick on the pitch line
    function rackTooth(c, m) {
        const p = Math.PI * m, h = (p / 2 - PLAY * m) / 2, t = Math.tan(PRESSURE);
        return [[DED * m, c - h - DED * m * t], [-ADD * m, c - h + ADD * m * t], [-ADD * m, c + h - ADD * m * t], [DED * m, c + h + DED * m * t]];
    }

    // A pencil line: the outline is cut into short pieces that wander a tiny bit (smooth noise),
    // so it looks drawn by hand. Same seed = same drawing, so a gear never flickers.
    function pencil(points, wobble, seed, close = true) {
        const ph = [seed * 1.7, seed * 2.9, seed * 4.3];
        const noise = (t) => Math.sin(t * 3 + ph[0]) * 0.5 + Math.sin(t * 7 + ph[1]) * 0.3 + Math.sin(t * 13 + ph[2]) * 0.2;
        const out = [];
        const all = close ? [...points, points[0]] : points;
        let dist = 0;
        for (let i = 0; i < all.length - 1; i++) {
            const [x1, y1] = all[i], [x2, y2] = all[i + 1];
            const len = Math.hypot(x2 - x1, y2 - y1), steps = wobble ? Math.max(1, Math.round(len / Math.max(wobble * 4, 1))) : 1;
            for (let s = 0; s < steps; s++) {
                const f = s / steps, x = x1 + (x2 - x1) * f, y = y1 + (y2 - y1) * f;
                const d = dist + len * f;
                out.push([x + noise(d * 0.05) * wobble, y + noise(d * 0.05 + 50) * wobble]);
            }
            dist += len;
        }
        if (!close) out.push(all[all.length - 1]);
        return 'M' + out.map((p) => p[0].toFixed(1) + ' ' + p[1].toFixed(1)).join('L') + (close ? 'Z' : '');
    }

    const circle = (r, steps = 48) => Array.from({ length: steps }, (_, i) => [Math.cos(i / steps * TAU) * r, Math.sin(i / steps * TAU) * r]);

    // An svg with one gear (and, if asked, its axle hole).
    function gearSvg(n, m, cls, wobble, hole = true) {
        const tip = m * n / 2 + ADD * m, pad = wobble * 3 + 2, size = (tip + pad) * 2;
        const svg = document.createElementNS(NS, 'svg');
        svg.setAttribute('viewBox', `${-size / 2} ${-size / 2} ${size} ${size}`);
        svg.setAttribute('class', cls);
        svg.setAttribute('aria-hidden', 'true');
        const parts = [outline(n, m)];
        if (hole) parts.push(circle(Math.max(m * 1.6, m * n * 0.12)));
        parts.forEach((pts, i) => {
            const p = document.createElementNS(NS, 'path');
            p.setAttribute('d', pencil(pts, wobble, i * 2 + 1 + n));
            p.setAttribute('pathLength', '1');
            svg.appendChild(p);
        });
        svg._size = size;
        return svg;
    }

    // A gear that has rusted for years: every tooth is worn down a bit, one tooth is broken off,
    // and the edge is eaten away. Only ever smaller than the real gear, so it still fits the rack.
    function rustyOutline(n, m, seed) {
        const r = m * n / 2, rnd = (i) => { const x = Math.sin(i * 12.9898 + seed * 78.233) * 43758.5453; return x - Math.floor(x); };
        const broken = Math.floor(rnd(99) * n);
        const r0 = m * n / 2, step = TAU / n;
        const pts = outline(n, m).map(([x, y]) => {
            const rad = Math.hypot(x, y), a = Math.atan2(y, x);
            const tooth = ((Math.round(a / step) % n) + n) % n;
            // only the outer part of a tooth wears: more at the tip, nothing at the root
            const f = Math.max(0, (rad - r0) / (ADD * m) + 0.6) / 1.6;
            const wear = f * (tooth === broken ? m * 1.9 : m * (0.15 + rnd(tooth) * 0.45));
            return [Math.cos(a) * (rad - wear), Math.sin(a) * (rad - wear)];
        });
        // corrosion: cut the edge into small pieces and bite a little out of each (inwards only)
        const out = [], closed = [...pts, pts[0]];
        for (let i = 0; i < closed.length - 1; i++) {
            const [x1, y1] = closed[i], [x2, y2] = closed[i + 1], steps = Math.max(1, Math.round(Math.hypot(x2 - x1, y2 - y1) / (m * 0.35)));
            for (let st = 0; st < steps; st++) {
                const x = x1 + (x2 - x1) * st / steps, y = y1 + (y2 - y1) * st / steps, rad = Math.hypot(x, y), a = Math.atan2(y, x);
                const bite = m * 0.16 * rnd(out.length + 7);
                out.push([Math.cos(a) * (rad - bite), Math.sin(a) * (rad - bite)]);
            }
        }
        return out;
    }
    const toPath = (pts) => 'M' + pts.map((p) => p[0].toFixed(2) + ' ' + p[1].toFixed(2)).join('L') + 'Z';

    // ── trains: a driver and the gears it turns ──────────────────────────────
    // spec: [{ n, at: null }, { n, from: 0, angle: deg }, ...]  'from' = index of the gear it meshes with
    function layout(spec, m) {
        const gears = [];
        spec.forEach((g, i) => {
            const r = m * g.n / 2;
            if (i === 0) { gears.push({ ...g, r, x: 0, y: 0 }); return; }
            // two gears touch on their pitch circles: centres exactly r1 + r2 apart
            const p = gears[g.from], theta = g.angle * Math.PI / 180, d = p.r + r;
            gears.push({ ...g, r, x: p.x + Math.cos(theta) * d, y: p.y + Math.sin(theta) * d, parent: g.from, theta });
        });
        return gears;
    }

    // angle (radians) of every gear when the driver has turned 'a'
    function angles(gears, a) {
        const out = [];
        gears.forEach((g, i) => {
            if (i === 0) { out.push(a); return; }
            const p = gears[g.parent], ap = out[g.parent];
            // rolling without slipping on the pitch circles: it turns np/n as fast, the other way round.
            // When the parent has a tooth on the line of centres (ap = θ), this gear has a gap there:
            // its teeth sit at θ + π + π/n + k·2π/n.
            out.push(-(p.n / g.n) * (ap - g.theta) + g.theta + Math.PI + Math.PI / g.n);
        });
        return out;
    }

    // ── 1. big gears in the background ───────────────────────────────────────
    function initBackground(layer) {
        const home = layer.dataset.gears === 'home';
        let trains = [];

        function build() {
            layer.textContent = '';
            const W = innerWidth, H = innerHeight;
            // tooth size follows the screen: clear on the home page, small elsewhere
            const m = home ? Math.min(Math.max(W * 0.015, 7), 24) : Math.min(Math.max(W * 0.008, 5), 12);
            const wobble = 0;
            const plans = home ? [
                // right: a big gear low in the corner, a smaller one above it
                { spec: [{ n: 26 }, { n: 15, from: 0, angle: -118 }], x: W + m * 3, y: H * 0.86, speed: 0.05 },
                // left: one gear, half off the page
                { spec: [{ n: 20 }], x: -m * 3, y: H * 0.4, speed: -0.07 },
            ] : [
                // bottom right corner: a pair peeking in
                { spec: [{ n: 20 }, { n: 12, from: 0, angle: -150 }], x: W + m * 2, y: H + m * 2, speed: 0.06 },
                // top left, under the header: one gear
                { spec: [{ n: 14 }], x: -m * 2, y: H * 0.3, speed: -0.08 },
            ];
            trains = plans.map((plan) => {
                const gears = layout(plan.spec, m);
                gears.forEach((g, i) => {
                    const svg = gearSvg(g.n, m, 'kg-gear', wobble, false);
                    const s = svg._size;
                    svg.style.width = svg.style.height = `${s}px`;
                    svg.style.left = `${plan.x + g.x - s / 2}px`;
                    svg.style.top = `${plan.y + g.y - s / 2}px`;
                    svg.style.animationDelay = `${i * 250}ms`;
                    layer.appendChild(svg);
                    g.el = svg;
                });
                return { gears, speed: plan.speed };
            });
            turn();
        }

        function turn() {
            const a = reduced ? 0 : scrollY * Math.PI / 180;
            trains.forEach((t) => angles(t.gears, a * t.speed).forEach((ang, i) => {
                t.gears[i].el.style.transform = `rotate(${deg(ang).toFixed(2)}deg)`;
            }));
        }

        let w = innerWidth, h = innerHeight;
        build();
        on(turn);
        // rebuild only when the width changes (the address bar on a phone changes the height while scrolling)
        addEventListener('resize', () => { if (innerWidth !== w || Math.abs(innerHeight - h) > 150) { w = innerWidth; h = innerHeight; build(); } });
    }

    // ── 2. the coloured cluster in the header ────────────────────────────────
    function initCluster(svg) {
        const m = 2.1;
        const gears = layout([{ n: 12 }, { n: 9, from: 0, angle: 140 }, { n: 8, from: 0, angle: 62 }], m);
        let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
        gears.forEach((g, i) => {
            const one = gearSvg(g.n, m, '', 0);
            const gEl = document.createElementNS(NS, 'g');
            gEl.setAttribute('class', `kg-cog kg-cog-${i + 1}`);
            [...one.childNodes].forEach((c) => gEl.appendChild(c));
            const wrap = document.createElementNS(NS, 'g');
            wrap.setAttribute('transform', `translate(${g.x.toFixed(2)} ${g.y.toFixed(2)})`);
            wrap.appendChild(gEl);
            svg.appendChild(wrap);
            g.el = gEl;
            const R = g.r + m + 1;
            minX = Math.min(minX, g.x - R); minY = Math.min(minY, g.y - R); maxX = Math.max(maxX, g.x + R); maxY = Math.max(maxY, g.y + R);
        });
        svg.setAttribute('viewBox', `${minX.toFixed(1)} ${minY.toFixed(1)} ${(maxX - minX).toFixed(1)} ${(maxY - minY).toFixed(1)}`);

        // the lights switch gives the driver an extra quarter turn, eased
        let extra = 0, target = 0, anim = false;
        document.querySelectorAll('[data-lights-switch]').forEach((b) => b.addEventListener('click', () => {
            if (reduced) return;
            target += Math.PI / 2;
            if (!anim) { anim = true; requestAnimationFrame(ease); }
        }));
        function ease() {
            extra += (target - extra) * 0.08;
            if (Math.abs(target - extra) < 0.001) { extra = target; anim = false; }
            turn();
            if (anim) requestAnimationFrame(ease);
        }
        function turn() {
            const a = (reduced ? 0 : scrollY * 0.004) + extra;
            angles(gears, a).forEach((ang, i) => gears[i].el.setAttribute('transform', `rotate(${deg(ang).toFixed(2)})`));
        }
        turn();
        on(turn);
    }

    // ── 3. timelines: a rack with a pinion rolling down it ───────────────────
    function initRack(list) {
        const m = 2.6, n = 18, r = m * n / 2, pitch = Math.PI * m;
        const svg = document.createElementNS(NS, 'svg');
        svg.setAttribute('class', 'kg-rack');
        svg.setAttribute('aria-hidden', 'true');
        const ghost = document.createElementNS(NS, 'path'), ink = document.createElementNS(NS, 'path');
        ghost.setAttribute('class', 'kg-rack-ghost');
        ink.setAttribute('class', 'kg-rack-ink');
        const clip = document.createElementNS(NS, 'clipPath'), rect = document.createElementNS(NS, 'rect');
        const id = 'kg-rack-' + Math.random().toString(36).slice(2, 8);
        clip.appendChild(rect);
        ink.setAttribute('clip-path', `url(#${id})`);
        // the pinion: two versions on top of each other. At the top of the timeline you see the
        // rusty one, the further you scroll the more the renewed one takes over (old -> new).
        const pin = document.createElementNS(NS, 'g');
        const defs = document.createElementNS(NS, 'defs');
        const grad = (gid, a, b) => `<radialGradient id="${gid}"><stop offset="0" class="${a}"/><stop offset="1" class="${b}"/></radialGradient>`;
        defs.innerHTML = grad(id + '-steel', 'kg-steel-a', 'kg-steel-b') + grad(id + '-rust', 'kg-rust-a', 'kg-rust-b');
        const shape = (d, cls, fill) => { const p = document.createElementNS(NS, 'path'); p.setAttribute('d', d); p.setAttribute('class', cls); if (fill) p.setAttribute('fill', fill); return p; };
        // lightening holes and the axle, the same on both versions
        const holes = [...Array(5)].map((_, i) => { const a = i / 5 * TAU - Math.PI / 2; return toPath(circle(r * 0.15, 20).map(([x, y]) => [x + Math.cos(a) * r * 0.55, y + Math.sin(a) * r * 0.55])); }).join('');
        const axle = toPath(circle(r * 0.16, 24));
        const fresh = document.createElementNS(NS, 'g');
        fresh.setAttribute('class', 'kg-pinion-new');
        fresh.append(shape(toPath(outline(n, m)) + holes, 'kg-pinion-body', `url(#${id}-steel)`), shape(axle, 'kg-pinion-axle'));
        const rusty = document.createElementNS(NS, 'g');
        rusty.setAttribute('class', 'kg-pinion-rust');
        const rustShape = toPath(rustyOutline(n, m, 3));
        const spotClip = document.createElementNS(NS, 'clipPath');
        spotClip.setAttribute('id', id + '-spots');
        spotClip.appendChild(shape(rustShape, ''));
        defs.appendChild(spotClip);
        // rust spots: a few darker and lighter patches, only inside the gear
        const spots = document.createElementNS(NS, 'g');
        spots.setAttribute('clip-path', `url(#${id}-spots)`);
        // many small patches: dark pits and orange flakes, spread with the golden angle
        for (let i = 0; i < 34; i++) {
            const a = i * 2.39996, d = r * Math.sqrt((i + 0.5) / 34) * 1.05, rs = m * (0.18 + ((i * 0.618) % 1) * 0.5);
            spots.appendChild(shape(toPath(circle(rs, 9).map(([x, y], j) => [x * (0.7 + ((i + j) * 0.37 % 0.6)) + Math.cos(a) * d, y * (0.7 + ((i * 3 + j) * 0.23 % 0.6)) + Math.sin(a) * d])), i % 3 ? 'kg-rust-spot' : 'kg-rust-flake'));
        }
        rusty.append(shape(rustShape + holes, 'kg-pinion-rusty', `url(#${id}-rust)`), spots, shape(axle, 'kg-pinion-axle is-rusty'));
        pin.append(fresh, rusty);
        clip.setAttribute('id', id); defs.appendChild(clip);
        svg.append(defs, ghost, ink, pin);
        list.prepend(svg);
        list.classList.add('is-geared');

        let len = 0, x0 = 0, y0 = 0;
        function build() {
            // the rack runs where the pencil line was: the line through the year dots
            const li = list.querySelector(':scope > li');
            if (!li) return;
            const dot = getComputedStyle(li, '::before');
            x0 = parseFloat(getComputedStyle(list).paddingLeft) + parseFloat(dot.left) + (parseFloat(dot.width) + 2 * parseFloat(dot.borderLeftWidth)) / 2;
            y0 = parseFloat(dot.top) + (parseFloat(dot.height) + 2 * parseFloat(dot.borderTopWidth)) / 2;
            len = Math.max(0, list.offsetHeight - y0 * 2);
            const w = list.offsetWidth;
            svg.setAttribute('viewBox', `0 0 ${w} ${list.offsetHeight}`);
            svg.style.width = `${w}px`;
            svg.style.height = `${list.offsetHeight}px`;
            // rack: pitch line on x0, teeth pointing left (towards the pinion), tooth centres at (k + ½)·pitch
            const pts = [[x0 + DED * m, y0]];
            for (let y = 0; y < len; y += pitch) {
                rackTooth(y + pitch / 2, m).forEach(([dx, dy]) => pts.push([x0 + dx, y0 + dy]));
            }
            pts.push([x0 + DED * m, y0 + len]);
            const d = pencil(pts.filter((p) => p[1] <= y0 + len), 0, 5, false) + pencil([[x0 + DED * m + 1.5, y0], [x0 + DED * m + 1.5, y0 + len]], 0, 6, false);
            ghost.setAttribute('d', d);
            ink.setAttribute('d', d);
            rect.setAttribute('x', '-50'); rect.setAttribute('width', String(w + 100));
            update();
        }
        function update() {
            // the same reading line as the typing in js/sketch.js
            const b = list.getBoundingClientRect();
            const k = reduced ? 1 : Math.max(0, Math.min(1, (innerHeight * 0.8 - b.top) / b.height));
            const y = k * len;
            rect.setAttribute('y', '-50'); rect.setAttribute('height', String(y0 + y + 50));
            // centre one pitch radius left of the rack's pitch line. Rolling down turns it the
            // other way round (y / r radians), and at y = 0 a tooth points into a gap of the rack.
            pin.setAttribute('transform', `translate(${(x0 - r).toFixed(2)} ${(y0 + y).toFixed(2)}) rotate(${(-deg(y / r)).toFixed(2)})`);
            // rusty at the top, renewed at the bottom (smooth in between)
            const t = Math.max(0, Math.min(1, (k - 0.1) / 0.75)), renew = t * t * (3 - 2 * t);
            rusty.style.opacity = (1 - renew).toFixed(3);
            fresh.style.opacity = renew.toFixed(3);
        }
        build();
        on(update);
        addEventListener('resize', build);
        // typing changes nothing in height, but fonts loading late can
        document.fonts?.ready.then(build);
    }

    // one scroll listener, one frame for everything
    const jobs = [];
    let queued = false;
    function on(fn) { jobs.push(fn); }
    addEventListener('scroll', () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false; jobs.forEach((f) => f()); });
    }, { passive: true });

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-gears="home"], [data-gears="page"]').forEach(initBackground);
        document.querySelectorAll('[data-gears="nav"]').forEach(initCluster);
        document.querySelectorAll('.kg-timeline[data-write]').forEach(initRack);
    });
})();

// ─────────────────────────────────────────────────────────────────────────────
// Home hero: my photo draws itself on a polaroid.
//   1. pencil contours (from the edges in the photo), 2. hatching in the dark parts,
//   3. the colour photo fades in over the sketch. Click the polaroid to draw it again.
// Markup: .kg-me > .kg-me-frame > img + canvas. Reduced motion: just the photo.
// ─────────────────────────────────────────────────────────────────────────────
(function () {
  const me = document.querySelector('.kg-me');
  if (!me) return;
  const img = me.querySelector('img');
  const canvas = me.querySelector('.kg-me-frame canvas');
  const halo = me.querySelector('.kg-me-halo');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const DURATION = 2000;
  let strokes = null, playing = 0;

  // luminance of the photo, cropped like object-fit: cover, contrast stretched
  function luminance(W, H) {
    const c = document.createElement('canvas');
    c.width = W; c.height = H;
    const g = c.getContext('2d', { willReadFrequently: true });
    const iw = img.naturalWidth, ih = img.naturalHeight, r = W / H;
    let sw = iw, sh = ih, sx = 0, sy = 0;
    if (iw / ih > r) { sw = ih * r; sx = (iw - sw) / 2; } else { sh = iw / r; sy = (ih - sh) / 2; }
    g.filter = 'blur(' + getComputedStyle(document.documentElement).getPropertyValue('--sketch-blur').trim() + ')';
    g.drawImage(img, sx, sy, sw, sh, 0, 0, W, H);
    const d = g.getImageData(0, 0, W, H).data;
    const L = new Float32Array(W * H);
    for (let i = 0; i < L.length; i++) L[i] = (0.299 * d[i * 4] + 0.587 * d[i * 4 + 1] + 0.114 * d[i * 4 + 2]) / 255;
    const sorted = Float32Array.from(L).sort();
    const lo = sorted[Math.floor(L.length * 0.04)], hi = sorted[Math.floor(L.length * 0.96)];
    for (let i = 0; i < L.length; i++) L[i] = Math.min(1, Math.max(0, (L[i] - lo) / (hi - lo || 1)));
    return L;
  }

  function buildStrokes(W, H) {
    const L = luminance(W, H);
    const at = (x, y) => L[Math.min(H - 1, Math.max(0, y)) * W + Math.min(W - 1, Math.max(0, x))];
    // 1. contours: short strokes along the edges (Sobel)
    const edges = [];
    const mags = [];
    for (let y = 1; y < H - 1; y += 2) {
      for (let x = 1; x < W - 1; x += 2) {
        const gx = at(x + 1, y - 1) + 2 * at(x + 1, y) + at(x + 1, y + 1) - at(x - 1, y - 1) - 2 * at(x - 1, y) - at(x - 1, y + 1);
        const gy = at(x - 1, y + 1) + 2 * at(x, y + 1) + at(x + 1, y + 1) - at(x - 1, y - 1) - 2 * at(x, y - 1) - at(x + 1, y - 1);
        const m = Math.hypot(gx, gy);
        mags.push(m);
        edges.push([x, y, gx, gy, m]);
      }
    }
    const thr = [...mags].sort((a, b) => a - b)[Math.floor(mags.length * 0.8)];
    const contour = [];
    for (const [x, y, gx, gy, m] of edges) {
      if (m < thr || Math.random() > 0.8) continue;
      const tx = -gy / m, ty = gx / m, len = 2 + Math.random() * 4;
      const jx = (Math.random() - 0.5) * 1.2, jy = (Math.random() - 0.5) * 1.2;
      contour.push({ x1: x + jx - tx * len, y1: y + jy - ty * len, x2: x + jx + tx * len, y2: y + jy + ty * len,
        a: 0.45 + Math.min(0.45, (m - thr) * 0.6), w: 0.8, k: y + Math.random() * 40 });
    }
    // 2. hatching: parallel lines where the photo is dark, two tones in the same direction
    const hatch = [];
    for (const [angle, limit, gap, alpha] of [[Math.PI / 4, 0.35, 3.4, 0.2], [Math.PI / 3.2, 0.16, 2.6, 0.26]]) {
      const ux = Math.cos(angle), uy = Math.sin(angle), nx = -uy, ny = ux;
      const proj = [[0, 0], [W, 0], [0, H], [W, H]].map(([x, y]) => x * nx + y * ny);
      const span = Math.hypot(W, H);
      const layer = [];
      for (let o = Math.min(...proj); o < Math.max(...proj); o += gap) {
        let start = null;
        for (let t = -span; t <= span; t += 1) {
          const x = o * nx + t * ux, y = o * ny + t * uy;
          const inside = x >= 0 && y >= 0 && x < W && y < H && at(Math.round(x), Math.round(y)) < limit;
          if (inside && !start) start = [x, y];
          if (!inside && start) {
            const px = x - ux, py = y - uy;
            if (Math.hypot(px - start[0], py - start[1]) > 3) {
              const w = (Math.random() - 0.5) * 0.8;
              layer.push({ x1: start[0] + w, y1: start[1], x2: px, y2: py + w, a: alpha, w: 0.6, k: Math.min(start[1], py) + 12 + Math.random() * 30 });
            }
            start = null;
          }
        }
      }
      hatch.push(...layer);
    }
    // one calm pass from top to bottom: outlines and shading together, like a hand going down the page
    return [...contour, ...hatch].sort((p, q) => p.k - q.k);
  }

  // The sketch is painted ONCE into the canvas (a few ms, before anything moves) and then
  // revealed from top to bottom by a soft-edged "wipe". The wipe and the colour fade only use
  // transform and opacity, so the browser runs them on the compositor: they stay smooth even
  // while the 3D car next to it is loading or rendering on the main thread.
  let builtFor = '';
  let busy = false;
  const FEATHER = 36; // px: soft edge of the wipe, like the pencil fading out at the bottom
  const wipe = document.createElement('span');
  wipe.className = 'kg-me-wipe';
  canvas.replaceWith(wipe);
  wipe.appendChild(canvas);

  function paintSketch(W, H) {
    const dpr = Math.min(2, devicePixelRatio || 1);
    canvas.width = Math.round(W * dpr);
    canvas.height = Math.round(H * dpr);
    const g = canvas.getContext('2d');
    g.setTransform(dpr, 0, 0, dpr, 0, 0);
    g.lineCap = 'round';
    for (const s of buildStrokes(W, H)) {
      g.strokeStyle = `rgba(43, 40, 36, ${s.a})`;
      g.lineWidth = s.w;
      g.beginPath();
      g.moveTo(s.x1, s.y1);
      g.lineTo(s.x2, s.y2);
      g.stroke();
    }
    builtFor = W + 'x' + H;
  }

  let anims = [];
  function draw(first) {
    const id = ++playing;
    const frame = me.querySelector('.kg-me-frame');
    const W = Math.round(frame.clientWidth), H = Math.round(frame.clientHeight);
    if (!W || !H) { me.classList.add('is-color'); return; }
    busy = true;
    // rebuild when the oval changed size (breakpoint, resize), so the lines sit on the photo
    if (builtFor !== W + 'x' + H) paintSketch(W, H);
    anims.forEach((a) => a.cancel());
    // the photo fades out underneath while the sketch is drawn over it: no empty flash
    me.classList.remove('is-color');
    const D = H + FEATHER;
    const opts = { duration: DURATION, easing: 'cubic-bezier(.45,.05,.35,1)', fill: 'both' };
    anims = [
      wipe.animate([{ transform: `translateY(${-D}px)` }, { transform: 'translateY(0)' }], opts),
      canvas.animate([{ transform: `translateY(${D}px)` }, { transform: 'translateY(0)' }], opts),
    ];
    if (first && halo) {
      drawHalo(); // painted once; it only fades in
      anims.push(halo.animate([{ opacity: 0 }, { opacity: 1 }], { duration: DURATION, easing: 'ease-out', fill: 'both' }));
    }
    anims[0].finished.then(() => {
      if (id !== playing) return;
      me.classList.add('is-color');
      setTimeout(() => { if (id === playing) busy = false; }, 900);
    }).catch(() => {});
  }

  // ---------- the hatched ring around the oval, drawn together with the sketch ----------
  // A ring mask keeps only the part just outside the oval, fading outwards.
  let haloId = 0;
  function ringMask(W, H, dpr) {
    const c = document.createElement('canvas');
    c.width = Math.round(W * dpr); c.height = Math.round(H * dpr);
    const g = c.getContext('2d');
    g.scale(dpr, dpr);
    g.translate(W / 2, H / 2);
    g.scale(1, H / W);
    const r = W / 2;
    const grad = g.createRadialGradient(0, 0, 0, 0, 0, r);
    grad.addColorStop(0, 'rgba(0,0,0,0)');
    grad.addColorStop(0.79, 'rgba(0,0,0,0)');
    grad.addColorStop(0.83, 'rgba(0,0,0,1)');
    grad.addColorStop(0.88, 'rgba(0,0,0,1)');
    grad.addColorStop(1, 'rgba(0,0,0,0)');
    g.fillStyle = grad;
    g.fillRect(-r, -r, 2 * r, 2 * r);
    return c;
  }
  // The hatching is drawn line by line from the top left to the bottom right, like one hand
  // sweeping across the paper. Each line is a visible pencil stroke (alternately up and
  // down) and the next one starts before the previous one is finished, so the whole ring
  // is done before the photo gets its colour.
  function hatchStrokes(W, H) {
    const a = (-55 * Math.PI) / 180, ux = Math.cos(a), uy = Math.sin(a), nx = -uy, ny = ux;
    const onRing = (x, y) => {
      const d = Math.hypot((x - W / 2) / (W / 2), (y - H / 2) / (H / 2));
      return d > 0.8 && d < 0.98;
    };
    const rows = [];
    const span = W + H;
    // the offset grows towards the bottom right, so rows go from top left to bottom right
    for (let o = -span; o <= span; o += 6) {
      const cx = W / 2 + nx * o, cy = H / 2 + ny * o;
      const pieces = [];
      let start = null;
      for (let t = -span; t <= span + 1; t += 1) {
        const inside = t <= span && onRing(cx + ux * t, cy + uy * t);
        if (inside && start === null) start = t;
        if (!inside && start !== null) {
          if (t - start > 2) pieces.push([cx + ux * start, cy + uy * start, cx + ux * (t - 1), cy + uy * (t - 1)]);
          start = null;
        }
      }
      if (pieces.length) rows.push(pieces);
    }
    // up, down, up ... (the first point of a piece is its lower-left end)
    rows.forEach((pieces, i) => {
      if (i % 2) pieces.forEach((pc) => { [pc[0], pc[2]] = [pc[2], pc[0]]; [pc[1], pc[3]] = [pc[3], pc[1]]; });
    });
    return rows;
  }
  function drawHalo(dur = 0) {
    if (!halo) return;
    const id = ++haloId;
    const W = halo.clientWidth, H = halo.clientHeight, dpr = Math.min(2, devicePixelRatio || 1);
    if (!W || !H) return;
    halo.width = Math.round(W * dpr); halo.height = Math.round(H * dpr);
    const mask = ringMask(W, H, dpr), rows = hatchStrokes(W, H);
    const ink = getComputedStyle(document.documentElement).getPropertyValue('--kg-ink').trim();
    const g = halo.getContext('2d');
    const t0 = performance.now();
    const each = 0.07; // one line takes this part of the time (±140 ms with a 2 s sketch)
    const step = (now) => {
      if (id !== haloId) return;
      const k = dur ? Math.min(1, (now - t0) / dur) : 1;
      g.setTransform(1, 0, 0, 1, 0, 0);
      g.globalCompositeOperation = 'source-over';
      g.clearRect(0, 0, halo.width, halo.height);
      g.setTransform(dpr, 0, 0, dpr, 0, 0);
      g.strokeStyle = ink;
      g.globalAlpha = 0.5;
      g.lineWidth = 1.2;
      g.lineCap = 'round';
      g.beginPath();
      rows.forEach((pieces, i) => {
        const begin = (i / rows.length) * (1 - each);
        const p = Math.max(0, Math.min(1, (k - begin) / each));
        if (!p) return;
        for (const [x0, y0, x1, y1] of pieces) {
          g.moveTo(x0, y0);
          g.lineTo(x0 + (x1 - x0) * p, y0 + (y1 - y0) * p);
        }
      });
      g.stroke();
      // soft edges: the ring fades in and out
      g.setTransform(1, 0, 0, 1, 0, 0);
      g.globalAlpha = 1;
      g.globalCompositeOperation = 'destination-in';
      g.drawImage(mask, 0, 0);
      g.globalCompositeOperation = 'source-over';
      if (k < 1) requestAnimationFrame(step);
    };
    step(performance.now()); // with dur = 0 (the normal case) this paints the whole ring right away
  }
  // light/dark: redraw in the new pencil colour (no animation)
  document.addEventListener('lights', () => { if (me.classList.contains('is-color')) drawHalo(); });

  function start() {
    if (reduced) { me.classList.add('is-color'); drawHalo(); return; }
    // two frames later: the page has laid out, then the one-time paint, then the wipe
    requestAnimationFrame(() => requestAnimationFrame(() => draw(true)));
  }
  if (img.complete && img.naturalWidth) start();
  else img.addEventListener('load', start, { once: true });

  // a click while it is still drawing is ignored, so it never restarts halfway
  me.addEventListener('click', () => { if (!reduced && !busy) draw(false); });
  // the oval changes size at a breakpoint: redraw the ring for the new size (no animation)
  let resizeT;
  addEventListener('resize', () => { clearTimeout(resizeT); resizeT = setTimeout(() => { if (!busy) drawHalo(); }, 200); });
})();

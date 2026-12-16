// ─────────────────────────────────────────────────────────────────────────────
// Global image (and video) lightbox with a gallery
//   - click almost any <img> on the site to open it full screen; short video
//     loops (<video data-clip>) open the same way and play there with controls
//   - swipe (phone), scroll/drag (trackpad), arrow buttons or ← → keys move to
//     the next/previous photo of the same group, without closing
//   - group = visible zoomable images in the closest [data-gallery], else in <main>
//     (so on /creations with the "3D print" filter you browse only the 3D prints)
//   - Escape or × closes; focus goes back to the photo you clicked
//   - opt-out: data-no-zoom on the image or a parent
// ─────────────────────────────────────────────────────────────────────────────
(function () {
    const L = (window.LIGHTBOX_TEXT || {});
    const t = (k, d) => L[k] || d;

    const overlay = document.createElement('div');
    overlay.id = 'global-lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', t('label', 'Photo viewer'));
    overlay.hidden = true;
    overlay.innerHTML = `
        <div class="glb-track" tabindex="-1"></div>
        <button type="button" class="glb-btn glb-close" aria-label="${t('close', 'Close')}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <button type="button" class="glb-btn glb-prev" aria-label="${t('prev', 'Previous photo')}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" class="glb-btn glb-next" aria-label="${t('next', 'Next photo')}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <p class="glb-caption" aria-live="polite"></p>
    `;
    // Styles: css/input.css (#global-lightbox), values from css/tokens.css
    document.body.appendChild(overlay);

    const track = overlay.querySelector('.glb-track');
    const caption = overlay.querySelector('.glb-caption');
    const btnPrev = overlay.querySelector('.glb-prev');
    const btnNext = overlay.querySelector('.glb-next');
    const btnClose = overlay.querySelector('.glb-close');
    const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
    let items = [], index = 0, opener = null;

    function isEligible(img) {
        if (!img || (img.tagName !== 'IMG' && !(img.tagName === 'VIDEO' && img.hasAttribute('data-clip')))) return false;
        if (img.closest('#global-lightbox, nav, header, footer')) return false;
        if (img.closest('[data-no-zoom]') || img.hasAttribute('data-no-zoom')) return false;
        if (img.classList.contains('img-blur-bg')) return false;
        return !!(img.currentSrc || img.src);
    }
    const isVideo = (el) => el.tagName === 'VIDEO';
    const label = (el) => (isVideo(el) ? el.getAttribute('aria-label') : el.alt) || '';
    const isVisible = (img) => img.offsetParent !== null || img.getClientRects().length > 0;

    function groupFor(img) {
        const root = img.closest('[data-gallery]') || img.closest('main') || document.body;
        const seen = new Set(), list = [];
        root.querySelectorAll('img[data-zoomable], video[data-zoomable]').forEach((el) => {
            if (!isVisible(el)) return;
            const src = el.currentSrc || el.src;
            if (seen.has(src)) return;
            seen.add(src);
            list.push({ src, alt: label(el), el, video: isVideo(el), poster: el.poster || '' });
        });
        return list;
    }

    function build() {
        track.innerHTML = '';
        items.forEach((it, i) => {
            const slide = document.createElement('div');
            slide.className = 'glb-slide';
            slide.setAttribute('role', 'group');
            slide.setAttribute('aria-roledescription', 'slide');
            slide.setAttribute('aria-label', `${i + 1} / ${items.length}`);
            let im;
            if (it.video) {
                // the clip has no sound: muted, looping, with controls to pause or scrub
                im = document.createElement('video');
                im.muted = true; im.loop = true; im.playsInline = true; im.controls = true;
                im.preload = 'none';
                if (it.poster) im.poster = it.poster;
                im.setAttribute('aria-label', it.alt);
            } else {
                im = document.createElement('img');
                im.alt = it.alt;
                im.decoding = 'async';
                im.draggable = false;
            }
            im.className = 'glb-media';
            slide.appendChild(im);
            track.appendChild(slide);
        });
    }
    // load the current photo and its neighbours only
    function loadAround(i) {
        [i - 1, i, i + 1].forEach((j) => {
            const im = track.children[j]?.querySelector('.glb-media');
            if (im && !im.getAttribute('src')) im.src = items[j].src;
        });
    }
    function update(i) {
        index = Math.max(0, Math.min(items.length - 1, i));
        loadAround(index);
        const it = items[index];
        caption.innerHTML = '';
        if (it.alt) { const s = document.createElement('span'); s.textContent = it.alt; caption.appendChild(s); }
        if (items.length > 1) { const c = document.createElement('span'); c.className = 'glb-count'; c.textContent = `${index + 1} / ${items.length}`; caption.appendChild(c); }
        // only the video on screen plays (not with reduced motion: then the controls start it)
        track.querySelectorAll('video').forEach((v, k) => {
            const here = v.closest('.glb-slide') === track.children[index];
            if (here && !reduced()) v.play().catch(() => {}); else if (!here) v.pause();
        });
        btnPrev.hidden = btnNext.hidden = items.length < 2;
        btnPrev.disabled = index === 0;
        btnNext.disabled = index === items.length - 1;
    }
    function go(i, smooth = true) {
        const target = Math.max(0, Math.min(items.length - 1, i));
        track.scrollTo({ left: target * track.clientWidth, behavior: smooth && !reduced() ? 'smooth' : 'auto' });
        update(target);
    }
    let scrollTimer = null;
    track.addEventListener('scroll', () => {
        clearTimeout(scrollTimer);
        scrollTimer = setTimeout(() => update(Math.round(track.scrollLeft / track.clientWidth)), 60);
    }, { passive: true });

    function open(img) {
        items = groupFor(img);
        const src = img.currentSrc || img.src;
        let start = items.findIndex((it) => it.src === src);
        if (start < 0) { items.unshift({ src, alt: label(img), el: img, video: isVideo(img), poster: img.poster || '' }); start = 0; }
        opener = img;
        build();
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            overlay.classList.add('is-open');
            go(start, false);
            btnClose.focus({ preventScroll: true });
        });
    }
    function close() {
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
        track.querySelectorAll('video').forEach((v) => v.pause());
        setTimeout(() => { overlay.hidden = true; track.innerHTML = ''; }, 200);
        opener?.focus?.({ preventScroll: true });
    }

    btnClose.addEventListener('click', close);
    btnPrev.addEventListener('click', () => go(index - 1));
    btnNext.addEventListener('click', () => go(index + 1));
    // click on the dark area around the photo closes
    track.addEventListener('click', (e) => { if (e.target.classList.contains('glb-slide')) close(); });
    document.addEventListener('keydown', (e) => {
        if (overlay.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'ArrowRight') { e.preventDefault(); go(index + 1); }
        else if (e.key === 'ArrowLeft') { e.preventDefault(); go(index - 1); }
        else if (e.key === 'Tab') {
            // keep focus inside the viewer
            const f = [...overlay.querySelectorAll('button:not([hidden]):not([disabled])')];
            const first = f[0], last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
    addEventListener('resize', () => { if (!overlay.hidden) go(index, false); });

    function wire(img) {
        if (img.__zoomWired) return;
        img.__zoomWired = true;
        img.setAttribute('data-zoomable', '');
        if (!img.hasAttribute('tabindex') && !img.closest('a, button')) {
            img.tabIndex = 0;
            // for screen readers it is a button that opens the photo large
            if (img.tagName === 'IMG') img.setAttribute('role', 'button');
            if (img.tagName === 'IMG') img.setAttribute('aria-label', `${t('open', 'Enlarge photo')}: ${img.getAttribute('alt') || img.getAttribute('aria-label') || ''}`.replace(/: $/, ''));
        }
        img.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); open(img); });
        img.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(img); } });
    }
    function scan(root) {
        (root || document).querySelectorAll('img, video[data-clip]').forEach((img) => { if (isEligible(img)) wire(img); });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => scan());
    else scan();
    new MutationObserver((ms) => ms.forEach((m) => m.addedNodes.forEach((n) => {
        if (n.nodeType !== 1) return;
        if (n.tagName === 'IMG' || n.tagName === 'VIDEO') { if (isEligible(n)) wire(n); } else if (n.querySelectorAll) scan(n);
    }))).observe(document.body, { childList: true, subtree: true });
})();

// ─────────────────────────────────────────────────────────────────────────────
// Global image lightbox
//   - Klik op zowat elke <img> op de site → volledige lightbox met kruisje
//   - Opt-out via `data-no-zoom` attribuut, of via parent met die attribuut
//   - Nav/logo, blur-backgrounds en de lightbox-afbeelding zelf zijn uitgesloten
// ─────────────────────────────────────────────────────────────────────────────
(function () {
    // Bouw het overlay eenmalig
    const overlay = document.createElement('div');
    overlay.id = 'global-lightbox';
    overlay.setAttribute('aria-hidden', 'true');
    overlay.innerHTML = `
        <button type="button" class="global-lightbox__close" aria-label="Close">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <img class="global-lightbox__img" alt="">
    `;

    // Inline styles zodat we niet afhankelijk zijn van een CSS-rebuild
    const style = document.createElement('style');
    style.textContent = `
        #global-lightbox {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        @media (min-width: 640px) { #global-lightbox { padding: 2rem; } }
        #global-lightbox.is-open { display: flex; opacity: 1; }
        #global-lightbox .global-lightbox__img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 0.5rem;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            cursor: default;
        }
        #global-lightbox .global-lightbox__close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 2.75rem;
            height: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            border: 0;
            cursor: pointer;
            transition: background-color 0.15s ease;
            backdrop-filter: blur(4px);
        }
        #global-lightbox .global-lightbox__close:hover { background: rgba(255,255,255,0.2); }
        @media (min-width: 640px) {
            #global-lightbox .global-lightbox__close { top: 1.5rem; right: 1.5rem; }
        }
        /* Geeft aan dat een afbeelding klikbaar is voor zoom */
        img[data-zoomable] { cursor: zoom-in; }
    `;
    document.head.appendChild(style);
    document.body.appendChild(overlay);

    const imgEl = overlay.querySelector('.global-lightbox__img');
    const closeBtn = overlay.querySelector('.global-lightbox__close');

    function open(src, alt) {
        imgEl.src = src;
        imgEl.alt = alt || '';
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        // Reset bron zodat grote images ontladen worden uit het geheugen
        setTimeout(() => { if (!overlay.classList.contains('is-open')) imgEl.src = ''; }, 200);
    }

    // Sluiten via kruisje of klik buiten de afbeelding
    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', (e) => { if (e.target === overlay) close(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && overlay.classList.contains('is-open')) close();
    });

    // Helper: moet deze <img> zoombaar zijn?
    function isEligible(img) {
        if (!img || img.tagName !== 'IMG') return false;
        if (img.closest('#global-lightbox')) return false;          // de lightbox zelf
        if (img.closest('nav')) return false;                        // navigatie/logo
        if (img.closest('[data-no-zoom]')) return false;             // opt-out
        if (img.hasAttribute('data-no-zoom')) return false;
        if (img.classList.contains('img-blur-bg')) return false;     // decoratieve blur-achtergronden
        if (!img.currentSrc && !img.src) return false;
        return true;
    }

    // Markeer alle in aanmerking komende images en koppel click-handler
    function wire(img) {
        if (img.__zoomWired) return;
        img.__zoomWired = true;
        img.setAttribute('data-zoomable', '');
        img.addEventListener('click', (e) => {
            // Carousel-afbeeldingen zitten soms in een klikbare wrapper (vorige/volgende slide)
            e.stopPropagation();
            const src = img.currentSrc || img.src;
            open(src, img.alt);
        });
    }

    function scan(root) {
        const imgs = (root || document).querySelectorAll('img');
        imgs.forEach((img) => { if (isEligible(img)) wire(img); });
    }

    // Eerste scan zodra DOM klaar is
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => scan());
    } else {
        scan();
    }

    // Nieuw ingevoegde images (bv. via Alpine x-for) automatisch meenemen
    const mo = new MutationObserver((mutations) => {
        for (const m of mutations) {
            m.addedNodes.forEach((node) => {
                if (node.nodeType !== 1) return;
                if (node.tagName === 'IMG') {
                    if (isEligible(node)) wire(node);
                } else if (node.querySelectorAll) {
                    scan(node);
                }
            });
        }
    });
    mo.observe(document.body, { childList: true, subtree: true });
})();

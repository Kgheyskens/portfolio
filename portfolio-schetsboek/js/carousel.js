// ─────────────────────────────────────────────────────────────────────────────
// Swipeable photo carousel (Alpine component)
//   - Native horizontal scroll + CSS scroll-snap: swipe on touch, trackpad
//     scroll and arrow keys (when the track has focus) work without extra JS.
//   - Prev/next buttons scroll one "page" (= what is visible at once).
//   - No autoplay. Respects prefers-reduced-motion.
//   - Markup comes from photo_carousel() in includes/components.php.
// Usage: x-data="swipeCarousel(() => [{ src, alt }, ...])"
// ─────────────────────────────────────────────────────────────────────────────
document.addEventListener('alpine:init', () => {
    Alpine.data('swipeCarousel', (source) => ({
        page: 0,
        pages: 1,
        target: null,
        release: null,

        get photos() {
            const list = typeof source === 'function' ? source() : source;
            return Array.isArray(list) ? list : [];
        },

        init() {
            // Reset when the photo list changes (e.g. another project drawer opens).
            this.$watch(() => this.photos.map((p) => p.src).join('|'), () => {
                this.$refs.track.scrollLeft = 0;
                this.$nextTick(() => this.sync());
            });
            this.$nextTick(() => this.sync());
            // Recalculate when the track resizes (rotation, breakpoint, drawer opening).
            if ('ResizeObserver' in window) {
                new ResizeObserver(() => this.sync()).observe(this.$refs.track);
            }
        },

        sync() {
            const track = this.$refs.track;
            const width = track.clientWidth;
            if (!width) return;
            this.pages = Math.max(1, Math.ceil((track.scrollWidth - 2) / width));
            // while a button scroll is under way, the counter already shows where it is going
            if (this.target !== null) return;
            const atEnd = track.scrollLeft + width >= track.scrollWidth - 2;
            this.page = atEnd ? this.pages - 1 : Math.min(this.pages - 1, Math.round(track.scrollLeft / width));
        },

        // Prev/next go to a fixed page (not "one page further from wherever it is now"), so quick
        // clicks during the smooth scroll never skip a photo or make the counter jump (7 -> 9).
        go(direction) {
            const track = this.$refs.track;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const from = this.target ?? this.page;
            const to = Math.max(0, Math.min(this.pages - 1, from + direction));
            this.target = to;
            this.page = to;
            track.scrollTo({ left: to * track.clientWidth, behavior: reduce ? 'auto' : 'smooth' });
            clearTimeout(this.release);
            const done = () => { clearTimeout(this.release); this.target = null; this.sync(); };
            if ('onscrollend' in window) track.addEventListener('scrollend', done, { once: true });
            this.release = setTimeout(done, 900); // fallback for browsers without scrollend
        },
    }));
});

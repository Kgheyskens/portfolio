<?php $currentPage = 'home'; require 'includes/init.php'; require 'includes/components.php'; require 'includes/projects.php'; ?>
<?php
$title = 'Kayn Gheyskens · ' . __('Applied Computer Science student');
$description = __('home_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';

$email = 'gheyskens.kayn@gmail.com';
$projects = projects_all();
$featured = array_filter($projects, fn($p) => $p['featured']);
$creations = require 'includes/creations_data.php';
$creationPeek = array_slice(array_values(array_filter($creations, fn($c) => !empty($c['image']))), 1, 4);

// words in [brackets] get a marker highlight
$mark = fn($text) => preg_replace('/\[([^\]]+)\]/u', '<span class="kg-mark">$1</span>', e($text));
?>

<!-- 1. Hero: my 3D-printed Porsche prints itself on the page, with handwritten notes -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 grid gap-8 lg:grid-cols-12 lg:items-center" aria-labelledby="hero-title">
    <div class="lg:col-span-5">
        <h1 id="hero-title" class="text-5xl leading-tight font-semibold text-ink mb-6">Kayn Gheyskens</h1>
        <!-- my photo, drawn in pencil first (js/portrait.js); click to draw it again -->
        <button type="button" class="kg-me mb-8 ml-1" aria-label="Kayn Gheyskens · <?= e(__('draw_again')) ?>">
            <canvas class="kg-me-halo" aria-hidden="true"></canvas>
            <span class="kg-me-frame">
                <img src="/images/Kaynpfp.jpeg?v=<?= filemtime(__DIR__ . '/images/Kaynpfp.jpeg') ?>" alt="" width="800" height="871" data-no-zoom fetchpriority="high">
                <canvas aria-hidden="true"></canvas>
            </span>
        </button>
        <p class="text-2xl leading-snug font-medium text-ink mb-4"><?= $mark(__('hero_lead')) ?></p>
        <p class="text-base leading-relaxed text-ink-2 mb-8 max-w-prose"><?= e(__('hero_body')) ?></p>
        <div class="flex flex-wrap gap-3">
            <a href="/projects" class="kg-btn kg-btn-ink"><?= e(__('See my projects')) ?></a>
            <a href="#contact" class="kg-btn"><?= e(__('Contact')) ?></a>
        </div>
    </div>
    <div class="lg:col-span-7">
        <div class="kg-stage" id="stage">
            <canvas id="garage" role="img" aria-label="<?= e(__('car_aria')) ?>"></canvas>
            <div class="kg-loading" id="garage-loading" role="status"><?= e(__('heating the nozzle…')) ?></div>
            <!-- error state: no WebGL or the model did not load. Show the real print instead of an empty space. -->
            <figure class="kg-stage-error" id="garage-error" hidden>
                <img src="/images/story/car-cutout.webp" alt="<?= e(__('Porsche 911 at 1:20')) ?>" width="1200" height="586">
                <figcaption class="kg-note" role="status"><?= e(__('car_error')) ?></figcaption>
            </figure>
            <div class="kg-callouts" id="callouts" aria-hidden="true">
                <svg id="callout-lines"></svg>
                <span class="kg-callout" data-anchor="roof" data-dx="40" data-dy="-70"><?= e(__('note_roof')) ?></span>
                <span class="kg-callout" data-anchor="lamp" data-dx="-240" data-dy="-120"><span class="kg-lamp-word"><?= e(__('note_lamp')) ?></span></span>
                <span class="kg-callout" data-mobile="off" data-anchor="wheel" data-dx="-30" data-dy="105"><?= e(__('note_wheel')) ?></span>
                <span class="kg-callout" data-mobile="off" data-anchor="plate" data-dx="-120" data-dy="70">A ♥ K</span>
            </div>
            <p class="kg-layer absolute right-2 bottom-0" id="garage-layer" aria-hidden="true"></p>
            <div class="kg-pops" id="pops" aria-hidden="true"></div>
        </div>
        <div class="kg-car-tools" id="car-tools" hidden>
            <button type="button" class="kg-link-btn" id="reprint">↻ <?= e(__('print_again')) ?></button>
        </div>
    </div>
</section>

<!-- 2. Two places: the serious stuff and the fun stuff -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="kg-h text-ink mb-12"><?= e(__('two_places_title')) ?></h2>
    <div class="grid gap-12 md:grid-cols-2">
        <a href="/projects" class="kg-tab kg-tilt-l min-w-0" data-tab="<?= e(__('Projects')) ?>">
            <p class="text-xl font-semibold mb-2"><?= e(__('door_projects_title')) ?></p>
            <p class="text-ink-2 mb-4 max-w-prose"><?= e(__('door_projects_text')) ?></p>
            <p class="kg-note"><?= e(sprintf(__('door_projects_count'), count($projects))) ?> →</p>
        </a>
        <a href="/creations" class="kg-tab kg-tilt-r min-w-0" data-tab="<?= e(__('Creations')) ?>" style="--kg-tab-bg: color-mix(in srgb, var(--kg-red) 25%, transparent)">
            <p class="text-xl font-semibold mb-2"><?= e(__('door_creations_title')) ?></p>
            <p class="text-ink-2 mb-4 max-w-prose"><?= e(__('door_creations_text')) ?></p>
            <div class="flex gap-2 xs:gap-3 mb-4 overflow-hidden" aria-hidden="true">
                <?php foreach ($creationPeek as $c): ?>
                    <img src="<?= e($c['image']) ?>" alt="" class="w-16 h-16 min-w-0 flex-1 max-w-16 object-cover bg-paper p-1 shadow" loading="lazy" data-no-zoom>
                <?php endforeach; ?>
            </div>
            <p class="kg-note"><?= e(sprintf(__('door_creations_count'), count($creations))) ?> →</p>
        </a>
    </div>
</section>

<!-- 3. Featured projects: pages from the field guide -->
<section id="projects" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <h2 class="kg-h text-ink"><?= e(__('A quick guide to')) ?> <u><?= e(__('my favourite projects')) ?></u></h2>
        <a href="/projects" class="kg-note underline underline-offset-4"><?= e(__('All projects')) ?> →</a>
    </div>
    <div class="grid gap-8 md:grid-cols-3">
        <?php $i = 0; foreach ($featured as $p): $photo = project_photos($p['folder'])[0] ?? null; ?>
            <a href="/projects/<?= e($p['slug']) ?>" class="kg-sheet p-4 block text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-action <?= $i++ % 2 ? 'kg-tilt-r' : 'kg-tilt-l' ?>">
                <span class="kg-tape" aria-hidden="true"></span>
                <?php if ($photo) sketch_img($photo['src'], $photo['alt'], 'aspect-video'); ?>
                <h3 class="text-xl font-semibold mt-4 mb-2"><?= e($p['title']) ?><?php if ($p['status'] === 'wip'): ?> <span class="kg-note text-base">· <?= e(__('work in progress')) ?></span><?php endif; ?></h3>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('what')) ?></b><?= e(__($p['what'])) ?></p>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('role')) ?></b><?= e(__($p['role'])) ?></p>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('habitat')) ?></b><?= e(implode(' · ', $p['stack'])) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4. How I got here -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="kg-h text-ink mb-10"><u><?= e(__('How I got here')) ?></u></h2>
    <ol class="kg-timeline space-y-8 max-w-prose" data-write>
        <?php foreach ([['2027', 'tl_thermal'], ['2024–2026', 'tl_thomasmore'], ['2024', 'tl_dcm'], ['2024', 'tl_plc'], ['2018', 'tl_githo']] as [$year, $key]): /* newest on top */ ?>
            <li>
                <p class="kg-year mb-1"><?= e($year) ?></p>
                <p class="text-ink-2 leading-relaxed"><?= e(__($key)) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
    <a href="/about#journey" class="kg-btn mt-8"><?= e(__('Read My Story')) ?></a>
</section>

<!-- 5. Contact -->
<section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-16">
    <h2 class="kg-h text-ink mb-4"><u><?= e(__('Drop me a line')) ?></u></h2>
    <p class="text-ink-2 mb-6 max-w-prose"><?= e(__('contact_intro')) ?></p>
    <div class="flex flex-wrap items-center gap-4 mb-8">
        <a href="mailto:<?= e($email) ?>" class="kg-email"><?= str_replace('@', '<wbr>@', e($email)) ?></a>
        <button type="button" id="copy-email" data-email="<?= e($email) ?>" class="kg-btn"><?= e(__('Copy')) ?></button>
        <span class="kg-note" id="copy-status" aria-live="polite"></span>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="https://www.linkedin.com/in/kayngheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn"><?= social_icon('linkedin') ?>LinkedIn</a>
        <a href="https://github.com/Kgheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn"><?= social_icon('github') ?>GitHub</a>
        <a href="/cv" class="kg-btn"><?= e(__('My CV')) ?></a>
    </div>
</section>

<script>
    // copy the e-mail address
    (function () {
        const btn = document.getElementById('copy-email');
        const status = document.getElementById('copy-status');
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.email);
                status.textContent = <?= json_encode(__('Copied')) ?>;
                setTimeout(() => (status.textContent = ''), 2500);
            } catch (e) {
                location.href = 'mailto:' + btn.dataset.email;
            }
        });
    })();
</script>

<script src="/js/portrait.js?v=<?= filemtime(__DIR__ . '/js/portrait.js') ?>" defer></script>

<script type="module">
    import { createGarage } from '/js/garage.js?v=<?= filemtime(__DIR__ . '/js/garage.js') ?>';
    const { Lights } = await import('/js/lights.js?v=<?= filemtime(__DIR__ . '/js/lights.js') ?>');

    const canvas = document.getElementById('garage');
    const layerEl = document.getElementById('garage-layer');
    let lastLayer = 0, garage;
    try {
        garage = await createGarage(canvas, {
            room: false,
            src: '/models/porsche.glb?v=<?= filemtime(__DIR__ . '/models/porsche.glb') ?>',
            onLayer: (n) => { if (n !== lastLayer) { lastLayer = n; layerEl.textContent = `layer ${n}/269`; } },
        });
    } catch (err) {
        console.warn('Car not available:', err); // no WebGL or no model: show the photo instead
        canvas.hidden = true;
        document.getElementById('garage-error').hidden = false;
    }
    document.getElementById('garage-loading')?.remove();

    // handwritten notes with a pencil line to the part they point at
    const notes = [...document.querySelectorAll('.kg-callout')];
    const svg = document.getElementById('callout-lines');
    const stage = document.getElementById('stage');
    function placeNotes() {
        if (!garage) return;
        const a = garage.anchors();
        const W = stage.clientWidth, H = stage.clientHeight, k = Math.min(1, W / 640);
        svg.setAttribute('viewBox', `0 0 ${W} ${H}`);
        notes.forEach((n, i) => {
            const p = a[n.dataset.anchor];
            let x = p.x + n.dataset.dx * k, y = p.y + n.dataset.dy * k;
            x = Math.max(0, Math.min(W - n.offsetWidth, x));
            y = Math.max(0, Math.min(H - n.offsetHeight, y));
            n.style.left = x + 'px';
            n.style.top = y + 'px';
            // a slightly curved pencil line from the note to the part
            const sx = x + n.offsetWidth / 2, sy = y + (y < p.y ? n.offsetHeight : 0);
            const mx = (sx + p.x) / 2 + 18, my = (sy + p.y) / 2 - 10;
            let path = svg.children[i];
            if (!path) { path = document.createElementNS('http://www.w3.org/2000/svg', 'path'); path.setAttribute('pathLength', '1'); svg.appendChild(path); }
            path.setAttribute('d', `M${sx},${sy} Q${mx},${my} ${p.x},${p.y}`);
            path.style.display = getComputedStyle(n).display === 'none' ? 'none' : '';
        });
    }
    function showNotes() {
        placeNotes();
        notes.forEach((n, i) => setTimeout(() => { n.classList.add('is-on'); svg.children[i]?.classList.add('is-on'); }, 250 * i));
    }

    // little handwritten words that float up from a point on the car ("beep beep!", hearts)
    const pops = document.getElementById('pops');
    function pop(text, p, cls = '') {
        const el = document.createElement('span');
        el.className = 'kg-pop ' + cls;
        el.textContent = text;
        el.style.left = p.x + 'px';
        el.style.top = p.y + 'px';
        el.style.setProperty('--r', (Math.random() * 16 - 8) + 'deg');
        pops.appendChild(el);
        el.addEventListener('animationend', () => el.remove(), { once: true });
    }

    // play with the car: lamps = lights/theme, body = hop + beep, wheel = spin, plate = hearts, rear = brake lights
    let printing = true;
    function play() {
        const tools = document.getElementById('car-tools');
        tools.hidden = false;
        let hoverQueued = false, lastMove = null;
        canvas.addEventListener('pointermove', (e) => {
            lastMove = e;
            if (hoverQueued) return;
            hoverQueued = true;
            requestAnimationFrame(() => {
                hoverQueued = false;
                const part = garage.pick(lastMove.clientX, lastMove.clientY);
                canvas.style.cursor = part ? 'pointer' : '';
            });
        });
        canvas.addEventListener('pointerleave', () => { canvas.style.cursor = ''; });
        canvas.addEventListener('click', (e) => {
            if (printing) return;
            const part = garage.pick(e.clientX, e.clientY);
            const a = garage.anchors();
            if (part === 'lamp') Lights.toggle();
            else if (part === 'tail') garage.flashLamps('tail');
            else if (part === 'wheel') { garage.spin(); pop(<?= json_encode(__('vroom!')) ?>, a.wheel); }
            else if (part === 'plate') { for (let i = 0; i < 3; i++) setTimeout(() => pop('♥', { x: a.plate.x + (i - 1) * 18, y: a.plate.y }, 'is-heart'), i * 120); }
            else if (part === 'body') { garage.hop(); garage.flashLamps('head'); pop(<?= json_encode(__('beep beep!')) ?>, a.roof); }
        });
        document.getElementById('reprint').addEventListener('click', async () => {
            if (printing) return;
            printing = true;
            notes.forEach((n, i) => { n.classList.remove('is-on'); svg.children[i]?.classList.remove('is-on'); });
            layerEl.style.opacity = 1;
            await garage.print(1400);
            setTimeout(() => (layerEl.style.opacity = 0), 800);
            showNotes();
            printing = false;
        });
    }

    if (garage) {
        garage.setLights(Lights.on);
        document.addEventListener('lights', (e) => garage.setLights(e.detail.on, true));
        new ResizeObserver(placeNotes).observe(stage);
        const start = () => requestAnimationFrame(async () => {
            await garage.print(1400);
            printing = false;
            play();
            setTimeout(() => (layerEl.style.opacity = 0), 800);
            showNotes();
        });
        if (document.readyState === 'complete') start();
        else addEventListener('load', start, { once: true });
    }
</script>

<?php require 'includes/footer.php'; ?>

<?php $currentPage = 'home'; require 'includes/init.php'; require 'includes/components.php'; require 'includes/story-scenes.php'; ?>
<?php
$title = 'Kayn Gheyskens · ' . __('Applied Computer Science student');
$description = __('home_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';

$email = 'gheyskens.kayn@gmail.com';

// Featured projects (content.md §1.2): image, title, one sentence, role and stack
$featured = [
    ['title' => 'GameScope', 'img' => '/images/gamescope/3.jpg', 'alt' => 'GameScope dashboard with popular and upcoming games', 'text' => 'home_project_gamescope', 'plate' => ['SOLO', 'LARAVEL', 'LIVEWIRE', 'MYSQL']],
    ['title' => 'PLC Screen System', 'img' => '/images/plc/3.jpg', 'alt' => 'HMI screen of the bag-filling machine on the operator panel', 'text' => 'home_project_plc', 'plate' => [__('TEAM OF 2'), 'TIA PORTAL V17', 'SIEMENS PLC', 'HMI']],
    ['title' => 'KVV Rauw', 'img' => '/images/kvvrauw/3.jpg', 'alt' => 'KVV Rauw weekly agenda with trainings and matches', 'text' => 'home_project_kvvrauw', 'plate' => ['TEAM', 'LARAVEL', 'TAILWIND', 'MYSQL']],
];
$plate = fn($parts) => implode('<span class="text-line" aria-hidden="true"> · </span>', array_map('e', $parts));

// Background story (content.md §1.3): electromechanics → software → software that drives machines
$story = [
    ['label' => 'focus_step_em', 'text' => 'focus_paragraph_1', 'scene' => 'scene_plc'],
    ['label' => 'focus_step_it', 'text' => 'focus_paragraph_2', 'scene' => 'scene_web'],
    ['label' => 'focus_step_bridge', 'text' => 'focus_paragraph_3', 'scene' => 'scene_wiring'],
];
// the hero line: words in [brackets] become reflectors (they light up when the headlights are on)
$reflect = fn($text) => preg_replace('/\[([^\]]+)\]/u', '<span class="kg-reflect">$1</span>', e($text));
?>

<!-- 1. Night garage: my 3D-printed Porsche prints itself; the lights follow the light/dark toggle -->
<section class="kg-garage" aria-labelledby="hero-title">
    <div class="kg-stage">
        <canvas id="garage" role="img" aria-label="<?= e(__('car_aria')) ?>"></canvas>
        <div class="kg-loading" id="garage-loading" aria-hidden="true">heating the nozzle…</div>
        <p class="kg-layer absolute right-4 sm:right-6 lg:right-8 bottom-4" id="garage-layer" aria-hidden="true"></p>
    </div>

    <div class="kg-intro max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg">
            <h1 id="hero-title" class="text-5xl leading-tight font-semibold text-ink mb-6">Kayn Gheyskens</h1>
            <p class="text-2xl leading-snug font-medium text-ink mb-4"><?= $reflect(__('hero_lead')) ?></p>
            <p class="text-base leading-relaxed text-ink mb-8"><?= e(__('hero_body')) ?></p>
            <div class="flex flex-wrap gap-3">
                <a href="#projects" class="inline-flex items-center min-h-11 px-5 rounded-lg bg-action text-on-action font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action"><?= e(__('See my projects')) ?></a>
                <a href="#contact" class="inline-flex items-center min-h-11 px-5 rounded-lg border border-line bg-page text-ink font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action"><?= e(__('Contact')) ?></a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Featured projects -->
<section id="projects" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-16">
    <div class="flex items-end justify-between gap-4 mb-8">
        <h2 class="text-2xl font-semibold text-ink"><?= e(__('Projects')) ?></h2>
        <a href="/projects" class="inline-flex items-center min-h-11 text-action font-medium underline underline-offset-4"><?= e(__('All projects')) ?></a>
    </div>
    <ul class="divide-y divide-line border-y border-line">
        <?php foreach ($featured as $p): ?>
            <li>
                <a href="/projects" class="group flex items-center gap-4 sm:gap-6 py-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action rounded-lg">
                    <img src="<?= e($p['img']) ?>" alt="<?= e(__($p['alt'])) ?>" class="w-24 sm:w-40 aspect-video object-cover rounded-lg border border-line shrink-0" loading="lazy" data-no-zoom>
                    <div class="min-w-0">
                        <h3 class="text-xl font-semibold text-ink group-hover:underline underline-offset-4"><?= e($p['title']) ?></h3>
                        <p class="text-ink-2 max-w-prose hidden sm:block"><?= e(__($p['text'])) ?></p>
                        <p class="font-mono text-xs text-muted mt-1"><?= $plate($p['plate']) ?></p>
                    </div>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<!-- 3. Background story: the photo changes as you scroll through the three steps;
        the line on the left fills up like a print -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" id="story">
    <h2 class="text-2xl font-semibold text-ink mb-8"><?= e(__('focus_heading')) ?></h2>
    <div class="grid gap-8 md:grid-cols-2 md:gap-12">
        <!-- wide screens: one sticky photo frame that follows the active step -->
        <div class="hidden md:block">
            <div class="kg-story-frame">
                <?php foreach ($story as $n => $s): ?>
                    <div class="kg-scene kg-story-img <?= $n === 0 ? 'is-active' : '' ?>" data-story-img="<?= $n ?>"><?php story_scene($n, __($s['scene'])); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <ol class="relative pl-8">
            <span class="kg-story-track" aria-hidden="true"><span class="kg-story-fill" id="story-fill"></span></span>
            <?php foreach ($story as $n => $s): ?>
                <li class="kg-story-step flex flex-col justify-center py-6" data-story-step="<?= $n ?>">
                    <p class="font-mono text-sm text-muted mb-2"><?= e(__($s['label'])) ?></p>
                    <p class="text-lg leading-relaxed text-ink max-w-prose"><?= e(__($s['text'])) ?></p>
                    <div class="kg-scene kg-scene-inline" data-scene-inline><?php story_scene($n, __($s['scene'])); ?></div>
                </li>
            <?php endforeach; ?>
            <li class="py-2"><a href="/about#journey" class="inline-flex items-center min-h-11 text-action font-medium underline underline-offset-4"><?= e(__('Read My Story')) ?></a></li>
        </ol>
    </div>
</section>

<!-- 4. Contact: my car drives in, and its number plate becomes my e-mail address (click to copy) -->
<section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-16 overflow-hidden">
    <h2 class="text-2xl font-semibold text-ink mb-2"><?= e(__('Contact')) ?></h2>
    <p class="text-ink-2 mb-8 max-w-prose"><?= e(__('contact_intro')) ?></p>
    <div class="kg-drive" id="drive">
        <img src="/images/story/car-cutout.webp" alt="" class="kg-drive-car" id="drive-car" width="1200" height="586" loading="lazy" data-no-zoom>
    </div>
    <div class="mt-6 flex flex-wrap items-center gap-4">
        <button type="button" class="kg-plate" id="plate" data-email="<?= e($email) ?>" aria-describedby="copy-status"><?= e($email) ?></button>
        <span class="text-sm text-muted" id="copy-status" aria-live="polite"><?= e(__('Click the plate to copy it.')) ?></span>
    </div>
    <ul class="mt-8 flex flex-wrap gap-3">
        <li><a href="mailto:<?= e($email) ?>" class="inline-flex items-center min-h-11 px-5 rounded-lg bg-action text-on-action font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action"><?= e(__('Send an e-mail')) ?></a></li>
        <li><a href="https://www.linkedin.com/in/kayngheyskens" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-5 rounded-lg border border-line bg-surface text-ink font-medium hover:border-action transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action">LinkedIn</a></li>
        <li><a href="https://github.com/Kgheyskens" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-5 rounded-lg border border-line bg-surface text-ink font-medium hover:border-action transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action">GitHub</a></li>
        <li><a href="/cv" class="inline-flex items-center min-h-11 px-5 rounded-lg border border-line bg-surface text-ink font-medium hover:border-action transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action"><?= e(__('My CV')) ?></a></li>
    </ul>
</section>

<script>
    // Contact: copy the address from the plate; the note opens in the visitor's own mail app.
    (function () {
        const plate = document.getElementById('plate');
        const status = document.getElementById('copy-status');
        const drive = document.getElementById('drive');
        const car = document.getElementById('drive-car');
        const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
        // the plate on the car (measured in the render) "drops off" and becomes the big plate
        const PLATE_ON_CAR = { x: 0.079, y: 0.81 };
        function showPlate() {
            plate.classList.add('is-shown');
            if (reduced || !plate.animate) return;
            const c = car.getBoundingClientRect(), p = plate.getBoundingClientRect();
            const fromX = c.left + c.width * PLATE_ON_CAR.x - (p.left + p.width / 2);
            const fromY = c.top + c.height * PLATE_ON_CAR.y - (p.top + p.height / 2);
            const scale = (c.width * 0.09) / p.width;
            plate.animate(
                [{ transform: `translate(${fromX}px, ${fromY}px) scale(${scale})`, opacity: 0.4 }, { transform: 'none', opacity: 1 }],
                { duration: 700, easing: 'cubic-bezier(0.22, 0.8, 0.25, 1)' }
            );
        }
        new IntersectionObserver(([en], obs) => {
            if (!en.isIntersecting) return;
            obs.disconnect();
            drive.classList.add('is-in');
            if (reduced) return showPlate();
            car.addEventListener('transitionend', showPlate, { once: true });
        }, { threshold: 0.35 }).observe(drive);
        plate.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(plate.dataset.email);
                status.textContent = <?= json_encode(__('Copied')) ?>;
            } catch (e) {
                location.href = 'mailto:' + plate.dataset.email;
            }
        });

        // phones: each scene plays when it scrolls into view
        const inlineIO = new IntersectionObserver((entries) => entries.forEach((en) => en.target.classList.toggle('is-active', en.isIntersecting)), { threshold: 0.5 });
        document.querySelectorAll('[data-scene-inline]').forEach((el) => inlineIO.observe(el));

        // Story: the step in the middle of the screen picks the photo; the line fills with scroll
        const steps = [...document.querySelectorAll('[data-story-step]')];
        const imgs = [...document.querySelectorAll('[data-story-img]')];
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (!en.isIntersecting) return;
                const n = en.target.dataset.storyStep;
                imgs.forEach((img) => img.classList.toggle('is-active', img.dataset.storyImg === n));
            });
        }, { rootMargin: '-45% 0px -45% 0px' });
        steps.forEach((s) => io.observe(s));
        const list = steps[0].parentElement, fill = document.getElementById('story-fill');
        let top = 0, height = 1, ticking = false;
        const measure = () => { const r = list.getBoundingClientRect(); top = r.top + scrollY; height = r.height; };
        const update = () => {
            ticking = false;
            const k = (scrollY + innerHeight / 2 - top) / height;
            fill.style.transform = `scaleY(${Math.max(0, Math.min(1, k))})`;
        };
        new ResizeObserver(() => { measure(); update(); }).observe(document.body);
        addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    })();
</script>

<script type="module">
    import { createGarage } from '/js/garage.js?v=<?= filemtime(__DIR__ . '/js/garage.js') ?>';
    const { Lights } = await import('/js/lights.js?v=<?= filemtime(__DIR__ . '/js/lights.js') ?>');

    const canvas = document.getElementById('garage');
    const layerEl = document.getElementById('garage-layer');
    let lastLayer = 0;
    let garage;
    try {
        garage = await createGarage(canvas, {
            src: '/models/porsche.glb?v=<?= filemtime(__DIR__ . '/models/porsche.glb') ?>',
            onLayer: (n) => { if (n !== lastLayer) { lastLayer = n; layerEl.textContent = `layer ${n}/269`; } },
        });
    } catch (err) {
        console.warn('Garage not available:', err); // no WebGL: the hero still works without the car
    }
    document.getElementById('garage-loading')?.remove();

    if (garage) {
        garage.setLights(Lights.on);
        // the garage switches in the same frame, so it cross-fades together with the page
        document.addEventListener('lights', (e) => garage.setLights(e.detail.on, true));
        // print once the page has settled, so it doesn't compete with loading
        const start = () => requestAnimationFrame(async () => {
            await garage.print();
            setTimeout(() => (layerEl.style.opacity = 0), 1200);
        });
        if (document.readyState === 'complete') start();
        else addEventListener('load', start, { once: true });
    }
</script>

<?php require 'includes/footer.php'; ?>

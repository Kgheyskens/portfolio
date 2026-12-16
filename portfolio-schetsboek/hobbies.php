<?php
$currentPage = 'about';
require 'includes/init.php';
require 'includes/components.php';

$hobbies = require 'includes/hobbies_data.php';

/** All photos in /images/hobbies/{slug}/, in number order. */
function hobby_photos(array $h): array
{
    $dir = __DIR__ . '/images/hobbies/' . $h['slug'];
    $files = is_dir($dir) ? preg_grep('/^\d+\.(jpe?g|webp|png)$/i', scandir($dir)) : [];
    natsort($files);
    $out = [];
    foreach (array_values($files) as $i => $f) {
        $v = @filemtime("$dir/$f") ?: 0;
        $out[] = ['src' => "/images/hobbies/{$h['slug']}/$f?v=$v", 'alt' => __($h['alts'][$i] ?? $h['title'])];
    }
    return $out;
}

/** Photo strip on a taped sheet, or a "coming soon" frame. */
function hobby_strip(array $h, array $photos, string $item, string $height, string $tilt = ''): void
{
    if (!$photos) {
        echo '<div class="' . $height . ' grid place-items-center border-2 border-dashed border-line kg-note text-muted">' . e(__('photos coming soon')) . '</div>';
        return;
    }
    echo '<div class="kg-sheet p-3 ' . $tilt . '"><span class="kg-tape" aria-hidden="true"></span>';
    photo_carousel(json_encode($photos), __($h['title']), $item, $height, 'object-contain');
    echo '</div>';
}

/** Small link to the matching creations, where there is one. */
function hobby_more(array $h): void
{
    $cat = ['printing' => 'print', 'drawing' => 'art'][$h['slug']] ?? null;
    if ($cat) echo '<a href="/creations?cat=' . $cat . '" class="kg-more mt-3">' . e(__('Creations')) . ' <span aria-hidden="true">→</span></a>';
}

// consecutive "trio" hobbies are shown together in one row
$blocks = [];
foreach ($hobbies as $h) {
    $last = array_key_last($blocks);
    if ($h['layout'] === 'trio' && $last !== null && $blocks[$last]['layout'] === $h['layout']) {
        $blocks[$last]['items'][] = $h;
    } else {
        $blocks[] = ['layout' => $h['layout'], 'items' => [$h]];
    }
}

$title = __('Hobbies') . ' · Kayn Gheyskens';
$description = __('hobbies_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<article class="max-w-6xl mx-auto py-8">
    <a href="/about" class="kg-note inline-flex items-center min-h-11 mb-4">← <?= e(__('About Me')) ?></a>
    <h1 class="kg-h text-ink mb-4"><?= e(__('Off the clock')) ?></h1>
    <p class="text-lg text-ink-2 max-w-prose mb-6"><?= e(__('hobbies_intro')) ?></p>

    <!-- jump to a hobby: little paper tags with an arrow down -->
    <nav class="flex flex-wrap gap-3 mb-20" aria-label="<?= e(__('Hobbies')) ?>">
        <?php foreach ($hobbies as $h): ?>
            <a href="#<?= e($h['slug']) ?>" class="kg-jump"><?= e(__($h['title'])) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="space-y-28">
        <?php foreach ($blocks as $b): ?>

            <?php if ($b['layout'] === 'wide'): $h = $b['items'][0]; ?>
                <!-- wide: title and text on top, a strip of two photos at a time below -->
                <section id="<?= e($h['slug']) ?>" class="scroll-mt-24">
                    <div class="grid gap-4 md:grid-cols-12 md:items-end mb-8">
                        <h2 class="kg-h text-ink md:col-span-4"><?= e(__($h['title'])) ?></h2>
                        <div class="md:col-span-8">
                            <p class="text-ink-2 leading-relaxed max-w-prose"><?= e(__($h['text'])) ?></p>
                            <?php hobby_more($h); ?>
                        </div>
                    </div>
                    <div data-gallery><?php hobby_strip($h, hobby_photos($h), 'w-full sm:w-1/2', 'h-72 sm:h-96', 'kg-tilt-l'); ?></div>
                </section>

            <?php elseif ($b['layout'] === 'note'): $h = $b['items'][0]; ?>
                <!-- note: one big photo, the text on a sticky note stuck over its edge -->
                <section id="<?= e($h['slug']) ?>" class="scroll-mt-24 grid lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-8" data-gallery><?php hobby_strip($h, hobby_photos($h), 'w-full', 'h-72 sm:h-104', 'kg-tilt-l'); ?></div>
                    <div class="lg:col-span-4 kg-sticky -mt-6 mx-4 lg:mt-0 lg:mx-0 lg:-ml-12 relative z-10">
                        <h2 class="font-hand text-4xl font-bold mb-2"><?= e(__($h['title'])) ?></h2>
                        <p class="leading-relaxed"><?= e(__($h['text'])) ?></p>
                    </div>
                </section>

            <?php elseif ($b['layout'] === 'grid'): $h = $b['items'][0]; ?>
                <!-- grid: text on top, every photo as a small framed print -->
                <section id="<?= e($h['slug']) ?>" class="scroll-mt-24">
                    <h2 class="kg-h text-ink mb-4"><?= e(__($h['title'])) ?></h2>
                    <p class="text-ink-2 leading-relaxed max-w-prose"><?= e(__($h['text'])) ?></p>
                    <?php hobby_more($h); ?>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8" data-gallery>
                        <?php foreach (hobby_photos($h) as $p): ?>
                            <figure class="kg-pola"><img src="<?= e($p['src']) ?>" alt="<?= e($p['alt']) ?>" class="w-full aspect-square object-contain bg-paper" loading="lazy"></figure>
                        <?php endforeach; ?>
                    </div>
                </section>

            <?php elseif ($b['layout'] === 'side'): $h = $b['items'][0]; ?>
                <!-- side: text left, photo strip right -->
                <section id="<?= e($h['slug']) ?>" class="scroll-mt-24 grid gap-8 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-4">
                        <h2 class="kg-h text-ink mb-4"><?= e(__($h['title'])) ?></h2>
                        <p class="text-ink-2 leading-relaxed max-w-prose"><?= e(__($h['text'])) ?></p>
                    </div>
                    <div class="lg:col-span-8" data-gallery>
                        <div class="kg-sheet p-3 kg-tilt-r"><span class="kg-tape" aria-hidden="true"></span>
                            <?php photo_carousel(json_encode(hobby_photos($h)), __($h['title']), 'w-full sm:w-1/2', 'h-64 sm:h-80', 'object-cover'); ?>
                        </div>
                    </div>
                </section>

            <?php elseif ($b['layout'] === 'trio'): ?>
                <!-- trio: small cards in a row -->
                <div>
                    <p class="kg-note text-muted mb-6"><?= e(__('hobbies_outdoor')) ?></p>
                    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3 items-start">
                        <?php foreach ($b['items'] as $j => $h): ?>
                            <section id="<?= e($h['slug']) ?>" class="scroll-mt-24 kg-sheet p-4 <?= $j % 2 ? 'kg-tilt-r' : 'kg-tilt-l' ?>" data-gallery>
                                <span class="kg-tape" aria-hidden="true"></span>
                                <div class="mb-4">
                                    <?php $photos = hobby_photos($h); if ($photos): photo_carousel(json_encode($photos), __($h['title']), 'w-full', 'h-56', 'object-cover'); else: ?>
                                        <div class="h-56 grid place-items-center border-2 border-dashed border-line kg-note text-muted"><?= e(__('photos coming soon')) ?></div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($h['clip'])): $c = $h['clip']; ?>
                                    <!-- a short muted loop: plays only while in view, with a pause button -->
                                    <figure class="kg-clip mb-4">
                                        <video src="<?= e($c['src']) ?>?v=<?= @filemtime(__DIR__ . $c['src']) ?>" poster="<?= e($c['poster']) ?>" muted loop playsinline preload="none" aria-label="<?= e(__($c['label'])) ?>" data-clip></video>
                                        <button type="button" class="kg-clip-btn" data-clip-toggle aria-label="<?= e(__('Play video')) ?>" data-play="<?= e(__('Play video')) ?>" data-pause="<?= e(__('Pause video')) ?>">
                                            <svg class="kg-clip-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z" fill="currentColor"/></svg>
                                            <svg class="kg-clip-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z" fill="currentColor"/></svg>
                                        </button>
                                        <figcaption class="kg-note text-xl text-ink-2 mt-1"><?= e(__($c['note'])) ?></figcaption>
                                    </figure>
                                <?php endif; ?>
                                <h2 class="font-hand text-3xl font-bold text-ink mb-1"><?= e(__($h['title'])) ?></h2>
                                <p class="text-sm text-ink-2 leading-relaxed"><?= e(__($h['text'])) ?></p>
                            </section>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php else: $h = $b['items'][0]; $photos = hobby_photos($h); ?>
                <!-- polaroids: text left, a loose pile of photos right -->
                <section id="<?= e($h['slug']) ?>" class="scroll-mt-24 grid gap-10 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-4">
                        <h2 class="kg-h text-ink mb-4"><?= e(__($h['title'])) ?></h2>
                        <p class="text-ink-2 leading-relaxed max-w-prose"><?= e(__($h['text'])) ?></p>
                    </div>
                    <div class="lg:col-span-8">
                        <div class="kg-pile" data-gallery data-pile>
                            <?php foreach ($photos as $k => $p): ?>
                                <figure class="kg-pola" data-pos="<?= $k ?>">
                                    <img src="<?= e($p['src']) ?>" alt="<?= e($p['alt']) ?>" class="w-full aspect-square object-cover" loading="lazy">
                                </figure>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($photos) > 3): ?>
                            <p class="text-center mt-4">
                                <button type="button" class="kg-btn" data-pile-next>↻ <?= e(__('next photo')) ?></button>
                                <span class="kg-note text-muted ml-2"><?= e(sprintf(__('%d photos'), count($photos))) ?></span>
                            </p>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>

        <?php endforeach; ?>
    </div>
</article>

<script>
    // short video loops: only load and play while (half) in view; the button pauses for good.
    // Reduced motion: nothing plays by itself, the button starts it.
    document.querySelectorAll('.kg-clip').forEach((fig) => {
        const video = fig.querySelector('[data-clip]');
        const btn = fig.querySelector('[data-clip-toggle]');
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        let userPaused = reduce, inView = false;
        const show = () => {
            const playing = !video.paused;
            fig.classList.toggle('is-playing', playing);
            btn.setAttribute('aria-label', playing ? btn.dataset.pause : btn.dataset.play);
        };
        const update = () => {
            if (inView && !userPaused) video.play().catch(() => {});
            else video.pause();
        };
        video.addEventListener('play', show);
        video.addEventListener('pause', show);
        btn.addEventListener('click', () => { userPaused = !video.paused; if (!userPaused) inView = true; update(); });
        new IntersectionObserver(([e]) => { inView = e.isIntersecting; update(); }, { threshold: 0.5 }).observe(video);
    });

    // the polaroid pile: three in view, the button moves the front one to the back
    document.querySelectorAll('[data-pile]').forEach((pile) => {
        const btn = pile.parentElement.querySelector('[data-pile-next]');
        if (!btn) return;
        const cards = [...pile.children];
        btn.addEventListener('click', () => {
            cards.forEach((c) => (c.dataset.pos = (Number(c.dataset.pos) + cards.length - 1) % cards.length));
        });
    });
</script>

<?php require 'includes/footer.php'; ?>

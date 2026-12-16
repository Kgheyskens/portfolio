<?php
// One project: /projects/{slug}  (data in includes/projects_data.php)
$currentPage = 'projects';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';

$slug = $_GET['slug'] ?? '';
$p = projects_all()[$slug] ?? null;
if (!$p) {
    http_response_code(404);
    $_GET['code'] = '404';
    require 'error.php';
    exit;
}
$photos = project_photos($p['folder']);
$groups = project_groups();
$textTitles = ['context' => __('Why'), 'realisations' => __('What I built'), 'contribution' => __('My part')];

$title = $p['title'] . ' · Kayn Gheyskens';
$description = __($p['what']);
require 'includes/header.php';
require 'includes/navigation.php';
?>

<article class="max-w-7xl mx-auto py-8">
    <a href="/projects" class="kg-note inline-flex items-center min-h-11 mb-4">← <?= e(__('All projects')) ?></a>

    <header class="mb-10">
        <p class="kg-note text-muted"><?= e($groups[$p['group']]) ?> · <?= e($p['year']) ?> · <?= e(__($p['course'])) ?></p>
        <h1 class="text-5xl leading-tight font-semibold text-ink">
            <?= e($p['title']) ?>
            <?php if ($p['status'] === 'wip'): ?><span class="kg-note kg-mark text-2xl align-middle"><?= e(__('work in progress')) ?></span><?php endif; ?>
        </h1>
    </header>

    <div class="grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <?php if ($photos): ?>
                <?php photo_carousel(json_encode($photos), __('Photos'), 'w-full', 'h-64 sm:h-80', 'object-contain'); ?>
            <?php else: ?>
                <div class="aspect-video grid place-items-center border-2 border-dashed border-line kg-note text-muted"><?= e(__('sketch coming soon')) ?></div>
            <?php endif; ?>
        </div>

        <aside class="lg:col-span-5">
            <div class="kg-sheet p-6 kg-tilt-r">
                <span class="kg-tape" aria-hidden="true"></span>
                <!-- every fact on its own line, with a clear label -->
                <dl class="kg-facts mb-6">
                    <div><dt><?= e(__('what')) ?></dt><dd><?= e(__($p['what'])) ?></dd></div>
                    <div><dt><?= e(__('role')) ?></dt><dd><?= e(__($p['role'])) ?></dd></div>
                    <div><dt><?= e(__('habitat')) ?></dt><dd class="kg-tools"><?php tool_links($p['stack']); ?></dd></div>
                    <?php if ($p['editors']): ?><div><dt><?= e(__('Worked in')) ?></dt><dd class="kg-tools"><?php tool_links($p['editors']); ?></dd></div><?php endif; ?>
                    <div><dt><?= e(__('Course')) ?></dt><dd><?= e(__($p['course'])) ?></dd></div>
                    <div><dt><?= e(__('Year')) ?></dt><dd><?= e($p['year']) ?></dd></div>
                    <div><dt><?= e(__('Status')) ?></dt><dd><?= e($p['status'] === 'wip' ? __('work in progress') : __('Finished')) ?></dd></div>
                </dl>

                <?php if ($p['downloads'] || $p['links']): ?>
                    <p class="font-hand font-bold text-2xl text-ink mb-3"><?= e(__('Links and downloads')) ?></p>
                <?php endif; ?>
                <?php if ($p['downloads']): ?>
                    <div class="flex flex-wrap gap-3 mb-4">
                        <?php foreach ($p['downloads'] as [$label, $url, $size]): ?>
                            <?php if ($url): ?>
                                <a href="<?= e($url) ?>" class="kg-btn kg-btn-ink" download><?= e(__($label)) ?><?php if ($size): ?> <span class="text-sm opacity-80">· <?= e($size) ?></span><?php endif; ?></a>
                            <?php else: ?>
                                <span class="kg-btn" aria-disabled="true"><?= e(__($label)) ?> · <?= e(__('coming soon')) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-sm text-muted mb-4"><?= e(__('apk_note')) ?></p>
                <?php endif; ?>

                <?php if ($p['links']): ?>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($p['links'] as [$label, $url, $type]): ?>
                            <a href="<?= e($url) ?>" class="kg-btn" <?= $type === 'file' ? 'download' : 'target="_blank" rel="noopener noreferrer"' ?>><?= e(__($label)) ?> <?= $type === 'file' ? '↓' : '↗' ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>

    <?php if ($p['texts']): ?>
        <!-- a handwritten nudge at the bottom of the screen: there is more below the photos (js/sketch.js hides it once the story is in view) -->
        <a href="#story" class="kg-cue" data-cue="#story">
            <?= e(__('the story continues')) ?>
            <svg viewBox="0 0 28 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2c-2 10 3 20 0 34M5 27l9 10 9-11"/></svg>
        </a>
        <div id="story" class="mt-10 space-y-10 max-w-prose scroll-mt-24">
            <?php foreach ($p['texts'] as $kind => $key): ?>
                <section>
                    <h2 class="kg-h text-ink mb-3 text-4xl"><u><?= e($textTitles[$kind]) ?></u></h2>
                    <p class="text-ink-2 leading-relaxed"><?= e(__($key)) ?></p>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>

<?php require 'includes/footer.php'; ?>

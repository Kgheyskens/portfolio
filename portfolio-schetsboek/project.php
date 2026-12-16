<?php
// One project: /projects/{slug}  (data in includes/projects_data.php)
$currentPage = 'projects';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';
require 'includes/stacks.php';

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

    <!-- two columns: the photos stay put on the left while you read on the right.
         On a phone: title, photos, facts, story, one under the other. -->
    <div class="kg-case">
        <header class="kg-case-head">
            <p class="kg-note text-muted"><?= e($groups[$p['group']]) ?> · <?= e($p['year']) ?></p>
            <h1 class="text-4xl sm:text-5xl leading-tight font-semibold text-ink">
                <?= e($p['title']) ?>
                <?php if ($p['status'] === 'wip'): ?><span class="kg-note kg-mark text-2xl align-middle"><?= e(__('work in progress')) ?></span><?php endif; ?>
            </h1>
        </header>

        <div class="kg-case-photos">
            <?php if ($photos): ?>
                <?php photo_carousel(json_encode($photos), __('Photos'), 'w-full', 'h-64 sm:h-96', 'object-contain'); ?>
            <?php else: ?>
                <div class="aspect-video grid place-items-center border-2 border-dashed border-line kg-note text-muted"><?= e(__('sketch coming soon')) ?></div>
            <?php endif; ?>
        </div>

        <div class="kg-case-body">
            <p class="text-xl text-ink leading-relaxed"><?= e(__($p['what'])) ?></p>
            <!-- the facts, large and easy to scan -->
            <dl class="kg-case-facts">
                <div class="is-wide"><dt><?= e(__('role')) ?></dt><dd><?= e(__($p['role'])) ?></dd></div>
                <div><dt><?= e(__('Course')) ?></dt><dd><?= e(__($p['course'])) ?></dd></div>
                <div><dt><?= e(__('Status')) ?></dt><dd><?= e($p['status'] === 'wip' ? __('work in progress') : __('Finished')) ?></dd></div>
            </dl>

            <p class="kg-case-label"><?= e(__('habitat')) ?></p>
            <p class="kg-toolwords"><?php foreach ($p['stack'] as $t) {
                // a tool that other projects use too links to them (with a way back here)
                echo count(project_tools()[tool_slug($t)]['projects'] ?? []) > 1 ? tool_word($t, $t, false, $p['slug']) : '<span class="kg-tool is-plain">' . e($t) . '</span>';
            } ?></p>
            <?php if ($p['editors']): ?>
                <p class="kg-case-label"><?= e(__('Worked in')) ?></p>
                <p class="kg-toolwords"><?php foreach ($p['editors'] as $t) echo tool_word($t, $t, false, $p['slug']); ?></p>
            <?php endif; ?>

            <?php if ($folders = stacks_for_project($p['slug'])): ?>
                <!-- back to the CV: the folder(s) this project is the proof for -->
                <?php foreach ($folders as $fid => $f): ?>
                    <a href="/cv#stack-<?= e($fid) ?>" class="kg-case-folder">
                        <svg viewBox="-12 -12 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true"><path d="M-1.6 -10.5h3.2l.6 2.6 2.4 1 2.3-1.4 2.3 2.3-1.4 2.3 1 2.4 2.6.6v3.2l-2.6.6-1 2.4 1.4 2.3-2.3 2.3-2.3-1.4-2.4 1-.6 2.6h-3.2l-.6-2.6-2.4-1-2.3 1.4-2.3-2.3 1.4-2.3-1-2.4-2.6-.6v-3.2l2.6-.6 1-2.4-1.4-2.3 2.3-2.3 2.3 1.4 2.4-1z"/><circle r="3.2"/></svg>
                        <span><span class="kg-note text-muted block"><?= e(__('Part of')) ?></span><b><?= e($f['name']) ?></b> <span class="kg-note"><?= e(__('on my CV')) ?> →</span></span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ($p['downloads'] || $p['links']): ?>
                <p class="kg-case-label"><?= e(__('Links and downloads')) ?></p>
            <?php endif; ?>
            <?php if ($p['downloads']): ?>
                <div class="flex flex-wrap gap-3 mb-3">
                    <?php foreach ($p['downloads'] as [$label, $url, $size]): ?>
                        <?php if ($url): ?>
                            <a href="<?= e($url) ?>" class="kg-btn kg-btn-ink" download><?= e(__($label)) ?><?php if ($size): ?> <span class="text-sm opacity-80">· <?= e($size) ?></span><?php endif; ?></a>
                        <?php else: ?>
                            <span class="kg-btn" aria-disabled="true"><?= e(__($label)) ?> · <?= e(__('coming soon')) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <p class="text-sm text-muted mb-3"><?= e(__('apk_note')) ?></p>
            <?php endif; ?>
            <?php if ($p['links']): ?>
                <div class="flex flex-wrap gap-3">
                    <?php foreach ($p['links'] as [$label, $url, $type]): ?>
                        <a href="<?= e($url) ?>" class="kg-btn" <?= $type === 'file' ? 'download' : 'target="_blank" rel="noopener noreferrer"' ?>><?= e(__($label)) ?> <?= $type === 'file' ? '↓' : '↗' ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($p['texts']): ?>
                <!-- on a phone the story is far below the photos: a handwritten nudge (js/sketch.js hides it once the story is in view) -->
                <a href="#story" class="kg-cue" data-cue="#story">
                    <?= e(__('the story continues')) ?>
                    <svg viewBox="0 0 28 40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2c-2 10 3 20 0 34M5 27l9 10 9-11"/></svg>
                </a>
                <div id="story" class="mt-12 space-y-10 scroll-mt-24">
                    <?php foreach ($p['texts'] as $kind => $key): ?>
                        <section>
                            <h2 class="kg-h text-ink mb-3 text-4xl"><u><?= e($textTitles[$kind]) ?></u></h2>
                            <p class="text-ink-2 leading-relaxed"><?= e(__($key)) ?></p>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php require 'includes/footer.php'; ?>

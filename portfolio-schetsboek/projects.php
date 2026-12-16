<?php
$currentPage = 'projects';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';

$projects = projects_all();
// featured first, then the rest in data order
uasort($projects, fn($a, $b) => (int) $b['featured'] <=> (int) $a['featured']);
$groups = project_groups();

// /projects?tool=php: only the projects that use that tool (links from the CV and the project pages)
$toolKey = (string) ($_GET['tool'] ?? '');
$tool = project_tools()[$toolKey] ?? null;
if ($tool) $projects = array_filter($projects, fn($p) => in_array($p['slug'], $tool['projects'], true));
// only the groups that still have projects; one group left = no filter row needed
$groups = array_intersect_key($groups, array_flip(array_column($projects, 'group')));

$title = __('Projects') . ' · Kayn Gheyskens';
$description = __('projects_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<section class="max-w-7xl mx-auto py-8">
    <h1 class="kg-h text-ink mb-4"><u><?= e(__('My projects')) ?></u></h1>
    <p class="text-ink-2 max-w-prose mb-8"><?= e(__('projects_intro')) ?></p>

    <?php if ($tool): ?>
        <p class="kg-tool-note <?= count($groups) > 1 ? 'mb-6' : 'mb-12' ?>">
            <span class="kg-note text-2xl text-ink"><?= e(str_replace(['{tool}', '{n}'], [$tool['label'], count($projects)], __(count($projects) === 1 ? 'tool_filter_one' : 'tool_filter_many'))) ?></span>
            <a href="/projects" class="kg-note underline underline-offset-4 inline-flex items-center min-h-11">✕ <?= e(__('Show all projects')) ?></a>
        </p>
    <?php endif; ?>

    <?php if (count($groups) > 1): ?>
    <div class="flex flex-wrap items-center gap-2 mb-12" data-filter-group="#project-list" role="group" aria-label="<?= e(__('Filter')) ?>">
        <button type="button" class="kg-chip" data-filter="all" aria-pressed="true"><?= e(__('All')) ?></button>
        <?php foreach ($groups as $key => $label): ?>
            <button type="button" class="kg-chip" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?></button>
        <?php endforeach; ?>
        <span class="sr-only" aria-live="polite" data-filter-status data-template="<?= e(__('{n} projects shown')) ?>"></span>
    </div>
    <?php endif; ?>

    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3" id="project-list">
        <?php $i = 0; foreach ($projects as $p): $photo = project_photos($p['folder'])[0] ?? null; ?>
            <a href="/projects/<?= e($p['slug']) ?>" data-cat="<?= e($p['group']) ?>"
               class="kg-sheet p-4 block text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-action <?= $i++ % 2 ? 'kg-tilt-r' : 'kg-tilt-l' ?>">
                <span class="kg-tape" aria-hidden="true"></span>
                <?php if ($photo): sketch_img($photo['src'], $photo['alt'], 'aspect-video'); else: ?>
                    <div class="aspect-video grid place-items-center border border-dashed border-line kg-note text-muted"><?= e(__('sketch coming soon')) ?></div>
                <?php endif; ?>
                <p class="kg-note text-base text-muted mt-4"><?= e($groups[$p['group']]) ?> · <?= e($p['year']) ?><?php if ($p['status'] === 'wip'): ?> · <?= e(__('work in progress')) ?><?php endif; ?></p>
                <h2 class="text-xl font-semibold mb-2"><?= e($p['title']) ?></h2>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('what')) ?></b><?= e(__($p['what'])) ?></p>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('role')) ?></b><?= e(__($p['role'])) ?></p>
                <p class="kg-field text-sm text-ink-2"><b><?= e(__('habitat')) ?></b><?= e(implode(' · ', $p['stack'])) ?></p>
            </a>
        <?php endforeach; ?>
    </div>

    <p class="kg-note mt-16"><?= e(__('projects_footer_note')) ?> <a href="/creations" class="underline underline-offset-4"><?= e(__('Creations')) ?> →</a></p>
</section>

<?php require 'includes/footer.php'; ?>

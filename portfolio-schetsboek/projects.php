<?php
$currentPage = 'projects';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';
require 'includes/stacks.php';

$projects = projects_all();
// featured first, then the rest in data order
uasort($projects, fn($a, $b) => (int) $b['featured'] <=> (int) $a['featured']);
$groups = project_groups();

// /projects?tool=php (from a label) or ?stack=laravel (from a CV folder): that tool or folder on top,
// its projects large, and the rest of my projects small below. Never a lonely card in an empty grid.
$toolKey = (string) ($_GET['tool'] ?? '');
$tool = project_tools()[$toolKey] ?? null;
$stackKey = (string) ($_GET['stack'] ?? '');
// where the visitor came from, for the back button: 'cv' or a project slug
$from = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['from'] ?? ''));
$stack = skill_stacks()[$stackKey] ?? null;
$focus = null;
if ($tool) {
    $folders = stacks_for_tool($toolKey);
    $also = [];
    foreach ($folders as $f) foreach ($f['tools'] as $t) {
        [$l, $tt] = skill_pair($t);
        if (tool_slug($tt) !== $toolKey && tool_url($tt)) $also[tool_slug($tt)] = [$l, $tt, $f['tape']];
    }
    $focus = ['kind' => 'tool', 'name' => $tool['label'], 'slugs' => $tool['projects'], 'mark' => $toolKey, 'folders' => $folders, 'also' => $also,
              'line' => str_replace(['{tool}', '{n}'], [$tool['label'], count($tool['projects'])], __(count($tool['projects']) === 1 ? 'tool_filter_one' : 'tool_filter_many'))];
} elseif ($stack) {
    $also = [];
    foreach ($stack['tools'] as $t) { [$l, $tt] = skill_pair($t); if (tool_url($tt)) $also[tool_slug($tt)] = [$l, $tt, $stack['tape']]; }
    $focus = ['kind' => 'stack', 'name' => $stack['name'], 'slugs' => $stack['projects'], 'mark' => null, 'folders' => [$stackKey => $stack], 'also' => $also,
              'line' => $stack['can']];
}

$title = __('Projects') . ' · Kayn Gheyskens';
$description = __('projects_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<section class="max-w-7xl mx-auto py-8">
<?php if ($focus):
    $all = projects_all();
    $mine = array_map(fn($slug) => $all[$slug], $focus['slugs']);
    $others = array_diff_key($all, array_flip($focus['slugs']));
?>
    <!-- back to where you came from: the CV, the project you were reading, or else all projects -->
    <?php if ($from === 'cv'): ?>
        <a href="/cv#<?= $tool ? 'skills' : 'stack-' . e($stackKey) ?>" class="kg-btn mb-6">← <?= e(__('Back to my CV')) ?></a>
    <?php elseif (isset($all[$from])): ?>
        <a href="/projects/<?= e($from) ?>" class="kg-btn mb-6">← <?= e(str_replace('{project}', $all[$from]['title'], __('Back to {project}'))) ?></a>
    <?php else: ?>
        <a href="/projects" class="kg-note inline-flex items-center min-h-11 mb-4">← <?= e(__('All projects')) ?></a>
    <?php endif; ?>
    <!-- the tool or folder on top: what it is part of and what goes with it -->
    <header class="kg-focus-head kg-sheet kg-tilt-l">
        <span class="kg-tape" aria-hidden="true"></span>
        <div>
            <h1 class="kg-h text-ink mb-2"><?= e($focus['name']) ?></h1>
            <p class="text-lg text-ink-2 max-w-prose"><?= e($focus['line']) ?></p>
            <?php if ($focus['kind'] === 'tool' && $focus['folders']): ?>
                <p class="mt-3 text-ink-2"><?= e(__('Part of')) ?>:
                    <?php $k = 0; foreach ($focus['folders'] as $fid => $f): ?><?= $k++ ? ', ' : '' ?><a href="/cv#stack-<?= e($fid) ?>" class="font-hand text-hand-l font-bold text-action underline underline-offset-4"><?= e($f['name']) ?></a><?php endforeach; ?>
                    <span class="kg-note">(<?= e(__('on my CV')) ?>)</span>
                </p>
            <?php endif; ?>
            <?php if ($focus['also']): ?>
                <p class="kg-note text-muted mt-4 mb-2"><?= e($focus['kind'] === 'tool' ? __('Also in this folder') : __('habitat')) ?></p>
                <p class="kg-toolwords text-lg"><?php foreach ($focus['also'] as [$l, $tt]) echo tool_word($l, $tt, false, $from); ?></p>
            <?php endif; ?>
        </div>
        <a href="/projects" class="kg-note underline underline-offset-4 inline-flex items-center min-h-11 md:self-start">✕ <?= e(__('Show all projects')) ?></a>
    </header>

    <!-- its projects, large: photo beside the text, the tool marked in what it was built with -->
    <div class="space-y-10">
        <?php foreach ($mine as $i => $p): $photo = project_photos($p['folder'])[0] ?? null; ?>
            <a href="/projects/<?= e($p['slug']) ?>" class="kg-sheet kg-focus-card text-ink <?= $i % 2 ? 'kg-tilt-r' : 'kg-tilt-l' ?>">
                <span class="kg-tape" aria-hidden="true"></span>
                <?php if ($photo): sketch_img($photo['src'], $photo['alt'], 'aspect-video'); else: ?>
                    <div class="aspect-video grid place-items-center border border-dashed border-line kg-note text-muted"><?= e(__('sketch coming soon')) ?></div>
                <?php endif; ?>
                <div>
                    <p class="kg-note text-base text-muted"><?= e($groups[$p['group']]) ?> · <?= e($p['year']) ?><?php if ($p['status'] === 'wip'): ?> · <?= e(__('work in progress')) ?><?php endif; ?></p>
                    <h2 class="text-2xl font-semibold mb-2"><?= e($p['title']) ?></h2>
                    <p class="kg-field text-ink-2"><b><?= e(__('what')) ?></b><?= e(__($p['what'])) ?></p>
                    <p class="kg-field text-ink-2"><b><?= e(__('role')) ?></b><?= e(__($p['role'])) ?></p>
                    <p class="kg-field text-sm text-ink-2"><b><?= e(__('habitat')) ?></b><?php
                        echo implode(' · ', array_map(function ($t) use ($focus) {
                            $on = $focus['mark'] && (tool_slug($t) === $focus['mark'] || ($focus['mark'] === 'apis' && preg_match('/\bAPI\b/', $t)));
                            return $on ? '<mark>' . e($t) . '</mark>' : e($t);
                        }, $p['stack'])); ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- the rest, small: there is more to see -->
    <h2 class="kg-h text-ink text-4xl mt-20 mb-6"><?= e(__('My other projects')) ?></h2>
    <div class="kg-others">
        <?php foreach ($others as $p): $photo = project_photos($p['folder'])[0] ?? null; ?>
            <a href="/projects/<?= e($p['slug']) ?>">
                <?php if ($photo): ?><img src="<?= e($photo['src']) ?>" alt="" loading="lazy" data-no-zoom><?php endif; ?>
                <span class="block font-medium"><?= e($p['title']) ?></span>
                <span class="kg-note text-base text-muted"><?= e($groups[$p['group']]) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <h1 class="kg-h text-ink mb-4"><u><?= e(__('My projects')) ?></u></h1>
    <p class="text-ink-2 max-w-prose mb-8"><?= e(__('projects_intro')) ?></p>


    <?php if (count($groups) > 1): ?>
    <div class="kg-chips mb-12" data-swipe-hint="<?= e(__('Swipe for more')) ?>" data-filter-group="#project-list" role="group" aria-label="<?= e(__('Filter')) ?>">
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

<?php endif; ?>

    <p class="kg-note mt-16"><?= e(__('projects_footer_note')) ?> <a href="/creations" class="underline underline-offset-4"><?= e(__('Creations')) ?> →</a></p>
</section>

<?php require 'includes/footer.php'; ?>

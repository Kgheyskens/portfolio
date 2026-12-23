<?php
$currentPage = 'creations';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';

$creations = require 'includes/creations_data.php';
$cats = ['food' => __('Food'), 'art' => __('Drawing & paint'), 'print' => __('3D print'), 'tech' => __('Tech & setup')];
$counts = array_count_values(array_column($creations, 'cat'));

$title = __('Creations') . ' · Kayn Gheyskens';
$description = __('creations_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<section class="max-w-7xl mx-auto py-8">
    <h1 class="kg-h text-ink mb-4"><u><?= e(__('Off the screen')) ?></u></h1>
    <p class="text-ink-2 max-w-prose mb-8"><?= e(__('creations_intro')) ?></p>

    <div class="kg-chips mb-12" data-swipe-hint="<?= e(__('Swipe for more')) ?>" data-filter-group="#creation-list" role="group" aria-label="<?= e(__('Filter')) ?>">
        <button type="button" class="kg-chip" data-filter="all" aria-pressed="true"><?= e(__('All')) ?> <span class="text-base text-muted ml-1"><?= count($creations) ?></span></button>
        <?php foreach ($cats as $key => $label): ?>
            <button type="button" class="kg-chip" data-filter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?> <span class="text-base text-muted ml-1"><?= (int) ($counts[$key] ?? 0) ?></span></button>
        <?php endforeach; ?>
        <span class="sr-only" aria-live="polite" data-filter-status data-template="<?= e(__('{n} creations shown')) ?>"></span>
    </div>

    <div class="kg-creations grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4" id="creation-list">
        <?php foreach ($creations as $c):
            $hasImage = !empty($c['image']) && is_file(__DIR__ . '/' . ltrim($c['image'], '/'));
            $name = __($c['name']);
        ?>
            <figure class="kg-pola" data-cat="<?= e($c['cat']) ?>">
                <?php if ($hasImage): ?>
                    <img src="<?= e($c['image']) ?>" alt="<?= e($name) ?>" class="w-full aspect-square object-cover" loading="lazy">
                <?php else: ?>
                    <div class="w-full aspect-square grid place-items-center border border-dashed border-line kg-note text-muted text-center px-2"><?= e(__('photo coming soon')) ?></div>
                <?php endif; ?>
                <figcaption>
                    <?php if (!empty($c['link'])): ?>
                        <a href="<?= e($c['link']) ?>" class="underline underline-offset-4"><?= e($name) ?></a>
                    <?php else: ?>
                        <?= e($name) ?>
                    <?php endif; ?>
                    <?php if (!empty($c['note'])): ?><span class="block kg-note text-lg"><?= e(__($c['note'])) ?></span><?php endif; ?>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>

    <!-- empty state: a filter (or a link like ?cat=...) that matches nothing -->
    <div class="kg-empty" data-filter-empty hidden>
        <p class="kg-note"><?= e(__('creations_empty')) ?></p>
        <button type="button" class="kg-btn" data-filter-reset><?= e(__('Show everything')) ?></button>
    </div>

    <p class="kg-note mt-16"><?= e(__('creations_footer_note')) ?> <a href="/projects" class="underline underline-offset-4"><?= e(__('Projects')) ?> →</a></p>
</section>

<?php require 'includes/footer.php'; ?>

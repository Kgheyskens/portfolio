<?php
$currentPage = 'creations';
require 'includes/init.php';
require 'includes/components.php';

$creations = require 'includes/creations_data.php';

$title = __('creations_page_title');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<div class="py-8 sm:py-12" x-data="{ shown: {} }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Title -->
        <div x-intersect.once="shown.title = true"
             :class="shown.title ? 'reveal-visible' : 'reveal-enter'"
             class="text-center mb-8 sm:mb-12">
            <h1 class="text-3xl sm:text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-brand-blue-500 to-brand-green-500 mb-4"><?= e(__('creations_page_title')) ?></h1>
            <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto"><?= e(__('creations_page_subtitle')) ?></p>
        </div>

        <!-- Creations Grid. Flexbox + justify-center rather than CSS grid: grid
             tracks are fixed for every row, so a trailing partial row would stay
             left-aligned. Flex-wrap justifies each wrapped line on its own, so a
             short last row centers itself while full rows look identical. -->
        <div id="creations-grid" class="tilt-grid flex flex-wrap justify-center gap-4 sm:gap-6">
            <?php foreach ($creations as $i => $item):
                $name = trim($item['name'] ?? '') !== '' ? $item['name'] : (__('creations_dish_label') . ' #' . ($i + 1));
                $image = $item['image'] ?? null;
                $date = $item['date'] ?? null;
                $hasImage = $image && file_exists(__DIR__ . '/' . ltrim($image, '/'));
            ?>
            <div class="reveal-item tilt-card w-[calc(50%-0.5rem)] sm:w-[calc(33.333%-1rem)] lg:w-[calc(25%-1.125rem)] <?= $hasImage ? '' : 'gradient-border' ?>">
                <?php glass_card_open('h-full flex flex-col'); ?>
                    <div class="aspect-square bg-gray-100 dark:bg-gray-700/40 relative overflow-hidden">
                        <?php if ($hasImage): ?>
                            <img src="<?= e($image) ?>" alt="<?= e($name) ?>" class="w-full h-full object-cover" loading="lazy">
                        <?php else: ?>
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-gray-400 dark:text-gray-500 bg-gradient-to-br from-brand-blue-50 to-brand-green-50 dark:from-gray-700/40 dark:to-gray-800/40" data-no-zoom>
                                <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18-3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                <span class="text-xs font-medium text-center px-2"><?= e(__('creations_photo_coming_soon')) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-3 sm:p-4 text-center mt-auto">
                        <p class="font-semibold text-sm sm:text-base text-gray-800 dark:text-white truncate"><?= e($name) ?></p>
                        <?php if ($date): ?><p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5"><?= e($date) ?></p><?php endif; ?>
                    </div>
                <?php glass_card_close(); ?>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.staggerReveal) window.staggerReveal('#creations-grid', '.reveal-item');
    });
</script>

<?php require 'includes/footer.php'; ?>

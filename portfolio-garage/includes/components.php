<?php

function glass_card_open($class = '') {
    echo '<div class="spotlight-card bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-lg rounded-xl sm:rounded-2xl border border-gray-200/60 dark:border-gray-700/60 ' . $class . '">';
}

function glass_card_close() {
    echo '</div>';
}

function skill_bar($name, $percentage) {
    ?>
    <div>
        <div class="flex justify-between mb-1">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?= e($name) ?></span>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?= e($percentage) ?>%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-600">
            <div class="bg-gradient-to-r from-brand-blue-500 to-brand-blue-400 h-2.5 rounded-full transition-all duration-1000"
                 style="width: <?= e($percentage) ?>%"></div>
        </div>
    </div>
    <?php
}

/**
 * Renders a skill as a styled badge.
 *
 * @param string $name The name of the skill.
 * @param string $category The category of the skill (e.g., 'Technical', 'Tools', 'Soft').
 */
function skill_badge($name, $category = 'default') {
    $colors = [
        'Technical' => 'bg-blue-200 text-blue-800 dark:bg-blue-500/30 dark:text-blue-100',
        'Hard'      => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'Tools'     => 'bg-green-200 text-green-800 dark:bg-green-500/30 dark:text-green-100',
        'Soft'      => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'Personal'  => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'default'   => 'bg-gray-200 text-gray-800 dark:bg-gray-500/30 dark:text-gray-100',
    ];
    $colorClass = $colors[$category] ?? $colors['default'];
    ?>
    <span class="inline-block px-3 py-1 text-sm font-medium rounded-full <?= $colorClass ?>">
        <?= e($name) ?>
    </span>
    <?php
}

/**
 * Renders an item in a vertical timeline format.
 *
 * @param string $title The main title (e.g., job role, degree).
 * @param string $subtitle The secondary text (e.g., company, school).
 * @param string $years The time period.
 * @param array $details A list of details or responsibilities.
 */
function timeline_item($title, $subtitle, $years, $details = []) {
    ?>
    <div class="py-3">
        <p class="text-xs font-medium text-brand-blue-500 dark:text-brand-blue-300 mb-0.5"><?= e($years) ?></p>
        <h4 class="text-base font-bold text-gray-800 dark:text-white leading-snug"><?= e($title) ?></h4>
        <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><?= e($subtitle) ?></p>
        <?php if (!empty($details)): ?>
            <div class="mt-2 space-y-1">
                <?php foreach ($details as $detail): ?>
                    <p class="text-sm text-gray-600 dark:text-gray-200 leading-relaxed"><?= e($detail) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Swipeable photo carousel (logic in js/carousel.js).
 * Swipe on touch, arrow buttons on desktop, arrow keys when the strip has focus.
 *
 * @param string $photosJs   JS expression that returns [{src, alt}, ...]. Evaluated
 *                           in the surrounding Alpine scope, so it may be reactive
 *                           (e.g. "modalImages[activeModal] || []").
 * @param string $label      Accessible name of the photo strip.
 * @param string $itemWidth  Width classes per photo, e.g. "w-full sm:w-1/2".
 * @param string $height     Height classes of the strip.
 */
function photo_carousel($photosJs, $label, $itemWidth = 'w-full sm:w-1/2', $height = 'h-48 sm:h-64 md:h-80') {
    $btn = 'w-11 h-11 flex items-center justify-center rounded-full text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-40 disabled:cursor-default transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue-500';
    ?>
    <div x-data="swipeCarousel(() => <?= e($photosJs) ?>)">
        <!-- Empty state -->
        <div x-show="photos.length === 0" class="<?= $height ?> flex items-center justify-center gap-3 rounded-2xl bg-gray-100 dark:bg-gray-700/50">
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
            <span class="text-sm text-gray-600 dark:text-gray-300"><?= e(__('modal_gallery_placeholder')) ?></span>
        </div>

        <div x-show="photos.length > 0">
            <!-- Photo strip: native horizontal scroll with snap points -->
            <div x-ref="track"
                 @scroll.debounce.50ms="sync()"
                 tabindex="0"
                 role="region"
                 aria-label="<?= e($label) ?>"
                 class="no-scrollbar -mx-1 overflow-x-auto overscroll-x-contain snap-x snap-mandatory rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue-500">
                <ul class="flex">
                    <template x-for="(photo, i) in photos" :key="photo.src">
                        <li class="snap-start shrink-0 px-1 <?= $itemWidth ?> <?= $height ?>">
                            <img :src="photo.src" :alt="photo.alt" class="w-full h-full object-cover rounded-lg bg-gray-100 dark:bg-gray-700/50" loading="lazy" draggable="false">
                        </li>
                    </template>
                </ul>
            </div>

            <!-- Controls: only when there is more than one page -->
            <div x-show="pages > 1" class="mt-2 flex items-center justify-between">
                <button type="button" @click="go(-1)" :disabled="page === 0" aria-label="<?= e(__('Previous')) ?>" class="<?= $btn ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <p class="text-sm tabular-nums text-gray-600 dark:text-gray-300" aria-live="polite">
                    <span x-text="page + 1"></span> / <span x-text="pages"></span>
                </p>
                <button type="button" @click="go(1)" :disabled="page >= pages - 1" aria-label="<?= e(__('Next')) ?>" class="<?= $btn ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Light/dark toggle (a plain button). Lights on = light mode.
 * Behaviour lives in js/lights.js ([data-lights-switch], aria-pressed).
 */
function lights_switch($class = '') {
    ?>
    <button type="button" data-lights-switch aria-pressed="false"
            class="kg-toggle inline-grid place-items-center w-11 h-11 rounded-lg text-ink-2 hover:text-ink hover:bg-surface transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action <?= e($class) ?>"
            aria-label="<?= e(__('Lights (on is light mode, off is dark mode)')) ?>">
        <!-- shown in dark mode: turn the lights on -->
        <svg class="kg-icon-sun w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <!-- shown in light mode: turn the lights off -->
        <svg class="kg-icon-moon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/></svg>
    </button>
    <?php
}

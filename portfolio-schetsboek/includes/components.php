<?php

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
function photo_carousel($photosJs, $label, $itemWidth = 'w-full sm:w-1/2', $height = 'h-48 sm:h-64 md:h-80', $fit = 'object-cover') {
    $btn = 'w-11 h-11 flex items-center justify-center rounded-full text-ink-2 hover:text-ink hover:bg-surface disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer kg-focus';
    ?>
    <div x-data="swipeCarousel(() => <?= e($photosJs) ?>)">
        <!-- Empty state -->
        <div x-show="photos.length === 0" class="<?= $height ?> kg-empty">
            <svg class="w-6 h-6 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
            <span class="kg-note text-muted"><?= e(__('modal_gallery_placeholder')) ?></span>
        </div>

        <div x-show="photos.length > 0">
            <!-- Photo strip: native horizontal scroll with snap points -->
            <div x-ref="track"
                 @scroll.debounce.50ms="sync()"
                 tabindex="0"
                 role="region"
                 aria-label="<?= e($label) ?>"
                 class="no-scrollbar -mx-1 overflow-x-auto overscroll-x-contain snap-x snap-mandatory rounded-lg kg-focus">
                <ul class="flex">
                    <template x-for="(photo, i) in photos" :key="photo.src">
                        <li class="snap-start snap-always shrink-0 px-1 <?= $itemWidth ?> <?= $height ?>">
                            <img :src="photo.src" :alt="photo.alt" class="w-full h-full <?= e($fit) ?> rounded-lg bg-surface" loading="lazy" draggable="false">
                        </li>
                    </template>
                </ul>
            </div>

            <!-- Controls: only when there is more than one page -->
            <div x-show="pages > 1" class="mt-2 flex items-center justify-between">
                <button type="button" @click="go(-1)" :disabled="page === 0" aria-label="<?= e(__('Previous')) ?>" class="<?= $btn ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <p class="text-sm tabular-nums text-ink-2" aria-live="polite">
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
 * A small flag in crayon style: muted colours, a slightly crooked pencil outline
 * and a wobble filter (#kg-rough, defined once in the navigation).
 */
function lang_flag(string $code, string $class = 'w-7 h-5'): void
{
    $shapes = [
        'nl' => '<rect width="30" height="7" class="f-red"/><rect y="7" width="30" height="6" class="f-white"/><rect y="13" width="30" height="7" class="f-blue"/>',
        'de' => '<rect width="30" height="7" class="f-black"/><rect y="7" width="30" height="6" class="f-red"/><rect y="13" width="30" height="7" class="f-gold"/>',
        'fr' => '<rect width="10" height="20" class="f-blue"/><rect x="10" width="10" height="20" class="f-white"/><rect x="20" width="10" height="20" class="f-red"/>',
        'en' => '<rect width="30" height="20" class="f-navy"/><path d="M0 0L30 20M30 0L0 20" class="s-white" stroke-width="4"/><path d="M0 0L30 20M30 0L0 20" class="s-red" stroke-width="1.4"/><path d="M15 0V20M0 10H30" class="s-white" stroke-width="6"/><path d="M15 0V20M0 10H30" class="s-red" stroke-width="3.2"/>',
    ];
    ?>
    <svg class="kg-flag <?= e($class) ?>" viewBox="-1 -1 32 22" aria-hidden="true">
        <g filter="url(#kg-rough)">
            <clipPath id="kg-flag-<?= $code ?>"><path d="M0.4 0.6 L29.6 0 L30 19.5 L0 20 Z"/></clipPath>
            <g clip-path="url(#kg-flag-<?= $code ?>)"><?= $shapes[$code] ?? '' ?></g>
            <path d="M0.4 0.6 L29.6 0 L30 19.5 L0 20 Z" fill="none" class="s-black" stroke-width="1.1" stroke-linejoin="round"/>
        </g>
    </svg>
    <?php
}

/**
 * Light/dark toggle (a plain button). Lights on = light mode.
 * Behaviour lives in js/lights.js ([data-lights-switch], aria-pressed).
 */
function lights_switch($class = '') {
    ?>
    <button type="button" data-lights-switch aria-pressed="false"
            class="kg-toggle inline-grid place-items-center w-11 h-11 rounded-lg text-ink-2 hover:text-ink hover:bg-surface transition-colors kg-focus <?= e($class) ?>"
            aria-label="<?= e(__('Lights (on is light mode, off is dark mode)')) ?>">
        <!-- shown in dark mode: turn the lights on -->
        <svg class="kg-icon-sun w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <!-- shown in light mode: turn the lights off -->
        <svg class="kg-icon-moon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/></svg>
    </button>
    <?php
}

/** The GitHub or LinkedIn logo, in the colour of the text around it. */
function social_icon(string $name, string $class = 'w-5 h-5'): string
{
    $paths = [
        'github' => '<path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>',
        'linkedin' => '<path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>',
    ];
    return '<svg class="' . $class . '" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($paths[$name] ?? '') . '</svg>';
}

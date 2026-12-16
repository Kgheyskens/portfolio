<?php
// Site header: same place and order on every page (AGENTS.md).
// Logo + name (home) · Projects · About · CV · language · light switch.
if (!function_exists('lights_switch')) require_once __DIR__ . '/components.php';

$navLinks = [
    'projects' => ['/projects', __('Projects')],
    'creations' => ['/creations', __('Creations')],
    'about'    => ['/about', __('About Me')],
    'cv'       => ['/cv', __('CV')],
];
$languages = ['en' => 'EN', 'nl' => 'NL', 'fr' => 'FR', 'de' => 'DE'];
$languageNames = ['en' => 'English', 'nl' => 'Nederlands', 'fr' => 'Français', 'de' => 'Deutsch'];
?>
<nav class="kg-nav sticky top-0 z-50" x-data="{ langOpen: false }" aria-label="<?= e(__('Main')) ?>">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-2 sm:gap-4">
        <a href="/" class="flex items-center gap-3 sm:gap-4 mr-auto min-w-0 rounded-lg kg-focus" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?>>
            <span class="kg-logo w-11 h-6 sm:w-18 sm:h-10" aria-hidden="true"></span>
            <span class="font-hand text-hand-m xs:text-hand-xl sm:text-3xl font-bold text-ink whitespace-nowrap">Kayn Gheyskens</span>
        </a>

        <div class="hidden lg:flex items-center gap-1">
            <?php foreach ($navLinks as $key => [$href, $label]): ?>
                <a href="<?= $href ?>"
                   class="inline-flex items-center min-h-11 px-3 rounded-lg text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action <?= $currentPage === $key ? 'text-ink font-medium underline underline-offset-8 decoration-2 decoration-red' : 'text-ink-2 hover:text-ink' ?>"
                   <?= $currentPage === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Language: the current flag; hover (or tap) shows the other languages -->
        <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
            <filter id="kg-rough"><feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="3"/><feDisplacementMap in="SourceGraphic" scale="1.2"/></filter>
        </svg>
        <div class="kg-lang relative" @mouseenter="langOpen = true" @mouseleave="langOpen = false" @keydown.escape="langOpen = false; $refs.langBtn.focus()" @focusout="if (!$el.contains($event.relatedTarget)) langOpen = false">
            <button type="button" x-ref="langBtn" @click="langOpen = !langOpen" :aria-expanded="langOpen.toString()" aria-haspopup="true"
                    class="kg-lang-btn" aria-label="<?= e(__('Language')) ?>: <?= e($languageNames[$locale] ?? 'English') ?>">
                <?php lang_flag($locale); ?>
                <span class="hidden xs:inline text-xs font-medium text-ink"><?= $languages[$locale] ?? 'EN' ?></span>
                <svg class="kg-lang-caret w-3 h-3 text-muted" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M2.5 4.5l3.5 3.5 3.5-3.5"/></svg>
            </button>
            <div x-show="langOpen" x-cloak x-transition.opacity.duration.150ms class="kg-lang-menu">
                <ul class="kg-sheet p-1">
                    <?php foreach ($languages as $code => $label): if ($code === $locale) continue; ?>
                        <li><a href="/lang-switch.php?lang=<?= $code ?>" lang="<?= $code ?>" hreflang="<?= $code ?>" class="kg-lang-item"><?php lang_flag($code); ?> <?= e($languageNames[$code]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php lights_switch(); ?>

        <!-- the three coloured gears from my CV, at the far right: they turn with the scroll and with the lights switch (js/gears.js) -->
        <svg class="kg-cogs hidden sm:block" data-gears="nav" aria-hidden="true" focusable="false"></svg>
    </div>
</nav>

<!-- Phone: the primary routes in a bottom bar, within thumb reach (plain links, no JS) -->
<nav class="bottom-nav lg:hidden fixed inset-x-0 bottom-0 z-50 kg-nav border-t border-line" aria-label="<?= e(__('Primary')) ?>">
    <div class="grid grid-cols-5">
        <?php foreach (['home' => ['/', __('Home')]] + $navLinks as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="flex items-center justify-center min-h-14 px-1 text-center text-xs xs:text-sm leading-tight <?= $currentPage === $key ? 'text-ink font-medium underline underline-offset-4 decoration-2 decoration-red' : 'text-ink-2' ?>"
               <?= $currentPage === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<main class="flex-grow relative z-10 <?= $currentPage === 'home' ? 'pb-16 lg:pb-0' : 'container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8 pb-24 lg:pb-8' ?>">

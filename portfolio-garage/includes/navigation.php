<?php
// Site header: same place and order on every page (AGENTS.md).
// Logo + name (home) · Projects · About · CV · language · light switch.
if (!function_exists('lights_switch')) require_once __DIR__ . '/components.php';

$navLinks = [
    'projects' => ['/projects', __('Projects')],
    'about'    => ['/about', __('About Me')],
    'cv'       => ['/cv', __('CV')],
];
$languages = ['en' => 'EN', 'nl' => 'NL', 'fr' => 'FR', 'de' => 'DE'];
?>
<nav class="bg-page sticky top-0 z-50 border-b border-line" x-data="{ langOpen: false }" aria-label="<?= e(__('Main')) ?>">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center gap-4">
        <a href="/" class="flex items-center gap-2 mr-auto rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?>>
            <img src="/images/KgWorksLogo.png" alt="" class="h-10 w-10 object-contain" loading="eager" fetchpriority="high">
            <span class="text-base sm:text-lg font-semibold text-ink whitespace-nowrap">Kayn Gheyskens</span>
        </a>

        <div class="hidden lg:flex items-center gap-1">
            <?php foreach ($navLinks as $key => [$href, $label]): ?>
                <a href="<?= $href ?>"
                   class="inline-flex items-center min-h-11 px-3 rounded-lg text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action <?= $currentPage === $key ? 'text-ink font-medium underline underline-offset-8 decoration-2 decoration-action' : 'text-ink-2 hover:text-ink' ?>"
                   <?= $currentPage === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>

        <!-- Language: desktop inline, phone in a small menu -->
        <div class="hidden lg:flex items-center" aria-label="<?= e(__('Language')) ?>" role="group">
            <?php foreach ($languages as $code => $label): ?>
                <a href="/lang-switch.php?lang=<?= $code ?>" lang="<?= $code ?>"
                   class="inline-grid place-items-center min-w-11 min-h-11 rounded-lg font-mono text-xs transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action <?= $locale === $code ? 'text-ink font-medium' : 'text-muted hover:text-ink' ?>"
                   <?= $locale === $code ? 'aria-current="true"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </div>
        <div class="relative lg:hidden">
            <button type="button" @click="langOpen = !langOpen" @keydown.escape.window="langOpen = false" :aria-expanded="langOpen.toString()"
                    class="inline-grid place-items-center min-w-11 min-h-11 rounded-lg font-mono text-xs text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-action"
                    aria-label="<?= e(__('Language')) ?>"><?= $languages[$locale] ?? 'EN' ?></button>
            <div x-show="langOpen" x-cloak @click.outside="langOpen = false"
                 class="absolute right-0 top-12 bg-surface border border-line rounded-lg p-1 flex flex-col">
                <?php foreach ($languages as $code => $label): ?>
                    <a href="/lang-switch.php?lang=<?= $code ?>" lang="<?= $code ?>" class="inline-flex items-center min-h-11 px-4 rounded font-mono text-xs <?= $locale === $code ? 'text-ink font-medium' : 'text-muted' ?>"><?= $label ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php lights_switch(); ?>
    </div>
</nav>

<!-- Phone: the primary routes in a bottom bar, within thumb reach (plain links, no JS) -->
<nav class="bottom-nav lg:hidden fixed inset-x-0 bottom-0 z-50 bg-page border-t border-line" aria-label="<?= e(__('Primary')) ?>">
    <div class="grid grid-cols-4">
        <?php foreach (['home' => ['/', __('Home')]] + $navLinks as $key => [$href, $label]): ?>
            <a href="<?= $href ?>" class="flex items-center justify-center min-h-14 text-sm <?= $currentPage === $key ? 'text-ink font-medium underline underline-offset-4 decoration-2 decoration-action' : 'text-ink-2' ?>"
               <?= $currentPage === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<main class="flex-grow relative z-10 <?= $currentPage === 'home' ? 'pb-16 lg:pb-0' : 'container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8 pb-24 lg:pb-8' ?>">

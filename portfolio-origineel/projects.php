<?php
$currentPage = 'projects';
require 'includes/init.php';

require 'includes/components.php';

function skill_badges_from_key($key, $type = 'hard') {
    $text = __($key);
    if (empty($text) || str_starts_with($text, '[')) return '';
    $colors = $type === 'hard'
        ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300'
        : 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300';
    $badges = '';
    foreach (array_map('trim', explode('|', $text)) as $skill) {
        $badges .= '<span class="inline-block px-2.5 py-1 text-xs font-medium rounded-full ' . $colors . '">' . e($skill) . '</span>';
    }
    return $badges;
}

function render_modal($id, $title, $badges_html, $has_ects, $is_group, $tech_html, $images = [], $link = null) {
    ?>
    <template x-if="activeModal === '<?= $id ?>'">
        <div>
            <!-- Header -->
            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-3"><?= $title ?></h2>
                <div class="flex flex-wrap gap-2"><?= $badges_html ?></div>
            </div>

            <div class="space-y-5">
                <!-- Context -->
                <div class="rounded-xl bg-gray-50 dark:bg-gray-700/40 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2"><?= e(__('modal_context_title')) ?></h3>
                    <?php if ($has_ects): ?>
                        <p class="text-sm font-medium text-brand-blue-500 dark:text-brand-blue-300 mb-1.5"><?= e(__("project_{$id}_ects")) ?></p>
                    <?php endif; ?>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed"><?= e(__("project_{$id}_context")) ?></p>
                </div>

                <!-- Realisations -->
                <div class="rounded-xl bg-gray-50 dark:bg-gray-700/40 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2"><?= e(__('modal_realisations_title')) ?></h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed"><?= __("project_{$id}_realisations") ?></p>
                </div>

                <!-- Skills -->
                <div class="rounded-xl bg-gray-50 dark:bg-gray-700/40 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3"><?= e(__('modal_learned_title')) ?></h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2"><?= e(__('modal_hardskills_label')) ?></p>
                            <div class="flex flex-wrap gap-1.5"><?= skill_badges_from_key("project_{$id}_hardskills", 'hard') ?></div>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2"><?= e(__('modal_softskills_label')) ?></p>
                            <div class="flex flex-wrap gap-1.5"><?= skill_badges_from_key("project_{$id}_softskills", 'soft') ?></div>
                        </div>
                    </div>
                </div>

                <?php if ($is_group): ?>
                <!-- Contribution -->
                <div class="rounded-xl bg-gray-50 dark:bg-gray-700/40 p-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2"><?= e(__('modal_contribution_title')) ?></h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed"><?= e(__("project_{$id}_contribution")) ?></p>
                </div>
                <?php endif; ?>

                <!-- Tech tags -->
                <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200 dark:border-gray-700">
                    <?= $tech_html ?>
                </div>

                <?php
                // $link can be: null, a string (single "Visit Website" button),
                // or an array of ['url' => ..., 'label' => ..., 'download' => bool, 'icon' => 'external'|'download']
                $buttons = [];
                if (is_string($link) && $link !== '') {
                    $buttons[] = ['url' => $link, 'label' => __('Visit Website'), 'icon' => 'external'];
                } elseif (is_array($link) && !empty($link)) {
                    $buttons = $link;
                }
                ?>
                <?php if (!empty($buttons)): ?>
                <!-- Action buttons -->
                <div class="pt-3 flex flex-wrap gap-2">
                    <?php foreach ($buttons as $btn):
                        $url      = $btn['url'] ?? '#';
                        $label    = $btn['label'] ?? __('Visit Website');
                        $icon     = $btn['icon'] ?? 'external';
                        $download = !empty($btn['download']);
                        $confirm  = $btn['confirm'] ?? null;
                    ?>
                        <a href="<?= e($url) ?>"
                           <?= $download ? 'download' : 'target="_blank" rel="noopener noreferrer"' ?>
                           <?php if ($confirm): ?>onclick="return confirm(<?= htmlspecialchars(json_encode($confirm), ENT_QUOTES, 'UTF-8') ?>);"<?php endif; ?>
                           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-brand-blue-500 hover:bg-brand-blue-600 rounded-lg transition-colors">
                            <?php if ($icon === 'download'): ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <?php endif; ?>
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </template>
    <?php
}

function tech_tag($label) {
    return '<span class="px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg">' . e($label) . '</span>';
}

$title = __('My Projects');
require 'includes/header.php';
require 'includes/navigation.php';
?>

<script>
    <?php
    // Each project has its own folder under /images/{folder}/ with files 1.jpg, 2.jpg, ...
    // The number of images is detected automatically and must be in pairs of 2 (2, 4, 6, 8, ...).
    // Any trailing unpaired image (e.g. a 5th when there are 5) is dropped so the grid stays even.
    // The Alpine carousel re-groups them based on viewport:
    //   - mobile (<sm): 1 image per slide  → N slides
    //   - sm and up:    2 images per slide → N/2 slides
    $projectCarousel = function($folder, $label) {
        $dir = __DIR__ . "/images/$folder";
        $count = 0;
        // Count sequential images starting at 1.jpg until one is missing.
        while (is_file("$dir/" . ($count + 1) . ".jpg")) {
            $count++;
        }
        // Enforce pairs of 2 — drop a trailing unpaired image if present.
        $count -= ($count % 2);
        $images = [];
        for ($i = 1; $i <= $count; $i++) {
            $file = "$dir/$i.jpg";
            // Append mtime as cache-buster so swapping images never serves stale cached copies.
            $v = @filemtime($file) ?: 0;
            $images[] = ['src' => "/images/$folder/$i.jpg?v=$v", 'alt' => "$label $i"];
        }
        return $images;
    };
    ?>
    window.__modalImages = <?= json_encode([
        'gamescope'    => $projectCarousel('gamescope',    'GameScope'),
        'breendonk'    => $projectCarousel('breendonk',    'Breendonk'),
        'kvvrauw'      => $projectCarousel('kvvrauw',      'KVV Rauw'),
        'feestoptafel' => $projectCarousel('feestoptafel', 'Feest Op Tafel'),
        'plc'          => $projectCarousel('plc',          'PLC'),
        'circuithack'  => $projectCarousel('circuithack',  'CircuitHack'),
        'vault'        => $projectCarousel('vault',        'Vault'),
        'monsterbook'  => $projectCarousel('monsterbook',  'Monster Book'),
        'mural'        => $projectCarousel('mural',        'Mural'),
        'eastereggs'   => $projectCarousel('eastereggs',   'Easter Eggs'),
        'gameroom'     => $projectCarousel('gameroom',     'Gameroom'),
    ]) ?>;

    // Prefetch all project modal images after page load so modals open instantly.
    // Uses requestIdleCallback and concurrency-limited loader to avoid blocking initial render.
    (function prefetchModalImages() {
        const urls = [];
        for (const key in window.__modalImages) {
            for (const img of window.__modalImages[key]) urls.push(img.src);
        }
        if (!urls.length) return;

        const CONCURRENCY = 4;
        let i = 0;
        const next = () => {
            if (i >= urls.length) return;
            const url = urls[i++];
            const im = new Image();
            im.onload = im.onerror = next;
            im.src = url;
        };
        const start = () => { for (let k = 0; k < CONCURRENCY; k++) next(); };
        const schedule = () => (window.requestIdleCallback || ((cb) => setTimeout(cb, 200)))(start);

        if (document.readyState === 'complete') schedule();
        else window.addEventListener('load', schedule, { once: true });
    })();
</script>
<div class="py-8 sm:py-12"
     x-data="{
        shown: {},
        activeModal: null,
        slide: 0,
        modalImages: window.__modalImages,
        viewport: (window.matchMedia('(min-width: 640px)').matches ? 'sm' : 'xs'),
        autoplay: null,
        perSlide() { return this.viewport === 'xs' ? 1 : 2; },
        slides(key) {
            const imgs = this.modalImages[key] || [];
            const per = this.perSlide();
            const groups = [];
            for (let i = 0; i < imgs.length; i += per) groups.push(imgs.slice(i, i + per));
            return groups;
        },
        currentSlides() { return this.slides(this.activeModal); },
        startAutoplay() {
            this.stopAutoplay();
            const total = this.currentSlides().length;
            if (total < 2) return;
            this.autoplay = setInterval(() => {
                const t = this.currentSlides().length;
                if (t > 1) this.slide = (this.slide + 1) % t;
            }, 4000);
        },
        stopAutoplay() { if (this.autoplay) { clearInterval(this.autoplay); this.autoplay = null; } }
     }"
     @keydown.escape.window="activeModal = null"
     x-effect="document.body.classList.toggle('modal-open', !!activeModal)"
     x-init="
        $watch('activeModal', (v) => { slide = 0; v ? startAutoplay() : stopAutoplay(); });
        const mq = window.matchMedia('(min-width: 640px)');
        const onChange = (e) => {
            viewport = e.matches ? 'sm' : 'xs';
            slide = 0;
            if (activeModal) { stopAutoplay(); startAutoplay(); }
        };
        mq.addEventListener ? mq.addEventListener('change', onChange) : mq.addListener(onChange);
     ">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div x-intersect.once="shown.header = true"
             :class="shown.header ? 'reveal-visible' : 'reveal-enter'"
             class="text-center mb-10 sm:mb-16">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-3 sm:mb-4 leading-tight pb-1 bg-clip-text text-transparent bg-gradient-to-r from-brand-blue-500 to-brand-green-500"><?= e(__('My Projects')) ?></h1>
            <p class="text-base sm:text-lg md:text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto px-2">
                <?= e(__('projects_subtitle')) ?>
            </p>
        </div>

        <!-- Stage 1: 2nd Year Thomas More -->
        <div x-intersect.once="shown.s1 = true"
             :class="shown.s1 ? 'reveal-visible' : 'reveal-enter'"
             class="mb-10 sm:mb-16">
            <div class="flex items-center mb-6 sm:mb-8">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full mr-3 sm:mr-4 shrink-0 timeline-donut timeline-donut-red"></div>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white"><?= e(__('2nd Year Thomas More')) ?></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8 ml-4 sm:ml-6 border-l-2 border-red-200 dark:border-red-800 pl-4 sm:pl-8">
                <!-- GameScope -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'gamescope'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Web App')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('GameScope')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_gamescope_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Laravel')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Livewire')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Tailwind')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>

                <!-- Breendonk Memorial -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'breendonk'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Web')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('Breendonk Memorial')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_breendonk_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('HTML')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('CSS')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Communication Skills')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>

                <!-- KVV Rauw -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'kvvrauw'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Web App')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Group Project')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('KVV Rauw')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_kvvrauw_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('PHP')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Laravel')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Tailwind')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Teamwork')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>

                <!-- Feest op Tafel — 2x2 op middelscherm, full-width op groot scherm (zelfde breedte als 3 andere kaarten samen) -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer lg:col-span-3'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'feestoptafel'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('UX / Prototype')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Group Project')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('Feest op Tafel')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_feestoptafel_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Figma')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Use Cases')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('URS')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('ERD')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>
            </div>
        </div>

        <!-- Stage 2: Secondary School -->
        <div x-intersect.once="shown.s2 = true"
             :class="shown.s2 ? 'reveal-visible' : 'reveal-enter'"
             class="mb-10 sm:mb-16">
            <div class="flex items-center mb-6 sm:mb-8">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full mr-3 sm:mr-4 shrink-0 timeline-donut timeline-donut-blue"></div>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white"><?= e(__('Secondary School')) ?></h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:gap-8 ml-4 sm:ml-6 border-l-2 border-brand-blue-200 dark:border-brand-blue-800 pl-4 sm:pl-8">
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'plc'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-brand-blue-100 dark:bg-brand-blue-900/30 text-brand-blue-700 dark:text-brand-blue-300 rounded-full"><?= e(__('School')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('PLC')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Group Project')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('PLC Screen System')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_plc_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('PLC')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('HMI')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Industrial Automation')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>
            </div>
        </div>

        <!-- Stage 3: 1st Year Thomas More -->
        <div x-intersect.once="shown.s3 = true"
             :class="shown.s3 ? 'reveal-visible' : 'reveal-enter'"
             class="mb-10 sm:mb-16">
            <div class="flex items-center mb-6 sm:mb-8">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full mr-3 sm:mr-4 shrink-0 timeline-donut timeline-donut-green"></div>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white"><?= e(__('1st Year Thomas More')) ?></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-8 ml-4 sm:ml-6 border-l-2 border-green-200 dark:border-green-800 pl-4 sm:pl-8">
                <!-- Circuit-Hack -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'circuithack'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Web')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Group Project')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('Circuit-Hack')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_circuithack_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('HTML')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('CSS')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('JavaScript')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>

                <!-- The Vault -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'vault'">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 mb-3 flex-wrap">
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-full"><?= e(__('Academic')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('IoT')) ?></span>
                                    <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Group Project')) ?></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3"><?= e(__('The Vault')) ?></h3>
                                <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                                    <?= e(__('project_vault_description')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-auto pt-3 sm:pt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('IoT')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Face Scanning')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg"><?= e(__('Security')) ?></span>
                        </div>
                    </div>
                <?php glass_card_close(); ?>
            </div>
        </div>

        <!-- Stage 4: Personal Projects -->
        <div x-intersect.once="shown.s4 = true"
             :class="shown.s4 ? 'reveal-visible' : 'reveal-enter'"
             class="mb-10 sm:mb-16">
            <div class="flex items-center mb-6 sm:mb-8">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full mr-3 sm:mr-4 shrink-0 timeline-donut timeline-donut-purple"></div>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 dark:text-white"><?= e(__('Personal Projects')) ?></h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-8 ml-4 sm:ml-6 border-l-2 border-purple-200 dark:border-purple-800 pl-4 sm:pl-8">
                <!-- Monster Book -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'monsterbook'">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 justify-center flex-wrap">
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full"><?= e(__('Personal')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Art')) ?></span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3 text-center"><?= e(__('Monster Book')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed text-center">
                            <?= e(__('project_monsterbook_description')) ?>
                        </p>
                    </div>
                <?php glass_card_close(); ?>

                <!-- Angel/Devil Mural -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'mural'">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 justify-center flex-wrap">
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full"><?= e(__('Personal')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Art')) ?></span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3 text-center"><?= e(__('Angel/Devil Mural')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed text-center">
                            <?= e(__('project_mural_description')) ?>
                        </p>
                    </div>
                <?php glass_card_close(); ?>

                <!-- Easter Eggs -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'eastereggs'">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 justify-center flex-wrap">
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full"><?= e(__('Personal')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Easter Eggs')) ?></span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3 text-center"><?= e(__('Easter Eggs')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed text-center">
                            <?= e(__('project_eastereggs_description')) ?>
                        </p>
                    </div>
                <?php glass_card_close(); ?>

                <!-- Gameroom — 2x2 op sm (geen col-span), full-width op lg zodat het even breed is als de PLC-kaart -->
                <?php glass_card_open('hover:shadow-xl transition-shadow duration-200 h-full lg:col-span-3 cursor-pointer'); ?>
                    <div class="p-5 sm:p-8 h-full flex flex-col" @click="activeModal = 'gameroom'">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 justify-center flex-wrap">
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-full"><?= e(__('Personal')) ?></span>
                            <span class="px-2.5 sm:px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full"><?= e(__('Gaming')) ?></span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2 sm:mb-3 text-center"><?= e(__('Gameroom Setup')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed text-center">
                            <?= e(__('project_gameroom_description')) ?>
                        </p>
                    </div>
                <?php glass_card_close(); ?>
            </div>
        </div>

    </div>

    <!-- Project Detail Slideout Panel (teleported to body to escape stacking contexts) -->
    <template x-teleport="body">
    <div x-show="activeModal" x-cloak class="fixed inset-0 z-[9999] flex justify-end">

        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50"
             x-show="activeModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="activeModal = null"></div>

        <!-- Slideout Panel -->
        <div class="slideout-panel relative z-10 w-full sm:w-3/4 lg:w-[57%] h-full flex flex-col bg-white dark:bg-gray-800 shadow-2xl border-l border-gray-200/60 dark:border-gray-700/60 sm:rounded-l-2xl"
             x-show="activeModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             @click.stop>

            <!-- Close header -->
            <div class="flex items-center justify-end px-4 py-3 shrink-0 border-b border-gray-200 dark:border-gray-700">
                <button @click="activeModal = null" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-red-100 dark:hover:bg-red-900/30 text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Scrollable content -->
            <div class="overflow-y-auto flex-1 overscroll-contain">

                <!-- Image Carousel — responsive: 1 image/slide on mobile, 2 images/slide on sm+ -->
                <div class="px-5 pt-5 sm:px-8 sm:pt-6" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()">
                    <div class="relative overflow-hidden rounded-xl">
                        <!-- Slides -->
                        <div class="relative h-48 sm:h-64 md:h-80 bg-gray-100 dark:bg-gray-700/50 rounded-xl">
                            <template x-for="(slideGroup, index) in currentSlides()" :key="activeModal + '-' + viewport + '-slide-' + index">
                                <div x-show="slide === index"
                                     x-transition:enter="transition ease-out duration-500"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-300"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute inset-0 grid gap-2 sm:gap-3 p-1"
                                     :class="perSlide() === 1 ? 'grid-cols-1' : 'grid-cols-2'">
                                    <template x-for="(photo, pIndex) in slideGroup" :key="pIndex">
                                        <div class="overflow-hidden rounded-lg">
                                            <img :src="photo.src" :alt="photo.alt" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105" loading="lazy">
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <!-- Placeholder when no images -->
                            <div x-show="!modalImages[activeModal] || modalImages[activeModal].length === 0" class="absolute inset-0 flex items-center justify-center gap-3">
                                <svg class="w-6 h-6 text-gray-300 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/>
                                </svg>
                                <span class="text-xs text-gray-400 dark:text-gray-500"><?= e(__('modal_gallery_placeholder')) ?></span>
                            </div>
                        </div>

                        <!-- Prev/Next Buttons -->
                        <template x-if="currentSlides().length > 1">
                            <div>
                                <button @click="slide = (slide - 1 + currentSlides().length) % currentSlides().length"
                                        class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full bg-white/80 dark:bg-gray-800/80 text-gray-700 dark:text-gray-200 shadow hover:bg-white dark:hover:bg-gray-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <button @click="slide = (slide + 1) % currentSlides().length"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full bg-white/80 dark:bg-gray-800/80 text-gray-700 dark:text-gray-200 shadow hover:bg-white dark:hover:bg-gray-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Dots -->
                    <template x-if="currentSlides().length > 1">
                        <div class="flex justify-center gap-2 mt-3">
                            <template x-for="(slideGroup, index) in currentSlides()" :key="'dot-'+viewport+'-'+index">
                                <button @click="slide = index"
                                        :class="slide === index ? 'bg-brand-blue-500 w-6' : 'bg-gray-300 dark:bg-gray-600 w-2'"
                                        class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Text content -->
                <div class="px-5 pb-6 pt-5 sm:px-8 sm:pb-8 sm:pt-6">

                    <?php
                    $badge = fn($text, $colors) => '<span class="px-3 py-1 text-xs font-semibold ' . $colors . ' rounded-full">' . e(__($text)) . '</span>';
                    $b_red    = 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300';
                    $b_green  = 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300';
                    $b_blue   = 'bg-brand-blue-100 dark:bg-brand-blue-900/30 text-brand-blue-700 dark:text-brand-blue-300';
                    $b_purple = 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300';
                    $b_gray   = 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300';

                    render_modal('gamescope', e(__('GameScope')),
                        $badge('Academic', $b_red) . $badge('Web App', $b_gray),
                        true, false,
                        tech_tag(__('Laravel')) . tech_tag(__('Livewire')) . tech_tag(__('Tailwind')) . tech_tag(__('PHP')),
                        [],
                        [
                            ['url' => 'https://gamescope.kgworks.be/', 'label' => __('Visit Website'), 'icon' => 'external', 'confirm' => __('site_english_only_warning')],
                        ]
                    );

                    render_modal('breendonk', e(__('Breendonk Memorial')),
                        $badge('Academic', $b_red) . $badge('Web', $b_gray),
                        true, false,
                        tech_tag(__('HTML')) . tech_tag(__('CSS')) . tech_tag(__('Communication Skills')),
                        [],
                        [
                            ['url' => 'https://breendonk.netlify.app', 'label' => __('Visit Website'), 'icon' => 'external', 'confirm' => __('site_english_only_warning')],
                        ]
                    );

                    render_modal('kvvrauw', e(__('KVV Rauw')),
                        $badge('Academic', $b_red) . $badge('Web App', $b_gray) . $badge('Group Project', $b_gray),
                        true, true,
                        tech_tag(__('PHP')) . tech_tag(__('Laravel')) . tech_tag(__('Tailwind')) . tech_tag(__('Teamwork')),
                        [],
                        [
                            ['url' => 'https://kvvrauw.davidmaat.be/', 'label' => __('Visit Website'), 'icon' => 'external', 'confirm' => __('site_dutch_only_warning')],
                        ]
                    );

                    render_modal('plc', e(__('PLC Screen System')),
                        $badge('School', $b_blue) . $badge('PLC', $b_gray) . $badge('Group Project', $b_gray),
                        true, true,
                        tech_tag(__('PLC')) . tech_tag(__('HMI')) . tech_tag(__('Industrial Automation')),
                        [],
                        [
                            ['url' => '/files/DCM-stage GIP.pdf', 'label' => __('Download Documentation'), 'icon' => 'download', 'download' => true, 'confirm' => __('plc_doc_warning')],
                        ]
                    );

                    render_modal('circuithack', e(__('Circuit-Hack')),
                        $badge('Academic', $b_green) . $badge('Web', $b_gray) . $badge('Group Project', $b_gray),
                        true, true,
                        tech_tag(__('HTML')) . tech_tag(__('CSS')) . tech_tag(__('JavaScript')),
                        [],
                        [
                            ['url' => 'https://circuit-hack.netlify.app/', 'label' => __('Visit Website'), 'icon' => 'external', 'confirm' => __('site_english_only_warning')],
                        ]
                    );

                    render_modal('vault', e(__('The Vault')),
                        $badge('Academic', $b_green) . $badge('IoT', $b_gray) . $badge('Group Project', $b_gray),
                        true, true,
                        tech_tag(__('IoT')) . tech_tag(__('Face Scanning')) . tech_tag(__('Security')),
                        [],
                        [
                            ['url' => 'https://youtu.be/kmaq1ZMsWic?feature=shared', 'label' => __('Watch Demo Video'), 'icon' => 'external', 'confirm' => __('vault_demo_warning')],
                        ]
                    );

                    render_modal('feestoptafel', e(__('Feest op Tafel')),
                        $badge('Academic', $b_red) . $badge('UX / Prototype', $b_gray) . $badge('Group Project', $b_gray),
                        true, true,
                        tech_tag(__('Figma')) . tech_tag(__('Use Cases')) . tech_tag(__('URS')) . tech_tag(__('ERD')),
                        [],
                        [
                            ['url' => 'https://www.figma.com/proto/gEZdYxlVBrqYJDwsKfOJu3/KRE3_feest_op_tafel_prototype?node-id=1-3&t=hb3QNsgcxAnqQCt4-1',   'label' => __('Admin Prototype'),  'icon' => 'external', 'confirm' => __('feestoptafel_doc_warning')],
                            ['url' => 'https://www.figma.com/proto/gEZdYxlVBrqYJDwsKfOJu3/KRE3_feest_op_tafel_prototype?node-id=1-2&t=hb3QNsgcxAnqQCt4-1',   'label' => __('Client Prototype'), 'icon' => 'external', 'confirm' => __('feestoptafel_doc_warning')],
                            ['url' => 'https://www.figma.com/proto/gEZdYxlVBrqYJDwsKfOJu3/KRE3_feest_op_tafel_prototype?node-id=11-348&t=hb3QNsgcxAnqQCt4-1', 'label' => __('Login Prototype'),  'icon' => 'external', 'confirm' => __('feestoptafel_doc_warning')],
                            ['url' => '/files/User Requirements Specification KRE3 .docx', 'label' => __('Download URS'), 'icon' => 'download', 'download' => true, 'confirm' => __('feestoptafel_doc_warning')],
                        ]
                    );

                    render_modal('eastereggs', e(__('Easter Eggs')),
                        $badge('Personal', $b_purple) . $badge('Easter Eggs', $b_gray),
                        false, false,
                        ''
                    );

                    render_modal('monsterbook', e(__('Monster Book')),
                        $badge('Personal', $b_purple) . $badge('Art', $b_gray),
                        false, false,
                        ''
                    );

                    render_modal('mural', e(__('Angel/Devil Mural')),
                        $badge('Personal', $b_purple) . $badge('Art', $b_gray),
                        false, false,
                        ''
                    );

                    render_modal('gameroom', e(__('Gameroom Setup')),
                        $badge('Personal', $b_purple) . $badge('Gaming', $b_gray),
                        false, false,
                        ''
                    );
                    ?>

                </div>
            </div>
        </div>
    </div>
    </template>
</div>

<?php require 'includes/footer.php'; ?>

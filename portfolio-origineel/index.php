<?php $currentPage = 'home'; require 'includes/init.php'; require 'includes/components.php'; ?>
<?php $title = __('My E-Portfolio'); require 'includes/header.php'; require 'includes/navigation.php'; ?>

<div class="relative min-h-screen">

    <!-- Hero Section with Typing Effect -->
    <div class="h-[calc(100svh-4rem)] sm:h-screen flex flex-col items-center justify-center text-center relative z-10 px-4 overflow-hidden">

        <canvas id="hero-particles" class="absolute inset-0 w-full h-full pointer-events-none" aria-hidden="true"></canvas>

        <div class="flex flex-col md:flex-row items-center justify-center gap-6 sm:gap-10 md:gap-14 relative">
            <div class="shrink-0 relative w-32 h-32 sm:w-44 sm:h-44 md:w-56 md:h-56">
                <div class="pfp-spin absolute inset-0 rounded-full"></div>
                <div class="absolute inset-2 rounded-full overflow-hidden shadow-2xl">
                    <img src="/images/Kaynpfp.jpeg" alt="<?= e(__('Profile Photo')) ?>" class="w-full h-full object-cover" loading="eager" fetchpriority="high">
                </div>
            </div>

            <div class="text-center md:text-left">
                <h1 class="text-3xl sm:text-5xl md:text-7xl font-extrabold text-gray-900 dark:text-white mb-4 sm:mb-6 leading-tight relative">
                    <span class="hero-line inline-block"><?= e(__('Hi, I am')) ?></span> <br>
                    <?php $heroNameChars = mb_str_split('Kayn Gheyskens'); $heroNameLen = count($heroNameChars); ?>
                    <span class="hero-name inline-block typing-cursor" style="--hero-name-len: <?= $heroNameLen ?>" aria-label="Kayn Gheyskens">
                        <?php foreach ($heroNameChars as $i => $char): ?><span class="hero-letter inline-block bg-clip-text text-transparent" style="--i: <?= $i ?>"><?= $char === ' ' ? '&nbsp;' : e($char) ?></span><?php endforeach; ?>
                    </span>
                </h1>

                <p x-data="{ shown: false }" x-intersect.once="shown = true"
                   :class="shown ? 'reveal-visible' : 'reveal-enter'"
                   class="text-base sm:text-lg md:text-xl text-gray-600 dark:text-gray-300 max-w-2xl leading-relaxed relative">
                    <?= e(__('Applied Computer Science Student & Tech Enthusiast')) ?>
                </p>
            </div>
        </div>

        <a href="#focus" class="hero-scroll-hint animate-bounce mt-8 sm:mt-12 relative inline-block" aria-label="<?= e(__('Scroll down')) ?>">
            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </a>
    </div>

    <!-- My Background: who I am, what I can do, where I'm headed -->
    <div id="focus" class="py-12 sm:py-20 relative container mx-auto px-4 scroll-mt-16">
        <div class="max-w-3xl mx-auto"
             x-data="{ shown: false }" x-intersect.once="shown = true"
             :class="shown ? 'reveal-visible' : 'reveal-enter'">
            <?php glass_card_open(); ?>
                <div class="p-6 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-5 sm:mb-6 text-center text-gray-800 dark:text-white">
                        <?= e(__('focus_heading')) ?>
                    </h2>

                    <!-- EM to IT to the bridge between both. A static roadmap (no
                         show/hide toggling, so nothing resizes or jumps): the pills
                         give the at-a-glance route, the columns below tell each part. -->
                    <div id="focus-flow" class="flex flex-col sm:flex-row items-center justify-center gap-2 sm:gap-3 mb-8 sm:mb-10">
                        <span class="focus-flow-item px-4 py-2 rounded-full bg-brand-blue-50 dark:bg-brand-blue-500/15 text-brand-blue-700 dark:text-brand-blue-200 font-semibold text-sm sm:text-base whitespace-nowrap"><?= e(__('focus_step_em')) ?></span>
                        <svg class="focus-flow-item w-5 h-5 text-gray-400 dark:text-gray-500 rotate-90 sm:rotate-0 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        <span class="focus-flow-item px-4 py-2 rounded-full bg-brand-green-50 dark:bg-brand-green-500/15 text-brand-green-700 dark:text-brand-green-200 font-semibold text-sm sm:text-base whitespace-nowrap"><?= e(__('focus_step_it')) ?></span>
                        <svg class="focus-flow-item w-5 h-5 text-gray-400 dark:text-gray-500 rotate-90 sm:rotate-0 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        <span class="focus-flow-item px-4 py-2 rounded-full bg-gradient-to-r from-brand-blue-500 to-brand-green-500 text-white font-semibold text-sm sm:text-base whitespace-nowrap"><?= e(__('focus_step_bridge')) ?></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-6">
                        <div class="border-t-2 border-brand-blue-500 pt-4">
                            <p class="text-sm sm:text-base leading-relaxed text-gray-600 dark:text-gray-300 mb-3"><?= e(__('focus_paragraph_1')) ?></p>
                            <div class="flex flex-wrap gap-1.5">
                                <?php skill_badge('Siemens PLC', 'Hard'); skill_badge('HMI Design', 'Hard'); skill_badge('Electronics / ICT', 'Hard'); ?>
                            </div>
                        </div>
                        <div class="border-t-2 border-brand-green-500 pt-4">
                            <p class="text-sm sm:text-base leading-relaxed text-gray-600 dark:text-gray-300 mb-3"><?= e(__('focus_paragraph_2')) ?></p>
                            <div class="flex flex-wrap gap-1.5">
                                <?php skill_badge('PHP', 'Technical'); skill_badge('Laravel', 'Technical'); skill_badge('JavaScript', 'Technical'); skill_badge('React', 'Technical'); ?>
                            </div>
                        </div>
                        <div class="border-t-2 border-purple-500 pt-4">
                            <p class="text-sm sm:text-base leading-relaxed text-gray-600 dark:text-gray-300 mb-3"><?= e(__('focus_paragraph_3')) ?></p>
                            <div class="flex flex-wrap gap-1.5">
                                <?php skill_badge('PHP', 'Technical'); skill_badge('Siemens PLC', 'Hard'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-8 sm:mt-10">
                        <a href="/about#journey" class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full border-2 border-brand-blue-500 text-brand-blue-500 dark:text-brand-blue-300 dark:border-brand-blue-400 font-semibold text-sm sm:text-base hover:bg-brand-blue-500 hover:text-white dark:hover:bg-brand-blue-500 dark:hover:text-white transition-colors group">
                            <?= e(__('Read My Story')) ?>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            <?php glass_card_close(); ?>
        </div>
    </div>

    <!-- Interactive "Ask Me" Section -->
    <div class="py-12 sm:py-20 bg-white dark:bg-gray-800 relative z-10" x-data="{ shown: {} }">
        <div class="container mx-auto px-4 sm:px-6 text-center">
            <h2 x-intersect.once="shown.title = true"
                :class="shown.title ? 'reveal-visible' : 'reveal-enter'"
                class="text-2xl sm:text-3xl md:text-4xl font-bold mb-6 sm:mb-8 text-gray-800 dark:text-white"><?= e(__('Get to know me better')) ?></h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8">
                <!-- Card 1: About Me -->
                <div x-intersect.once="shown.c1 = true"
                     :class="shown.c1 ? 'reveal-visible' : 'reveal-enter'"
                     class="group pb-2">
                    <a href="/about"
                       class="h-full flex flex-col items-center text-center p-6 sm:p-8 bg-brand-blue-50 dark:bg-gray-700 rounded-2xl shadow-md border-2 border-transparent group-hover:shadow-2xl group-hover:-translate-y-1.5 group-hover:border-brand-blue-400 dark:group-hover:border-brand-blue-500 group-hover:bg-brand-blue-100 dark:group-hover:bg-gray-600 transition-all duration-700 cursor-pointer"
                       style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2"><?= e(__('Get to know me')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 mb-4 flex-1">
                            <?= e(__('card_about_me_text')) ?>
                        </p>
                        <span class="inline-flex items-center text-sm font-semibold text-brand-blue-500 group-hover:translate-x-1.5 transition-transform duration-700 mt-auto" style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                            <?= e(__('About Me')) ?>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                    </a>
                </div>

                <div x-intersect.once="shown.c2 = true"
                     :class="shown.c2 ? 'reveal-visible' : 'reveal-enter'"
                     class="group pb-2">
                    <a href="/projects"
                       class="h-full flex flex-col items-center text-center p-6 sm:p-8 bg-green-50 dark:bg-gray-700 rounded-2xl shadow-md border-2 border-transparent group-hover:shadow-2xl group-hover:-translate-y-1.5 group-hover:border-green-400 dark:group-hover:border-green-500 group-hover:bg-green-100 dark:group-hover:bg-gray-600 transition-all duration-700 cursor-pointer"
                       style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2"><?= e(__('My Projects')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 mb-4 flex-1">
                            <?= e(__('card_projects_text')) ?>
                        </p>
                        <span class="inline-flex items-center text-sm font-semibold text-green-500 group-hover:translate-x-1.5 transition-transform duration-700 mt-auto" style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                            <?= e(__('View My Projects')) ?>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                    </a>
                </div>

                <!-- Card 3: My CV -->
                <div x-intersect.once="shown.c3 = true"
                     :class="shown.c3 ? 'reveal-visible' : 'reveal-enter'"
                     class="group pb-2 sm:col-span-2 md:col-span-1">
                    <a href="/cv"
                       class="h-full flex flex-col items-center text-center p-6 sm:p-8 bg-red-50 dark:bg-gray-700 rounded-2xl shadow-md border-2 border-transparent group-hover:shadow-2xl group-hover:-translate-y-1.5 group-hover:border-red-400 dark:group-hover:border-red-500 group-hover:bg-red-100 dark:group-hover:bg-gray-600 transition-all duration-700 cursor-pointer"
                       style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mb-2"><?= e(__('My CV')) ?></h3>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 mb-4 flex-1">
                            <?= e(__('card_cv_text')) ?>
                        </p>
                        <span class="inline-flex items-center text-sm font-semibold text-brand-red group-hover:translate-x-1.5 transition-transform duration-700 mt-auto" style="transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)">
                            <?= e(__('View CV')) ?>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.staggerReveal) window.staggerReveal('#focus-flow', '.focus-flow-item');
    });
</script>

<?php require 'includes/footer.php'; ?>

<nav class="bg-white dark:bg-gray-800 sticky top-0 z-50 border-b border-gray-200 dark:border-gray-700" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                    <img src="/images/KgWorksLogo.png" alt="Kayn Gheyskens Logo" class="h-14 w-14 sm:h-20 sm:w-20 object-contain -my-3 sm:-my-5" loading="eager" fetchpriority="high">
                    <span class="text-base sm:text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-brand-blue-500 to-brand-green-500 whitespace-nowrap">
                        Kayn Gheyskens
                    </span>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex lg:items-center lg:space-x-1 xl:space-x-4">
                <a href="/" class="inline-flex items-center px-3 py-2 border-b-2 <?= $currentPage === 'home' ? 'border-brand-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' ?> text-sm font-medium transition duration-150 ease-in-out">
                    <?= e(__('Home')) ?>
                </a>
                <a href="/about" class="inline-flex items-center px-3 py-2 border-b-2 <?= $currentPage === 'about' ? 'border-brand-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' ?> text-sm font-medium transition duration-150 ease-in-out">
                    <?= e(__('About Me')) ?>
                </a>
                <a href="/projects" class="inline-flex items-center px-3 py-2 border-b-2 <?= $currentPage === 'projects' ? 'border-brand-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' ?> text-sm font-medium transition duration-150 ease-in-out">
                    <?= e(__('Projects')) ?>
                </a>
                <a href="/cv" class="inline-flex items-center px-3 py-2 border-b-2 <?= $currentPage === 'cv' ? 'border-brand-blue-500 text-gray-900 dark:text-white' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700' ?> text-sm font-medium transition duration-150 ease-in-out">
                    <?= e(__('CV')) ?>
                </a>
            </div>

            <!-- Right side: Language + Theme + Hamburger -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                <!-- Language Switcher -->
                <div class="hidden lg:flex items-center space-x-1 bg-gray-100 dark:bg-gray-700 rounded-full px-3 py-1">
                    <a href="/lang-switch.php?lang=en" class="text-xs font-medium px-2 py-1 rounded-full transition-colors <?= $locale === 'en' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">EN</a>
                    <a href="/lang-switch.php?lang=nl" class="text-xs font-medium px-2 py-1 rounded-full transition-colors <?= $locale === 'nl' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">NL</a>
                    <a href="/lang-switch.php?lang=fr" class="text-xs font-medium px-2 py-1 rounded-full transition-colors <?= $locale === 'fr' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">FR</a>
                    <a href="/lang-switch.php?lang=de" class="text-xs font-medium px-2 py-1 rounded-full transition-colors <?= $locale === 'de' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">DE</a>
                </div>

                <!-- Theme Switcher -->
                <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5 transition-transform hover:scale-110">
                    <svg class="hidden w-5 h-5" id="theme-toggle-dark-icon" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg class="hidden w-5 h-5" id="theme-toggle-light-icon" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path></svg>
                </button>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue-500 transition-colors" aria-label="Toggle menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown — language only; the 4 primary routes live in the
         bottom tab bar on phone (easier one-handed thumb reach). -->
    <div x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
        <div class="px-4 py-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2 text-center"><?= e(__('Language')) ?></p>
            <div class="flex items-center justify-center space-x-1 bg-gray-100 dark:bg-gray-700 rounded-full px-3 py-2">
                <a href="/lang-switch.php?lang=en" class="text-sm font-medium px-3 py-1.5 rounded-full transition-colors <?= $locale === 'en' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">EN</a>
                <a href="/lang-switch.php?lang=nl" class="text-sm font-medium px-3 py-1.5 rounded-full transition-colors <?= $locale === 'nl' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">NL</a>
                <a href="/lang-switch.php?lang=fr" class="text-sm font-medium px-3 py-1.5 rounded-full transition-colors <?= $locale === 'fr' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">FR</a>
                <a href="/lang-switch.php?lang=de" class="text-sm font-medium px-3 py-1.5 rounded-full transition-colors <?= $locale === 'de' ? 'bg-white dark:bg-gray-600 text-brand-blue-500 shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300' ?>">DE</a>
            </div>
        </div>
    </div>
</nav>

<!-- Bottom Tab Bar — phone only. Primary navigation within thumb reach;
     plain links (no JS dependency), so it works even if Alpine fails to load. -->
<nav class="bottom-nav lg:hidden fixed inset-x-0 bottom-0 z-50 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700" aria-label="<?= e(__('Primary')) ?>">
    <div class="grid grid-cols-4">
        <a href="/" class="flex flex-col items-center justify-center gap-0.5 py-2.5 <?= $currentPage === 'home' ? 'text-brand-blue-500' : 'text-gray-500 dark:text-gray-400' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"></path></svg>
            <span class="text-[11px] font-medium"><?= e(__('Home')) ?></span>
        </a>
        <a href="/about" class="flex flex-col items-center justify-center gap-0.5 py-2.5 <?= $currentPage === 'about' ? 'text-brand-blue-500' : 'text-gray-500 dark:text-gray-400' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-[11px] font-medium"><?= e(__('About Me')) ?></span>
        </a>
        <a href="/projects" class="flex flex-col items-center justify-center gap-0.5 py-2.5 <?= $currentPage === 'projects' ? 'text-brand-blue-500' : 'text-gray-500 dark:text-gray-400' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.25 6.75L21 10.5l-3.75 3.75M6.75 6.75L3 10.5l3.75 3.75M14 4.5l-4 15"></path></svg>
            <span class="text-[11px] font-medium"><?= e(__('Projects')) ?></span>
        </a>
        <a href="/cv" class="flex flex-col items-center justify-center gap-0.5 py-2.5 <?= $currentPage === 'cv' ? 'text-brand-blue-500' : 'text-gray-500 dark:text-gray-400' ?>">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="text-[11px] font-medium"><?= e(__('CV')) ?></span>
        </a>
    </div>
</nav>

        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8 pb-24 lg:pb-8 relative z-10">

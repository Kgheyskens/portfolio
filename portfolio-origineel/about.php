<?php $currentPage = 'about'; require 'includes/init.php'; require 'includes/components.php'; ?>
<?php $title = __('About Me'); require 'includes/header.php'; require 'includes/navigation.php'; ?>

<div class="py-8 sm:py-12" x-data="{ shown: {} }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Title -->
        <div x-intersect.once="shown.title = true"
             :class="shown.title ? 'reveal-visible' : 'reveal-enter'"
             class="text-center mb-8 sm:mb-12">
            <h1 class="text-3xl sm:text-4xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-brand-blue-500 to-brand-green-500 mb-4"><?= e(__('About Me')) ?></h1>
        </div>

        <!-- Who I Am -->
        <div x-intersect.once="shown.who = true"
             :class="shown.who ? 'reveal-visible' : 'reveal-enter'">
            <div class="bg-white/95 dark:bg-gray-800/95 shadow-lg rounded-xl sm:rounded-2xl border border-gray-200/60 dark:border-gray-700/60 mb-6 sm:mb-8">
                <div class="p-5 sm:p-8">
                    <div class="flex flex-col md:flex-row gap-6 sm:gap-12 items-center md:items-start">
                        <!-- Profile Photo -->
                        <div class="shrink-0">
                            <div style="position:relative;width:10.5rem;height:10.5rem;display:flex;align-items:center;justify-content:center">
                                <div class="pfp-spin" style="position:absolute;inset:0;border-radius:9999px"></div>
                                <div style="position:relative;width:10rem;height:10rem;border-radius:9999px;overflow:hidden;z-index:2" class="shadow-lg">
                                    <img src="/images/Kaynpfp.jpeg" alt="<?= e(__('Profile Photo')) ?>" class="w-full h-full object-cover transition duration-500 dark:brightness-90 dark:contrast-110 dark:saturate-[0.85]" loading="eager" fetchpriority="high">
                                </div>
                            </div>
                        </div>

                        <!-- Intro Text -->
                        <div class="flex-1 text-center md:text-left">
                            <h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 flex items-center justify-center md:justify-start text-gray-800 dark:text-white">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <?= e(__('Who I Am')) ?>
                            </h2>
                            <div class="prose dark:prose-invert max-w-none text-base sm:text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                                <p><?= e(__('about_who_i_am_text')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Journey -->
        <div id="journey" class="scroll-mt-16"
             x-intersect.once="shown.journey = true"
             :class="shown.journey ? 'reveal-visible' : 'reveal-enter'">
            <?php glass_card_open('mb-6 sm:mb-8'); ?>
                <div class="p-5 sm:p-8" x-data="{ expanded: false }">
                    <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 flex items-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6-13l6-3m0 16V4m0 13l5.447 2.724A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4"></path></svg>
                        <?= e(__('My Journey')) ?>
                    </h2>

                    <div class="relative pl-8 sm:pl-10 space-y-8 sm:space-y-10">
                        <div class="absolute left-[7px] sm:left-[9px] top-2 bottom-2 w-0.5 bg-gradient-to-b from-brand-blue-500 via-brand-green-500 to-purple-500 opacity-25"></div>

                        <!-- Step 1: Where it all started -->
                        <div class="relative">
                            <div class="absolute -left-8 sm:-left-10 top-1 w-4 h-4 rounded-full bg-brand-blue-500 ring-4 ring-white dark:ring-gray-800"></div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-2"><?= e(__('Where it all started')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                                <p><?= e(__('timeline_where_it_all_started_p1')) ?></p>
                                <div x-show="expanded" x-collapse>
                                    <p><?= e(__('timeline_where_it_all_started_p2')) ?></p>
                                    <p><?= e(__('timeline_where_it_all_started_p3')) ?></p>
                                    <p><?= e(__('timeline_where_it_all_started_p4')) ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: The Spark -->
                        <div class="relative">
                            <div class="absolute -left-8 sm:-left-10 top-1 w-4 h-4 rounded-full bg-brand-green-500 ring-4 ring-white dark:ring-gray-800"></div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-2"><?= e(__('The Spark')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                                <p><?= e(__('timeline_the_spark_p1')) ?></p>
                                <div x-show="expanded" x-collapse>
                                    <p><?= e(__('timeline_the_spark_p2')) ?></p>
                                    <p><?= e(__('timeline_the_spark_p3')) ?></p>
                                    <p><?= e(__('timeline_the_spark_p4')) ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Current Chapter -->
                        <div class="relative">
                            <div class="absolute -left-8 sm:-left-10 top-1 w-4 h-4 rounded-full bg-brand-red ring-4 ring-white dark:ring-gray-800"></div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-2"><?= e(__('Current Chapter: Applied Computer Science')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                                <p><?= e(__('timeline_current_chapter_p1')) ?></p>
                                <div x-show="expanded" x-collapse>
                                    <p><?= e(__('timeline_current_chapter_p2')) ?></p>
                                    <p><?= e(__('timeline_current_chapter_p3')) ?></p>
                                    <p><?= e(__('timeline_current_chapter_p4')) ?></p>
                                    <p><?= e(__('timeline_current_chapter_p5')) ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: First Major Project -->
                        <div class="relative">
                            <div class="absolute -left-8 sm:-left-10 top-1 w-4 h-4 rounded-full bg-brand-blue-600 ring-4 ring-white dark:ring-gray-800"></div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-2"><?= e(__('First Major Project')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                                <p><?= e(__('timeline_first_major_project_p1')) ?></p>
                                <div x-show="expanded" x-collapse>
                                    <p><?= e(__('timeline_first_major_project_p2')) ?></p>
                                    <p><?= e(__('timeline_first_major_project_p3')) ?></p>
                                    <p><?= e(__('timeline_first_major_project_p4')) ?></p>
                                    <p><?= __('timeline_first_major_project_p5') ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 5: Future Ambitions -->
                        <div class="relative">
                            <div class="absolute -left-8 sm:-left-10 top-1 w-4 h-4 rounded-full bg-purple-500 ring-4 ring-white dark:ring-gray-800"></div>
                            <h3 class="font-bold text-gray-800 dark:text-white text-base sm:text-lg mb-2"><?= e(__('Future Ambitions')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                                <p><?= e(__('timeline_future_ambitions_p1')) ?></p>
                                <div x-show="expanded" x-collapse>
                                    <p><?= e(__('timeline_future_ambitions_p2')) ?></p>
                                    <p><?= e(__('timeline_future_ambitions_p3')) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button @click="expanded = !expanded" class="mt-6 sm:mt-8 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue-500 hover:text-brand-blue-600 dark:text-brand-blue-300 dark:hover:text-brand-blue-200 transition-colors group">
                        <span x-text="expanded ? '<?= e(__('Show Less')) ?>' : '<?= e(__('Read My Full Journey')) ?>'"></span>
                        <svg class="w-4 h-4 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Hobbies & Interests -->
        <div x-intersect.once="shown.hobbies = true"
             :class="shown.hobbies ? 'reveal-visible' : 'reveal-enter'">
            <?php glass_card_open('mb-6 sm:mb-8'); ?>
                <div class="p-5 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 flex items-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <?= e(__('Hobbies & Interests')) ?>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 sm:gap-x-12 gap-y-6 sm:gap-y-8">
                        <div>
                            <h3 class="text-base sm:text-lg font-semibold text-brand-blue-500 mb-2 sm:mb-3 border-b border-gray-200 dark:border-gray-700 pb-2"><?= e(__('Creative')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                                <p><?= e(__('about_hobbies_creative_text')) ?></p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-base sm:text-lg font-semibold text-brand-green-500 mb-2 sm:mb-3 border-b border-gray-200 dark:border-gray-700 pb-2"><?= e(__('Sports & Activities')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                                <p><?= e(__('about_hobbies_sports_text')) ?></p>
                            </div>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-1">
                            <h3 class="text-base sm:text-lg font-semibold text-brand-red mb-2 sm:mb-3 border-b border-gray-200 dark:border-gray-700 pb-2"><?= e(__('Maker & 3D Printing')) ?></h3>
                            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                                <p><?= e(__('about_hobbies_maker_text')) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Hobbies Photo Carousel — responsive:
                         <md  = 1 image per slide  (9 slides)
                         md   = 2 images per slide (5 slides, last is single)
                         lg+  = 3 images per slide (3 slides) -->
                    <div class="mt-6 sm:mt-8" x-data="{
                        current: 0,
                        photos: [
                            { src: '/images/hobbies/placeholder-1.jpg', alt: 'Hobby 1' },
                            { src: '/images/hobbies/placeholder-2.jpg', alt: 'Hobby 2' },
                            { src: '/images/hobbies/placeholder-3.jpg', alt: 'Hobby 3' },
                            { src: '/images/hobbies/placeholder-4.jpg', alt: 'Hobby 4' },
                            { src: '/images/hobbies/placeholder-5.jpg', alt: 'Hobby 5' },
                            { src: '/images/hobbies/placeholder-6.jpg', alt: 'Hobby 6' },
                            { src: '/images/hobbies/placeholder-7.jpg', alt: 'Hobby 7' },
                            { src: '/images/hobbies/placeholder-8.jpg', alt: 'Hobby 8' },
                            { src: '/images/hobbies/placeholder-9.jpg', alt: 'Hobby 9' },
                        ],
                        viewport: (window.matchMedia('(min-width: 1024px)').matches ? 'lg' : (window.matchMedia('(min-width: 768px)').matches ? 'md' : 'sm')),
                        perSlide() { return this.viewport === 'lg' ? 3 : (this.viewport === 'md' ? 2 : 1); },
                        get slides() {
                            const per = this.perSlide();
                            const groups = [];
                            for (let i = 0; i < this.photos.length; i += per) groups.push(this.photos.slice(i, i + per));
                            return groups;
                        },
                        next() { this.current = (this.current + 1) % this.slides.length },
                        prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length },
                        autoplay: null,
                        startAutoplay() { this.stopAutoplay(); this.autoplay = setInterval(() => this.next(), 4000) },
                        stopAutoplay() { if (this.autoplay) { clearInterval(this.autoplay); this.autoplay = null; } },
                    }" x-init="
                        startAutoplay();
                        const mqMd = window.matchMedia('(min-width: 768px)');
                        const mqLg = window.matchMedia('(min-width: 1024px)');
                        const recompute = () => {
                            viewport = mqLg.matches ? 'lg' : (mqMd.matches ? 'md' : 'sm');
                            current = 0;
                            stopAutoplay(); startAutoplay();
                        };
                        (mqMd.addEventListener ? mqMd.addEventListener('change', recompute) : mqMd.addListener(recompute));
                        (mqLg.addEventListener ? mqLg.addEventListener('change', recompute) : mqLg.addListener(recompute));
                    " @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()">
                        <div class="relative overflow-hidden rounded-xl">
                            <!-- Slides -->
                            <div class="relative h-48 sm:h-64 md:h-80 bg-gray-100 dark:bg-gray-700/50 rounded-xl">
                                <template x-for="(slide, index) in slides" :key="viewport + '-' + index">
                                    <div x-show="current === index"
                                         x-transition:enter="transition ease-out duration-500"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-300"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         class="absolute inset-0 grid gap-2 sm:gap-3 p-1"
                                         :class="perSlide() === 1 ? 'grid-cols-1' : (perSlide() === 2 ? 'grid-cols-2' : 'grid-cols-3')">
                                        <template x-for="(photo, pIndex) in slide" :key="pIndex">
                                            <div class="overflow-hidden rounded-lg">
                                                <img :src="photo.src" :alt="photo.alt" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105" loading="lazy">
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <!-- Prev/Next Buttons -->
                            <button @click="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full bg-white/80 dark:bg-gray-800/80 text-gray-700 dark:text-gray-200 shadow hover:bg-white dark:hover:bg-gray-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <button @click="next()" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full bg-white/80 dark:bg-gray-800/80 text-gray-700 dark:text-gray-200 shadow hover:bg-white dark:hover:bg-gray-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>

                        <!-- Dots -->
                        <div class="flex justify-center gap-2 mt-3">
                            <template x-for="(slide, index) in slides" :key="'dot-'+viewport+'-'+index">
                                <button @click="current = index"
                                        :class="current === index ? 'bg-brand-blue-500 w-6' : 'bg-gray-300 dark:bg-gray-600 w-2'"
                                        class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>
                    </div>
                </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Work Experience & Pet -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-8 mb-6 sm:mb-8"
             x-intersect.once="shown.work = true"
             :class="shown.work ? 'reveal-visible' : 'reveal-enter'">

            <!-- Vacation Job -->
            <?php glass_card_open('h-full overflow-hidden'); ?>
                <div class="relative h-48 sm:h-56 overflow-hidden">
                    <!-- Blurred side extensions -->
                    <img src="/images/about/work-light-blur.jpeg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover dark:hidden" loading="lazy">
                    <img src="/images/about/work-dark-blur.jpeg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover hidden dark:block" loading="lazy">
                    <!-- Sharp photo centered -->
                    <img src="/images/about/work-light.jpeg" alt="<?= e(__('Work Experience')) ?>" class="relative block h-full mx-auto dark:hidden" loading="lazy">
                    <img src="/images/about/work-dark.jpeg" alt="<?= e(__('Work Experience')) ?>" class="relative block h-full mx-auto hidden dark:block" loading="lazy">
                </div>
                <div class="p-5 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 flex items-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <?= e(__('Work Experience')) ?>
                    </h2>
                    <h3 class="text-base sm:text-lg font-semibold text-brand-blue-500 mb-2"><?= e(__('Sous-chef')) ?></h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3"><?= e(__('Vacation Job')) ?></p>
                    <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                        <p><?= e(__('about_vacation_job_text')) ?></p>
                    </div>
                    <a href="/creations" class="inline-flex items-center gap-1.5 mt-4 text-sm font-semibold text-brand-blue-500 hover:text-brand-blue-600 dark:text-brand-blue-300 dark:hover:text-brand-blue-200 transition-colors group">
                        <?= e(__('about_creations_cta')) ?>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            <?php glass_card_close(); ?>

            <!-- My Companion -->
            <?php glass_card_open('h-full overflow-hidden'); ?>
                <div class="relative h-48 sm:h-56 overflow-hidden">
                    <!-- Blurred side extensions -->
                    <img src="/images/about/wolf-light-blur.jpeg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover dark:hidden" loading="lazy">
                    <img src="/images/about/wolf-dark-blur.jpeg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover hidden dark:block" loading="lazy">
                    <!-- Sharp photo centered -->
                    <img src="/images/about/wolf-light.jpeg" alt="Wolf" class="relative block h-full mx-auto dark:hidden" loading="lazy">
                    <img src="/images/about/wolf-dark.jpeg" alt="Wolf" class="relative block h-full mx-auto hidden dark:block" loading="lazy">
                </div>
                <div class="p-5 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 flex items-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"></path></svg>
                        <?= e(__('My Companion')) ?>
                    </h2>
                    <h3 class="text-base sm:text-lg font-semibold text-brand-green-500 mb-2">Wolf</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3"><?= e(__('Siberian Husky')) ?></p>
                    <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                        <p><?= e(__('about_pet_text')) ?></p>
                    </div>
                </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Gaming & Collection -->
        <div x-intersect.once="shown.gameroom = true"
             :class="shown.gameroom ? 'reveal-visible' : 'reveal-enter'">
            <?php glass_card_open('mb-6 sm:mb-8 overflow-hidden'); ?>
                <div class="h-48 sm:h-64 grid grid-cols-3 gap-1 overflow-hidden">
                    <div class="relative overflow-hidden">
                        <img src="/images/about/gameroom-1-blur.jpg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover" loading="lazy">
                        <img src="/images/about/gameroom-1.jpg" alt="<?= e(__('My Gameroom')) ?>" class="relative block h-full mx-auto" loading="lazy">
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/images/about/gameroom-2-blur.jpg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover" loading="lazy">
                        <img src="/images/about/gameroom-2.jpg" alt="<?= e(__('My Gameroom')) ?>" class="relative block h-full mx-auto" loading="lazy">
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/images/about/gameroom-3-blur.jpg" alt="" class="img-blur-bg absolute inset-0 w-full h-full object-cover" loading="lazy">
                        <img src="/images/about/gameroom-3.jpg" alt="<?= e(__('My Gameroom')) ?>" class="relative block h-full mx-auto" loading="lazy">
                    </div>
                </div>
                <div class="p-5 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 flex items-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        <?= e(__('My Gameroom')) ?>
                    </h2>
                    <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base">
                        <p><?= e(__('about_gameroom_text')) ?></p>
                    </div>
                </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Curriculum Vitae -->
        <div x-intersect.once="shown.cv = true"
             :class="shown.cv ? 'reveal-visible' : 'reveal-enter'">
            <?php glass_card_open('mb-6 sm:mb-8'); ?>
                <div class="p-5 sm:p-8 text-center">
                    <h2 class="text-xl sm:text-2xl font-bold mb-4 flex items-center justify-center text-gray-800 dark:text-white">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <?= e(__('Curriculum Vitae')) ?>
                    </h2>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 max-w-2xl mx-auto">
                        <?= e(__('card_cv_text')) ?>
                    </p>
                    <a href="/cv" class="btn-shine inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white bg-gradient-to-r from-brand-blue-500 to-brand-green-500 rounded-full hover:shadow-lg transition-all duration-300 group">
                        <?= e(__('View CV')) ?>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            <?php glass_card_close(); ?>
        </div>

    </div>
</div>

<?php require 'includes/footer.php'; ?>

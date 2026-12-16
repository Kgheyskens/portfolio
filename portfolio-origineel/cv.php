<?php
$currentPage = 'cv';
require 'includes/init.php';

require 'includes/components.php';
require 'includes/cv_data.php';

// --- Page Setup ---
$title = __('My CV');
require 'includes/header.php';
require 'includes/navigation.php';

// --- Data Preparation ---
$cv_contact = $cv_contact ?? ['name' => '', 'title' => '', 'email' => '', 'phone' => '', 'address' => '', 'license' => ''];
$cv_education = $cv_education ?? [];
$cv_jobs = $cv_jobs ?? [];
$cv_skills = $cv_skills ?? [];
$cv_hobbies = $cv_hobbies ?? [];
$cv_personal_skills = $cv_personal_skills ?? [];
$languages = $languages ?? [];

// Group skills by category for efficient rendering
$skills_by_category = [
    'Technical' => [],
    'Hard' => [],
    'Tools' => [],
    'Soft' => [],
    'Personal' => [],
];
foreach ($cv_skills as $skill) {
    if (isset($skills_by_category[$skill['category']])) {
        $skills_by_category[$skill['category']][] = $skill;
    }
}
?>

<div class="py-8 sm:py-12" x-data="{ shown: {} }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header: Photo + Name + Contact -->
        <div x-intersect.once="shown.header = true"
             :class="shown.header ? 'reveal-visible' : 'reveal-enter'"
             class="mb-8 sm:mb-10">
            <?php glass_card_open(); ?>
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                    <img class="w-16 h-16 sm:w-20 sm:h-20 rounded-full border-2 border-brand-blue-500/50 shrink-0 object-cover" src="/images/Kaynpfp.jpeg" alt="Profile Picture" loading="lazy">
                    <div class="text-center sm:text-left flex-1">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 dark:text-white"><?= e($cv_contact['name']) ?></h1>
                        <p class="text-lg text-brand-blue-500 dark:text-brand-blue-400 font-medium mb-4"><?= e($cv_contact['title']) ?></p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm text-gray-600 dark:text-gray-200">
                            <p><i class="fas fa-envelope mr-2 text-brand-blue-500 w-4 text-center"></i> <?= e($cv_contact['email']) ?></p>
                            <p><i class="fas fa-phone mr-2 text-brand-blue-500 w-4 text-center"></i> <?= e($cv_contact['phone']) ?></p>
                            <p><i class="fas fa-map-marker-alt mr-2 text-brand-blue-500 w-4 text-center"></i> <?= e($cv_contact['address']) ?></p>
                            <p><i class="fas fa-id-card mr-2 text-brand-blue-500 w-4 text-center"></i> <?= e(__('License')) ?> <?= e($cv_contact['license']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Professional Profile -->
        <div x-intersect.once="shown.profile = true"
             :class="shown.profile ? 'reveal-visible' : 'reveal-enter'"
             class="mb-8 sm:mb-10">
            <?php glass_card_open(); ?>
            <div class="p-6 sm:p-8">
                <h2 class="text-2xl sm:text-3xl mb-3 flex items-center justify-center text-brand-blue-500" aria-label="<?= e(__('Professional Profile')) ?>">
                    <i class="fas fa-user-tie" aria-hidden="true"></i>
                </h2>
                <p class="text-base text-gray-600 dark:text-gray-200 leading-relaxed text-center">
                    <?= e(__('Applied Computer Science student at Thomas More with a background in Electronics-ICT. Passionate about web development, problem solving, and building creative software solutions. Currently working as a sous-chef on the side while pursuing my degree.')) ?>
                </p>
            </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Skills -->
        <div x-intersect.once="shown.skills = true"
             :class="shown.skills ? 'reveal-visible' : 'reveal-enter'"
             class="mb-8 sm:mb-10">
            <?php glass_card_open(); ?>
            <div class="p-6 sm:p-8">
                <h2 class="text-xl font-bold mb-5 flex items-center justify-center text-gray-800 dark:text-white">
                    <i class="fas fa-cogs mr-3 text-brand-blue-500"></i><?= e(__('Skills')) ?>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Left column: Technical, Tools, Languages -->
                    <div class="space-y-5">
                        <?php
                        $left_categories = ['Technical', 'Tools'];
                        foreach ($left_categories as $category):
                            if (!empty($skills_by_category[$category])): ?>
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-300 mb-2 text-center"><?= e(__($category)) ?></h3>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($skills_by_category[$category] as $skill): ?>
                                        <?php skill_badge($skill['name'], $category); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; endforeach; ?>

                        <?php if (!empty($languages)): ?>
                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-300 mb-2 text-center"><?= e(__('Languages')) ?></h3>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($languages as $lang): ?>
                                    <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-amber-200 text-amber-800 dark:bg-amber-500/30 dark:text-amber-100"><?= e($lang) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right column: Hard, Soft, Personal -->
                    <div class="space-y-5">
                        <?php
                        $right_categories = ['Hard', 'Soft', 'Personal'];
                        foreach ($right_categories as $category):
                            if (!empty($skills_by_category[$category])): ?>
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-300 mb-2 text-center"><?= e(__($category)) ?></h3>
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($skills_by_category[$category] as $skill): ?>
                                        <?php skill_badge($skill['name'], $category); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; endforeach; ?>
                    </div>

                </div>
            </div>
            <?php glass_card_close(); ?>
        </div>

        <!-- Experience & Education side by side, subgrid-aligned rows -->
        <?php $max_rows = max(count($cv_jobs), count($cv_education)); ?>
        <style>
            @media (min-width: 768px) {
                .exp-edu-grid {
                    grid-template-rows: auto repeat(<?= $max_rows ?>, auto);
                }
                .exp-edu-card {
                    grid-row: 1 / -1;
                    display: grid;
                    grid-template-rows: subgrid;
                    gap: 0;
                }
            }
        </style>
        <div x-intersect.once="shown.exp = true"
             :class="shown.exp ? 'reveal-visible' : 'reveal-enter'"
             class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 sm:mb-10 exp-edu-grid">

            <!-- Work Experience (left card) -->
            <div class="bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-lg rounded-xl sm:rounded-2xl border border-gray-200/60 dark:border-gray-700/60 p-6 sm:p-8 exp-edu-card">
                <h2 class="text-xl font-bold mb-4 flex items-center justify-center text-gray-800 dark:text-white">
                    <i class="fas fa-briefcase mr-3 text-brand-blue-500"></i><?= e(__('Work Experience')) ?>
                </h2>
                <?php foreach ($cv_jobs as $i => $job): ?>
                    <div class="<?= $i > 0 ? 'border-t border-gray-200 dark:border-gray-700 pt-4' : '' ?>">
                        <?php timeline_item($job['role'], $job['employer'], $job['years'], $job['details']); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Education (right card) -->
            <div class="bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-lg rounded-xl sm:rounded-2xl border border-gray-200/60 dark:border-gray-700/60 p-6 sm:p-8 exp-edu-card">
                <h2 class="text-xl font-bold mb-4 flex items-center justify-center text-gray-800 dark:text-white">
                    <i class="fas fa-graduation-cap mr-3 text-brand-blue-500"></i><?= e(__('Education')) ?>
                </h2>
                <?php foreach ($cv_education as $i => $edu): ?>
                    <div class="<?= $i > 0 ? 'border-t border-gray-200 dark:border-gray-700 pt-4' : '' ?>">
                        <?php timeline_item($edu['title'], $edu['school'], $edu['years'], $edu['details'] ?? []); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Download CV Button — bottom -->
        <div x-intersect.once="shown.dl = true"
             :class="shown.dl ? 'reveal-visible' : 'reveal-enter'"
             class="text-center">
            <a href="/files/CV_Kayn_Gheyskens_EN.pdf" download
               onclick="return confirm(<?= htmlspecialchars(json_encode(__('cv_pdf_warning')), ENT_QUOTES, 'UTF-8') ?>);"
               class="inline-flex items-center justify-center px-8 py-3.5 text-base font-medium text-white bg-gradient-to-r from-brand-blue-500 to-brand-green-500 rounded-full hover:shadow-lg hover:shadow-brand-blue-500/40 hover:-translate-y-0.5 transition-all duration-300">
                <i class="fas fa-download mr-3"></i>
                <?= e(__('Download as PDF')) ?>
            </a>
        </div>

    </div>
</div>

<?php require 'includes/footer.php'; ?>

<?php
$currentPage = 'cv';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';
require 'includes/cv_data.php';

$title = __('CV') . ' · Kayn Gheyskens';
$description = __('cv_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';

// one entry on the timeline (job or education)
$entry = function (array $x, string $headKey, string $subKey) {
    ?>
    <li>
        <p class="kg-year mb-1"><?= e($x['years']) ?></p>
        <h3 class="text-xl font-semibold text-ink"><?= e($x[$headKey]) ?></h3>
        <p class="text-ink-2"><?= e($x[$subKey]) ?><?php if (!empty($x['note'])): ?> <span class="kg-note text-lg">· <?= e($x['note']) ?></span><?php endif; ?></p>
        <?php if ($x['details']): ?>
            <ul class="kg-details max-w-prose">
                <?php foreach ($x['details'] as $d): ?><li><?= e($d) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </li>
    <?php
};
?>

<article class="max-w-5xl mx-auto py-8">
    <!-- header: who + how to reach me + the PDF -->
    <header class="grid gap-8 md:grid-cols-12 md:items-start mb-16">
        <figure class="kg-pola md:col-span-3 max-w-48 mx-auto md:mx-0">
            <img src="/images/Kaynpfp.jpeg?v=<?= filemtime(__DIR__ . '/images/Kaynpfp.jpeg') ?>" alt="Kayn Gheyskens" class="w-full aspect-square object-cover" style="object-position: 50% 20%" data-no-zoom>
            <figcaption>Kayn</figcaption>
        </figure>
        <div class="md:col-span-9">
            <h1 class="text-5xl leading-tight font-semibold text-ink"><?= e($cv_contact['name']) ?></h1>
            <p class="kg-note text-3xl mb-6"><?= e($cv_contact['title']) ?></p>
            <ul class="grid gap-x-8 gap-y-1 sm:grid-cols-2 text-ink-2 mb-6">
                <li><a href="mailto:<?= e($cv_contact['email']) ?>" class="inline-flex items-center min-h-11 text-ink underline underline-offset-4"><?= e($cv_contact['email']) ?></a></li>
                <li><a href="tel:<?= e(str_replace(' ', '', $cv_contact['phone'])) ?>" class="inline-flex items-center min-h-11 text-ink underline underline-offset-4"><?= e($cv_contact['phone']) ?></a></li>
                <li class="flex items-center min-h-11"><?= e($cv_contact['place']) ?></li>
                <li class="flex items-center min-h-11"><?= e($cv_contact['license']) ?></li>
            </ul>
            <div class="flex flex-wrap gap-3">
                <a href="/files/CV_Kayn_Gheyskens_<?= strtoupper($locale) ?>.pdf" download="Kayn_Gheyskens_CV.pdf" class="kg-btn kg-btn-ink"><?= e(__('Download CV (PDF)')) ?> ↓</a>
                <a href="https://www.linkedin.com/in/kayngheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn">LinkedIn</a>
                <a href="https://github.com/Kgheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn">GitHub</a>
            </div>
        </div>
    </header>

    <section class="mb-16">
        <h2 class="kg-h text-ink mb-4"><?= e(__('Profile')) ?></h2>
        <p class="text-lg leading-relaxed text-ink-2 max-w-prose"><?= e(__($cv_profile)) ?></p>
    </section>

    <div class="grid gap-16 lg:grid-cols-2">
        <section>
            <h2 class="kg-h text-ink mb-8"><?= e(__('Education')) ?></h2>
            <ol class="kg-timeline space-y-8"><?php foreach ($cv_education as $x) $entry($x, 'title', 'school'); ?></ol>
        </section>
        <section>
            <h2 class="kg-h text-ink mb-8"><?= e(__('Work experience')) ?></h2>
            <ol class="kg-timeline space-y-8"><?php foreach ($cv_jobs as $x) $entry($x, 'role', 'employer'); ?></ol>
        </section>
    </div>

    <section class="mt-16">
        <h2 class="kg-h text-ink mb-8"><?= e(__('Skills')) ?></h2>
        <!-- a plain list. A skill used in projects links to them, and on hover their photos peek out like polaroids -->
        <div class="kg-skills">
            <?php foreach ($cv_skill_groups as $group => $skills): ?>
                <section>
                    <h3 class="kg-note text-hand-2xl font-bold mb-2"><?= e($group) ?></h3>
                    <ul>
                        <?php foreach ($skills as $skill):
                            [$label, $tool] = is_array($skill) ? $skill : [$skill, $skill];
                            $used = project_tools()[tool_slug($tool)]['projects'] ?? [];
                            $n = count($used); ?>
                            <li class="kg-skill">
                                <?php if ($n): ?>
                                    <a href="<?= e(tool_url($tool)) ?>" class="text-lg">
                                        <span class="kg-skill-name"><?= e($label) ?><span class="kg-peek" aria-hidden="true">
                                            <?php foreach (array_slice($used, 0, 4) as $slug): $ph = project_photos(projects_all()[$slug]['folder'])[0] ?? null; if ($ph): ?><i><img src="<?= e($ph['src']) ?>" alt="" loading="lazy" data-no-zoom></i><?php endif; endforeach; ?>
                                        </span></span>
                                        <span class="kg-skill-n"><?= e(str_replace('{n}', $n, __($n === 1 ? '{n} project' : '{n} projects'))) ?> →</span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-lg"><?= e($label) ?> <span class="kg-skill-n"><?= e(__('basics at school')) ?></span></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>
        <p class="kg-note mt-8"><?= e(__('cv_skills_note')) ?> <a href="/projects" class="underline underline-offset-4"><?= e(__('Projects')) ?> →</a></p>
    </section>

    <section class="mt-16">
        <h2 class="kg-h text-ink mb-6"><?= e(__('Languages')) ?></h2>
        <ul class="flex flex-wrap gap-x-10 gap-y-2 text-lg">
            <?php foreach ($cv_languages as [$lang, $level]): ?>
                <li class="text-ink"><?= e($lang) ?> <span class="kg-note text-xl">· <?= e($level) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</article>

<?php require 'includes/footer.php'; ?>

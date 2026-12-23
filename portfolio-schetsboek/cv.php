<?php
$currentPage = 'cv';
require 'includes/init.php';
require 'includes/components.php';
require 'includes/projects.php';
require 'includes/stacks.php';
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
        <?php if (!empty($x['learned'])): ?>
            <!-- what I learned here that does not hang on a project: a fold-out, works without JS -->
            <details class="kg-learned">
                <summary><?= e(__('Also learned here, outside my projects')) ?></summary>
                <dl>
                    <?php foreach (skill_school_known() as $name => $known): ?>
                        <div><dt><?= e($name) ?></dt><dd><ul><?php foreach ($known as $k) echo '<li>' . e($k) . '</li>'; ?></ul></dd></div>
                    <?php endforeach; ?>
                </dl>
            </details>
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
                <a href="https://www.linkedin.com/in/kayngheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn"><?= social_icon('linkedin') ?>LinkedIn</a>
                <a href="https://github.com/Kgheyskens" target="_blank" rel="noopener noreferrer" class="kg-btn"><?= social_icon('github') ?>GitHub</a>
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

    <section class="mt-16 scroll-mt-24" id="skills">
        <h2 class="kg-h text-ink mb-4"><?= e(__('Skills')) ?></h2>
        <p class="text-ink-2 max-w-prose mb-10"><?= e(__('cv_gears_note')) ?></p>
        <!-- a gear train: every gear is something I can build (bigger = more projects). Tap one and the
             whole train turns, and its sheet shows on the right. Drawn by js/skills.js with the geometry
             of js/gears.js. Without JS every sheet is simply shown, one under the other. -->
        <div class="kg-skillgears" data-skillgears>
            <div class="kg-skillgears-train">
                <svg role="group" aria-label="<?= e(__('Skills: pick a gear')) ?>"></svg>
                <!-- a handwritten note with an arrow that points at a gear, until you tapped one (js/skills.js places it) -->
                <div class="kg-gear-hint" aria-hidden="true" hidden><span><?= e(__('Tap a gear')) ?></span><svg><g><path class="kg-gear-hint-line"/><path class="kg-gear-hint-head"/></g></svg></div>
            </div>
            <div class="kg-skillgears-sheet kg-sheet kg-tilt-r">
                <span class="kg-tape" aria-hidden="true"></span>
                <?php $all = projects_all(); foreach (skill_stacks() as $id => $s): ?>
                    <section id="stack-<?= e($id) ?>" class="scroll-mt-24" data-gear-n="<?= 14 + 2 * count($s['projects']) ?>" data-gear-label="<?= e(__('gear_' . $id)) ?>">
                        <h3 class="font-hand text-hand-2xl font-bold text-ink leading-none mb-2"><?= e($s['name']) ?></h3>
                        <p class="text-lg text-ink-2 mb-3"><?= e($s['can']) ?></p>
                        <p class="kg-field"><b><?= e(__('habitat')) ?></b><span class="kg-toolwords"><?php foreach ($s['tools'] as $t) { [$l, $tt] = skill_pair($t); echo tool_word($l, $tt, true, 'cv'); } ?></span></p>
                        <div class="kg-skill-polas">
                            <?php foreach ($s['projects'] as $slug): $pr = $all[$slug]; $ph = project_photos($pr['folder'])[0] ?? null; ?>
                                <a href="/projects/<?= e($slug) ?>"><?php if ($ph): ?><img src="<?= e($ph['src']) ?>" alt="" loading="lazy" data-no-zoom><?php endif; ?><?= e($pr['title']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- My tools: a conveyor belt you move yourself (swipe, drag or scroll sideways, js/skills.js).
             The gears at the ends turn as far as the belt moves. Three copies, so it can go round:
             only the middle one is reachable with Tab. Without JS it is a row that scrolls sideways. -->
        <div class="kg-belt-wrap" id="stack-way">
            <h3 class="font-hand text-hand-xl font-bold text-ink mb-2"><?= e(__('My tools')) ?></h3>
            <div class="kg-belt" data-belt>
                <span class="kg-pulley" aria-hidden="true"><svg></svg></span>
                <div class="kg-belt-track" role="group" aria-label="<?= e(__('My tools')) ?>">
                    <div class="kg-belt-items">
                        <?php for ($k = 0; $k < 3; $k++): foreach (skill_way() as $t): [$l, $tt] = skill_pair($t); $url = tool_url($tt); $hide = $k !== 1 ? ' tabindex="-1" aria-hidden="true"' : ''; ?>
                            <?php if ($url): ?><a href="<?= e($url) ?>&amp;from=cv" class="kg-belt-box" data-drawer="<?= e(tool_slug($tt)) ?>" draggable="false"<?= $hide ?>><?= e($l) ?></a>
                            <?php else: ?><span class="kg-belt-box is-school"<?= $k !== 1 ? ' aria-hidden="true"' : '' ?>><?= e($l) ?></span><?php endif; ?>
                        <?php endforeach; endfor; ?>
                    </div>
                </div>
                <span class="kg-pulley" aria-hidden="true"><svg></svg></span>
            </div>
            <p class="kg-swipe-hint" data-belt-hint aria-hidden="true"><span>←</span> <?= e(__('Drag the belt')) ?> <span>→</span></p>
        </div>

    </section>

    <!-- a tool opens here, over the page: close it and you are right back where you were -->
    <div class="kg-drawer-back" data-drawer-close hidden></div>
    <aside class="kg-drawer" role="dialog" aria-modal="true" aria-labelledby="kg-drawer-title" tabindex="-1" hidden>
        <button type="button" class="kg-drawer-close" data-drawer-close aria-label="<?= e(__('Close')) ?>">✕</button>
        <h3 id="kg-drawer-title" class="font-hand text-hand-2xl font-bold text-ink leading-none pr-12"></h3>
        <p class="text-ink-2 mt-2" data-drawer-line></p>
        <div class="mt-4" data-drawer-list></div>
        <a href="/projects" class="kg-btn mt-6" data-drawer-page><?= e(__('See on the projects page')) ?> →</a>
    </aside>
    <?php
    // what the side panel shows per tool
    $toolData = [];
    foreach (project_tools() as $k => $t) {
        $toolData[$k] = [
            'name' => $t['label'],
            'count' => str_replace('{n}', count($t['projects']), __(count($t['projects']) === 1 ? '{n} project' : '{n} projects')),
            'part' => implode(', ', array_map(fn($f) => $f['name'], stacks_for_tool($k))),
            'projects' => array_map(fn($slug) => ['t' => $all[$slug]['title'], 'u' => '/projects/' . $slug, 'i' => project_photos($all[$slug]['folder'])[0]['src'] ?? '', 'w' => __($all[$slug]['what'])], $t['projects']),
        ];
    }
    ?>
    <script type="application/json" id="kg-tool-data"><?= json_encode(['tools' => $toolData, 'part' => __('Part of')], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?></script>
    <script src="<?= $basePath ?>/js/skills.js?v=<?= filemtime(__DIR__ . '/js/skills.js') ?>" defer></script>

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

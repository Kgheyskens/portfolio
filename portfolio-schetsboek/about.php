<?php $currentPage = 'about'; require 'includes/init.php'; require 'includes/components.php'; ?>
<?php
$title = __('About Me') . ' · Kayn Gheyskens';
$description = __('about_meta_description');
require 'includes/header.php';
require 'includes/navigation.php';

// My story (content.md §3.2), in order
$story = [
    ['when' => __('Before 2018'), 'title' => 'st_curious_title', 'texts' => ['st_curious_1', 'st_curious_2']],
    ['when' => '2018 – 2024', 'title' => 'st_githo_title', 'texts' => ['st_githo_1', 'st_githo_2', 'st_githo_3']],
    ['when' => '2024 – 2026', 'title' => 'st_tm_title', 'texts' => ['st_tm_1', 'st_tm_2', 'st_tm_3']],
    ['when' => '2027', 'title' => 'st_thermal_title', 'texts' => ['st_thermal_1']],
    ['when' => __('Next'), 'title' => 'st_next_title', 'texts' => ['st_next_1', 'st_next_2']],
];
?>

<article class="max-w-6xl mx-auto py-8">
    <!-- 1. Who I am -->
    <header class="grid gap-10 md:grid-cols-12 md:items-center mb-20">
        <figure class="kg-pola md:col-span-4 max-w-72 mx-auto md:mx-0">
            <img src="/images/Kaynpfp.jpeg" alt="Kayn Gheyskens" class="w-full aspect-square object-cover">
            <figcaption><?= e(__('that\'s me')) ?></figcaption>
        </figure>
        <div class="md:col-span-8">
            <h1 class="kg-h text-ink mb-4"><?= e(__('Who I am')) ?></h1>
            <p class="text-lg leading-relaxed text-ink-2 max-w-prose"><?= e(__('about_who_text')) ?></p>
        </div>
    </header>

    <!-- 2. My story: always fully open (the home's "Read my story" lands here) -->
    <section id="journey" class="scroll-mt-20 mb-20">
        <h2 class="kg-h text-ink mb-10"><?= e(__('My story')) ?></h2>
        <ol class="kg-timeline space-y-12 max-w-prose" data-write>
            <?php foreach (array_reverse($story) as $s): /* newest on top */ ?>
                <li>
                    <p class="kg-year mb-1"><?= e($s['when']) ?></p>
                    <h3 class="text-xl font-semibold text-ink mb-3"><?= e(__($s['title'])) ?></h3>
                    <?php foreach ($s['texts'] as $t): ?>
                        <p class="text-ink-2 leading-relaxed mb-3"><?= e(__($t)) ?></p>
                    <?php endforeach; ?>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="flex flex-wrap gap-3 mt-10">
            <a href="/projects" class="kg-btn kg-btn-ink"><?= e(__('See my projects')) ?></a>
            <a href="/cv" class="kg-btn"><?= e(__('My CV')) ?></a>
        </div>
    </section>

    <!-- 3. Off the clock -->
    <section class="mb-20">
        <h2 class="kg-h text-ink mb-10"><?= e(__('Off the clock')) ?></h2>
        <!-- plain notes in three columns, split by pencil lines (no taped cards: these are not links) -->
        <div class="kg-columns grid gap-8 md:grid-cols-3">
            <?php foreach ([['Creative', 'about_creative_text'], ['3D printing', 'about_print_text'], ['Sports', 'about_sports_text']] as [$h, $t]): ?>
                <div>
                    <h3 class="font-hand font-bold text-3xl text-ink mb-3"><?= e(__($h)) ?></h3>
                    <p class="text-ink-2 leading-relaxed"><?= e(__($t)) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="/hobbies" class="kg-btn kg-btn-ink mt-10"><?= e(__('More about my hobbies')) ?> →</a>
    </section>

    <!-- 5. Work and 6. Wolf: photo beside the text -->
    <div class="grid gap-10 lg:grid-cols-2">
        <?php foreach ([
            ['In the kitchen', '/images/about/work-light.jpeg', 'Panna cotta with red fruit', 'about_work_text', null],
            ['Wolf', '/images/hobbies/wolf/1.jpg', 'Wolf, my Siberian husky, lying in the grass', 'about_wolf_text', '/hobbies#wolf'],
        ] as $i => [$h, $src, $alt, $text, $more]): ?>
            <section class="kg-sheet p-6 grid gap-6 sm:grid-cols-5 sm:items-center <?= $i ? 'kg-tilt-r' : 'kg-tilt-l' ?>">
                <span class="kg-tape" aria-hidden="true"></span>
                <img src="<?= e($src) ?>" alt="<?= e(__($alt)) ?>" class="sm:col-span-2 w-full aspect-square object-cover bg-white p-2 shadow" loading="lazy">
                <div class="sm:col-span-3">
                    <h2 class="kg-h text-ink mb-3"><?= e(__($h)) ?></h2>
                    <p class="text-ink-2 leading-relaxed"><?= e(__($text)) ?></p>
                    <?php if ($more): ?><a href="<?= e($more) ?>" class="kg-note inline-flex items-center min-h-11 underline underline-offset-4"><?= e(__('More photos')) ?> →</a><?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</article>

<?php require 'includes/footer.php'; ?>

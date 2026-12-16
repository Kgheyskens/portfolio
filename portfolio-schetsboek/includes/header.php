<?php
// Robuuste detectie van de projectmap
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>
<!DOCTYPE html>
<html lang="<?= e($locale) ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? __('My E-Portfolio')) ?></title>
    <?php if (!empty($description)): ?><meta name="description" content="<?= e($description) ?>"><?php endif; ?>
    <?php
    // Link previews (LinkedIn, WhatsApp, Teams): one image for the whole site, title and text per page.
    $siteUrl = 'https://kgworks.be';
    $pageUrl = $siteUrl . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    ?>
    <link rel="canonical" href="<?= e($pageUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Kayn Gheyskens">
    <meta property="og:title" content="<?= e($title ?? 'Kayn Gheyskens') ?>">
    <?php if (!empty($description)): ?><meta property="og:description" content="<?= e($description) ?>"><?php endif; ?>
    <meta property="og:url" content="<?= e($pageUrl) ?>">
    <meta property="og:image" content="<?= $siteUrl ?>/images/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Kayn Gheyskens, my 3D-printed Porsche and the line: creations, in code, on paper, in 3D or in the kitchen">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/svg+xml" href="<?= $basePath ?>/favicon.svg?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $basePath ?>/images/favicon-32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $basePath ?>/favicon.png">
    <link rel="stylesheet" href="<?= $basePath ?>/css/app.css?v=<?= filemtime(__DIR__ . '/../css/app.css') ?>">
    
    <script>
        window.APP_PATH = "<?= $basePath ?>";
        window.CURRENT_PAGE = "<?= e($currentPage ?? '') ?>";
        window.LIGHTBOX_TEXT = <?= json_encode(['label' => __('Photo viewer'), 'close' => __('Close'), 'prev' => __('Previous photo'), 'next' => __('Next photo'), 'open' => __('Enlarge photo')]) ?>;

        // Lights on = light mode (js/lights.js). Set before first paint, so there is no flash.
        (function () {
            var s = null;
            try { s = localStorage.getItem('color-theme'); } catch (e) {}
            var dark = s ? s === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            document.documentElement.classList.add('js');
        })();
    </script>
    <script type="importmap">
        { "imports": { "three": "<?= $basePath ?>/js/vendor/three/three.module.min.js", "three/addons/": "<?= $basePath ?>/js/vendor/three/addons/" } }
    </script>
    <script src="<?= $basePath ?>/js/sketch.js?v=<?= filemtime(__DIR__ . '/../js/sketch.js') ?>" defer></script>
    <script type="module" src="<?= $basePath ?>/js/lights.js?v=<?= filemtime(__DIR__ . '/../js/lights.js') ?>"></script>

    <script src="<?= $basePath ?>/js/app.js?v=<?= filemtime(__DIR__ . '/../js/app.js') ?>" defer></script>
    <script src="<?= $basePath ?>/js/lightbox.js?v=<?= filemtime(__DIR__ . '/../js/lightbox.js') ?>" defer></script>
    <script src="<?= $basePath ?>/js/gears.js?v=<?= filemtime(__DIR__ . '/../js/gears.js') ?>" defer></script>
    <script src="<?= $basePath ?>/js/carousel.js?v=<?= filemtime(__DIR__ . '/../js/carousel.js') ?>" defer></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
</head>
<body class="kg-paper font-sans antialiased relative">

    <!-- the gears from my CV (js/gears.js): clear on the home page, small in the corners elsewhere -->
    <div class="kg-gears<?= ($currentPage ?? '') === 'home' ? ' is-home' : '' ?>" data-gears="<?= ($currentPage ?? '') === 'home' ? 'home' : 'page' ?>" aria-hidden="true"></div>
    <div id="app" class="min-h-screen flex flex-col relative">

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
    <link rel="icon" type="image/png" sizes="any" href="<?= $basePath ?>/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $basePath ?>/favicon.png">
    <link rel="stylesheet" href="<?= $basePath ?>/css/app.css?v=<?= filemtime(__DIR__ . '/../css/app.css') ?>">
    
    <script>
        window.APP_PATH = "<?= $basePath ?>";
        window.CURRENT_PAGE = "<?= e($currentPage ?? '') ?>";

        // Lights on = light mode (js/lights.js). Set before first paint, so there is no flash.
        (function () {
            var s = null;
            try { s = localStorage.getItem('color-theme'); } catch (e) {}
            var dark = s ? s === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        })();
    </script>
    <script type="importmap">
        { "imports": { "three": "<?= $basePath ?>/js/vendor/three/three.module.min.js", "three/addons/": "<?= $basePath ?>/js/vendor/three/addons/" } }
    </script>
    <script type="module" src="<?= $basePath ?>/js/lights.js?v=<?= filemtime(__DIR__ . '/../js/lights.js') ?>"></script>

    <script src="<?= $basePath ?>/js/app.js?v=<?= filemtime(__DIR__ . '/../js/app.js') ?>" defer></script>
    <script src="<?= $basePath ?>/js/lightbox.js?v=<?= filemtime(__DIR__ . '/../js/lightbox.js') ?>" defer></script>
    <script src="<?= $basePath ?>/js/carousel.js?v=<?= filemtime(__DIR__ . '/../js/carousel.js') ?>" defer></script>
    <script defer src="https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/motion@11.18.2/dist/motion.js"></script>
    <script src="<?= $basePath ?>/js/animations.js?v=<?= filemtime(__DIR__ . '/../js/animations.js') ?>" defer></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Martian+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <style>
        [x-cloak] { display: none !important; }

        /* Fixed leaf background — baked grayscale/brightness versions so no runtime filter
           runs on every paint. This is the main big-screen perf win. */
        .leaf-bg-layer {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 100lvh;
            z-index: -10;
            pointer-events: none;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: top center;
            background-image: url("<?= $basePath ?>/images/leaf-bg-light.avif");
            opacity: 0.22;
        }
        .dark .leaf-bg-layer {
            background-image: url("<?= $basePath ?>/images/leaf-bg-dark.avif");
            opacity: 0.12;
        }

        /* Skip painting offscreen sections — huge win on long pages / big screens. */
        .perf-section {
            content-visibility: auto;
            contain-intrinsic-size: 1px 500px;
        }

        @media (max-width: 1023px) {
            .leaf-bg-layer { opacity: 0.18; }
            .dark .leaf-bg-layer { opacity: 0.10; }
        }
    </style>
</head>
<body class="bg-brand-blue-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans antialiased relative">

    <div class="leaf-bg-layer"></div>
    <div id="app" class="min-h-screen flex flex-col relative">

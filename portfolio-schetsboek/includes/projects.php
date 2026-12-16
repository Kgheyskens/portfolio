<?php
// Helpers for projects and creations (data in includes/projects_data.php and includes/creations_data.php)

// Alt text per photo, in file order (1.jpg, 2.jpg, ...). Describes what you see.
$photoAlts = [
    'gamescope' => [
        'GameScope home page with the headline "Discover. Review. Level Up."',
        'GameScope "Why Join GameScope?" section with three features',
        'GameScope dashboard with popular and upcoming games',
        'GameScope game browser with search and filters',
        'GameScope achievements page with unlocked and locked achievements',
        'GameScope community chat',
    ],
    'breendonk' => [
        'Breendonk Memorial home page: "Silence, Suffering, and the Weight of History"',
        'Breendonk Memorial history page with a photo of barbed wire',
        'Breendonk Memorial "How it was" page',
        'Breendonk Memorial photo gallery',
    ],
    'kvvrauw' => [
        'KVV Rauw match management page',
        'KVV Rauw match selection table with players and attendance',
        'KVV Rauw weekly agenda with trainings and matches',
        'KVV Rauw club shop management page',
        'KVV Rauw location management page',
        'KVV Rauw opponent management page',
    ],
    'feestoptafel' => [
        'Feest op Tafel prototype: dessert management with dessert photos',
        'Feest op Tafel prototype: ingredient manager',
        'Feest op Tafel prototype: recipe with preparation steps',
        'Feest op Tafel prototype: open shopping lists',
        'Feest op Tafel prototype: pop-up on the admin side',
        'Figma overview of all prototype screens and the links between them',
    ],
    'plc' => [
        'Exploded 3D view of the bag-filling machine next to a photo of the real machine',
        'HMI screen design of the bag-filling machine with numbered parts',
        'HMI screen of the bag-filling machine on the operator panel',
        'HMI screen with the sealing bars highlighted in green',
        'Siemens HMI settings screen with timer values',
        'Old operator panel next to the new Siemens touch panel',
        'Old Siemens PLC next to the new Siemens PLC',
        'Old and new 3D model of a machine part',
    ],
    'circuithack' => [
        'Circuit-Hack home page with three introduction blocks',
        'Circuit-Hack course overview: easy, medium and hard',
        'Circuit-Hack hardware page about the CPU, RAM and storage',
        'Circuit-Hack level 2 quiz about the processor',
        'Circuit-Hack contact page',
        'Black hoodie with the green Circuit-Hack logo on the back',
    ],
    'vault' => [
        'The Vault: black box with a round vault door and a keypad',
        'Wooden keypad panel with four buttons during the build',
        'Inside the Vault: wiring and the keypad',
        'Wiring diagram of the Vault with the Orange Pi and a breadboard',
    ],
    'monsterbook' => [
        'The Monster Book, a thick hand-bound book, seen from the side',
        'Monster Book cover: "Monstrous Compendium" with red splatters',
        'Pencil drawing of an armoured beast on aged paper',
        'Pencil drawing of a winged creature on aged paper',
    ],
    'mural' => [
        'Finished mural: a white angel wing and a red devil wing',
        'Pencil sketch for the mural',
        'Outline of the devil wing on the wall',
        'Devil wing halfway through painting, in orange and red',
    ],
    'eastereggs' => [
        'Error page 700 "Meh"',
        'Error page 702 "Emojis Required" with falling emojis',
        'Error page 706 "Delete Your Account" with a progress bar',
        'Error page 725 "It works on my machine"',
        'Error page 218 "This is fine" with flames on the numbers',
        'Error page 777 "Jackpot" with a slot machine',
        'Error page 797 "Annoying Easter Egg"',
    ],
    'gameroom' => [
        'Gameroom with white sofas, a TV and a controller mural',
        'Gameroom sofas under LED strips and posters',
        'Gameroom shelves with consoles around the TV',
        'Gameroom in blue LED light',
        'Racing seat in front of the controller mural',
        'Gameroom in purple UV light',
    ],
    'streetforge' => [
        'StreetForge logo: a car in a gear with a chequered flag',
        'Printed Spa-Francorchamps circuit poster used as an AR image target',
        'Printed Zandvoort circuit poster used as an AR image target',
        'Printed Monza circuit poster used as an AR image target',
        'StreetForge car catalogue on a phone, showing the Porsche Boxster GTS and its stats',
        'StreetForge garage on a phone with my saved car builds',
        'Race start in StreetForge: cars on the grid under red start lights',
        'StreetForge finish screen with the podium and lap times',
    ],
    'ar-bdaycard' => [
        'App icon of Happy Bday Card: a birthday cake with candles and a balloon',
        'Birthday card full of emojis that says "Van harte gefeliciteerd", used as the AR target',
        'The AR birthday cake with candles and balloons appearing on the card',
        'The birthday cake scene with balloons in the Unity editor',
    ],
    'ar-genie' => [
        'App icon of Genie in a Box: eyes peeking out of an orange box with a star',
        'Front of a cereal box, one side of the multi target for the Genie in a Box app',
        'The maze puzzle on the side of the box, seen through the app',
        'The blue genie standing on the maze on top of the box in AR',
        'In-app screen with the horned demon in the desert',
        'The horned demon model in the Unity editor',
    ],
    'chess' => [
        'Home page of the chess platform: "Schaken in de klas, speels en overzichtelijk" next to a chessboard',
    ],
    'ar-signal' => [
        'App icon of Signal Lost: a radio mast sending out signals',
        'Signal Lost start screen with a radio dial and the "Verhaal starten" button',
        '"Afstemmen" screen while the app searches for a signal',
        'AR camera view with a signal marker 160 metres away',
    ],
];

/** Photos of a project: /images/{folder}/1.jpg, 2.jpg ... with their alt texts. */
function project_photos(?string $folder): array
{
    global $photoAlts;
    if (!$folder) return [];
    $dir = __DIR__ . "/../images/$folder";
    $photos = [];
    for ($i = 1; is_file("$dir/$i.jpg"); $i++) {
        $v = @filemtime("$dir/$i.jpg") ?: 0;
        $photos[] = ['src' => "/images/$folder/$i.jpg?v=$v", 'alt' => __($photoAlts[$folder][$i - 1] ?? '[ONTBREEKT: alt text]')];
    }
    return $photos;
}

/** All projects, keyed by slug. */
function projects_all(): array
{
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (require __DIR__ . '/projects_data.php' as $p) $all[$p['slug']] = $p + ['editors' => []];
    }
    return $all;
}

/** Labels for the project groups on /projects (in display order). */
function project_groups(): array
{
    return ['ar' => __('AR & mobile'), 'web' => __('Web & software'), 'automation' => __('Automation & IoT')];
}

/**
 * A photo that "draws itself" when it scrolls into view: first a pencil frame,
 * then a grey pencil version that is hatched in, then the colour (css .kg-draw, js/sketch.js).
 */
function sketch_img(string $src, string $alt, string $class = '', string $imgClass = ''): void
{
    ?>
    <figure class="kg-draw <?= e($class) ?>">
        <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" class="<?= e($imgClass) ?>" loading="lazy" data-no-zoom>
    </figure>
    <?php
}

/**
 * Tools: every name in a project's 'stack' becomes a filter on /projects?tool={slug}.
 * Versions and spelling variants point to one tool (Unity 6.3 -> unity).
 */
function tool_slug(string $name): string
{
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(str_replace(['C#', '.NET'], ['csharp', 'dotnet'], $name))), '-');
    $same = ['unity-6-3' => 'unity', 'tia-portal-v17' => 'tia-portal', 'tailwind' => 'tailwind-css', 'csharp-dotnet' => 'csharp', 'html-css-tailwind' => 'html'];
    return $same[$slug] ?? $slug;
}

/** All tools used in projects: slug => ['label' => ..., 'projects' => [slug, ...]] */
function project_tools(): array
{
    static $tools = null;
    if ($tools === null) {
        $tools = [];
        foreach (projects_all() as $p) {
            foreach ([...$p['stack'], ...$p['editors']] as $name) {
                $t = tool_slug($name);
                $tools[$t]['label'] ??= preg_replace('/ (V?\d[\d.]*)$/', '', $name);
                $tools[$t]['projects'][] = $p['slug'];
                // RAWG API, REST API ...: also under the general tool "APIs"
                if (preg_match('/\bAPI\b/', $name) && !in_array($p['slug'], $tools['apis']['projects'] ?? [], true)) {
                    $tools['apis']['label'] ??= 'APIs';
                    $tools['apis']['projects'][] = $p['slug'];
                }
            }
        }
    }
    return $tools;
}

/** Link to the projects that use a tool, or null when no project uses it (yet). */
function tool_url(string $name): ?string
{
    $t = tool_slug($name);
    return isset(project_tools()[$t]) ? '/projects?tool=' . $t : null;
}

/** Tool names separated by dots. A tool that more than one project uses links to the others. */
function tool_links(array $names): void
{
    foreach ($names as $name) {
        $used = project_tools()[tool_slug($name)]['projects'] ?? [];
        if (count($used) > 1) {
            echo '<a href="' . e(tool_url($name)) . '" title="' . e(str_replace('{tool}', $name, __('Other projects with {tool}'))) . '">' . e($name) . '</a>';
        } else {
            echo '<span>' . e($name) . '</span>';
        }
    }
}

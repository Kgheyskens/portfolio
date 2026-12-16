<?php
/**
 * All projects (content.md §2): one place for /projects, the home page and /projects/{slug}.
 *
 *   slug       URL: /projects/{slug}
 *   group      'ar' | 'web' | 'automation'  (sections on /projects)
 *   featured   shown first, and on the home page
 *   year       shown on the card
 *   course     course / context (translation key or plain text)
 *   status     'done' | 'wip'
 *   what       one sentence (translation key)
 *   role       who did what (translation key)
 *   stack      tools (shown as 'Built with')
 *   editors    editors and IDEs I worked in (optional, shown as 'Worked in')
 *   folder     /images/{folder}/1.jpg, 2.jpg ... (null = no photos yet)
 *   texts      longer texts on the detail page: context / realisations / contribution (translation keys)
 *   links      [label key, url, type]   type: site | video | file | github
 *   downloads  [label key, url|null, size]   url null = coming soon
 */

// GitHub Releases of the ARWorkshops repo: upload the APKs with exactly these file names.
const AR_RELEASES = 'https://github.com/Kgheyskens/ARWorkshops/releases/latest/download/';

return [
    [
        'slug' => 'streetforge', 'group' => 'ar', 'featured' => true, 'year' => '2026',
        'title' => 'StreetForge', 'course' => 'Mobile Development (3rd year)', 'status' => 'done',
        'what' => 'p_streetforge_what', 'role' => 'p_streetforge_role',
        'stack' => ['Flutter', 'Dart', 'Unity 6.3', 'C#', 'Vuforia', 'Firebase', 'Python'],
        'editors' => ['VS Code'],
        'folder' => 'streetforge',
        'texts' => ['realisations' => 'p_streetforge_more'],
        'links' => [],
        'downloads' => [['Download APK', AR_RELEASES . 'StreetForge.apk', '297 MB']],
    ],
    [
        'slug' => 'plc-screen-system', 'group' => 'automation', 'featured' => true, 'year' => '2024',
        'title' => 'PLC Screen System', 'course' => 'project_plc_ects', 'status' => 'done',
        'what' => 'home_project_plc', 'role' => 'p_plc_role',
        'stack' => ['TIA Portal V17', 'Siemens PLC', 'Ladder Logic', 'HMI'],
        'folder' => 'plc',
        'texts' => ['context' => 'project_plc_context', 'realisations' => 'project_plc_realisations', 'contribution' => 'project_plc_contribution'],
        'links' => [['Download Documentation', '/files/DCM-stage GIP.pdf', 'file']],
        'downloads' => [],
    ],
    [
        'slug' => 'gamescope', 'group' => 'web', 'featured' => true, 'year' => '2025',
        'title' => 'GameScope', 'course' => 'project_gamescope_ects', 'status' => 'done',
        'what' => 'home_project_gamescope', 'role' => 'p_solo',
        'stack' => ['Laravel', 'Livewire', 'PHP', 'Alpine.js', 'Tailwind CSS', 'SQLite', 'RAWG API', 'Git'],
        'editors' => ['PhpStorm'],
        'folder' => 'gamescope',
        'texts' => ['context' => 'project_gamescope_context', 'realisations' => 'project_gamescope_realisations'],
        'links' => [['Visit Website', 'https://gamescope.kgworks.be/', 'site']],
        'downloads' => [],
    ],
    [
        'slug' => 'chess', 'group' => 'web', 'featured' => false, 'year' => '2026',
        'title' => 'Chess platform', 'course' => 'Software Engineering (3rd year)', 'status' => 'wip',
        'what' => 'p_chess_what', 'role' => 'p_chess_role',
        'stack' => ['Angular', 'TypeScript', 'Tailwind CSS', '.NET', 'C#', 'EF Core', 'REST API', 'PostgreSQL', 'Docker', 'GitHub Actions', 'Testing', 'Git'],
        'editors' => ['Visual Studio', 'VS Code'],
        'folder' => 'chess',
        'texts' => [],
        'links' => [['Visit Website', 'https://chess-prod.pages.dev/', 'site']],
        'downloads' => [],
    ],
    [
        'slug' => 'ar-happy-bday-card', 'group' => 'ar', 'featured' => false, 'year' => '2026',
        'title' => 'Happy Bday Card', 'course' => 'Mobile Development (3rd year)', 'status' => 'done',
        'what' => 'p_bday_what', 'role' => 'p_solo',
        'stack' => ['Unity', 'Vuforia', 'C#'],
        'editors' => ['VS Code'],
        'folder' => 'ar-bdaycard',
        'texts' => [],
        'links' => [['GitHub', 'https://github.com/Kgheyskens/ARWorkshops', 'github']],
        'downloads' => [['Download APK', AR_RELEASES . 'HappyBdayCard.apk', '102 MB']],
    ],
    [
        'slug' => 'ar-signal-lost', 'group' => 'ar', 'featured' => false, 'year' => '2026',
        'title' => 'Signal Lost', 'course' => 'Mobile Development (3rd year)', 'status' => 'done',
        'what' => 'p_signal_what', 'role' => 'p_solo',
        'stack' => ['Unity', 'Vuforia', 'C#', 'GPS'],
        'editors' => ['VS Code'],
        'folder' => 'ar-signal',
        'texts' => [],
        'links' => [['GitHub', 'https://github.com/Kgheyskens/ARWorkshops', 'github']],
        'downloads' => [['Download APK', AR_RELEASES . 'SignalLost.apk', '68 MB']],
    ],
    [
        'slug' => 'ar-genie-in-a-box', 'group' => 'ar', 'featured' => false, 'year' => '2026',
        'title' => 'Genie in a Box', 'course' => 'Mobile Development (3rd year)', 'status' => 'done',
        'what' => 'p_genie_what', 'role' => 'p_solo',
        'stack' => ['Unity', 'Vuforia', 'C#'],
        'editors' => ['VS Code'],
        'folder' => 'ar-genie',
        'texts' => [],
        'links' => [['GitHub', 'https://github.com/Kgheyskens/ARWorkshops', 'github']],
        'downloads' => [['Download APK', AR_RELEASES . 'GenieInABox.apk', '77 MB']],
    ],
    [
        'slug' => 'kvv-rauw', 'group' => 'web', 'featured' => false, 'year' => '2025',
        'title' => 'KVV Rauw', 'course' => 'project_kvvrauw_ects', 'status' => 'done',
        'what' => 'home_project_kvvrauw', 'role' => 'p_kvvrauw_role',
        'stack' => ['Laravel', 'Livewire', 'PHP', 'Tailwind CSS', 'SQLite', 'Git'],
        'editors' => ['PhpStorm'],
        'folder' => 'kvvrauw',
        'texts' => ['context' => 'project_kvvrauw_context', 'realisations' => 'project_kvvrauw_realisations', 'contribution' => 'project_kvvrauw_contribution'],
        'links' => [['Visit Website', 'https://kvvrauw.davidmaat.be/', 'site']],
        'downloads' => [],
    ],
    [
        'slug' => 'feest-op-tafel', 'group' => 'web', 'featured' => false, 'year' => '2024',
        'title' => 'Feest op Tafel', 'course' => 'project_feestoptafel_ects', 'status' => 'done',
        'what' => 'p_feest_what', 'role' => 'p_feest_role',
        'stack' => ['Figma', 'ERD', 'Use cases', 'URS'],
        'folder' => 'feestoptafel',
        'texts' => ['context' => 'project_feestoptafel_context', 'realisations' => 'project_feestoptafel_realisations', 'contribution' => 'project_feestoptafel_contribution'],
        'links' => [
            ['Admin Prototype', 'https://www.figma.com/proto/gEZdYxlVBrqYJDwsKfOJu3/KRE3_feest_op_tafel_prototype?node-id=1-3&t=hb3QNsgcxAnqQCt4-1', 'site'],
            ['Client Prototype', 'https://www.figma.com/proto/gEZdYxlVBrqYJDwsKfOJu3/KRE3_feest_op_tafel_prototype?node-id=1-2&t=hb3QNsgcxAnqQCt4-1', 'site'],
            ['Download URS', '/files/User Requirements Specification KRE3 .docx', 'file'],
        ],
        'downloads' => [],
    ],
    [
        'slug' => 'the-vault', 'group' => 'automation', 'featured' => false, 'year' => '2024',
        'title' => 'The Vault', 'course' => 'project_vault_ects', 'status' => 'done',
        'what' => 'p_vault_what', 'role' => 'p_vault_role',
        'stack' => ['Orange Pi', 'Python', 'GPIO', 'MQTT', 'Teachable Machine'],
        'folder' => 'vault',
        'texts' => ['context' => 'project_vault_context', 'realisations' => 'project_vault_realisations', 'contribution' => 'project_vault_contribution'],
        'links' => [['Watch Demo Video', 'https://youtu.be/kmaq1ZMsWic?feature=shared', 'video']],
        'downloads' => [],
    ],
    [
        'slug' => 'circuit-hack', 'group' => 'web', 'featured' => false, 'year' => '2024',
        'title' => 'Circuit-Hack', 'course' => 'project_circuithack_ects', 'status' => 'done',
        'what' => 'p_circuithack_what', 'role' => 'p_circuithack_role',
        'stack' => ['HTML', 'CSS', 'JavaScript', 'Git'],
        'folder' => 'circuithack',
        'texts' => ['context' => 'project_circuithack_context', 'realisations' => 'project_circuithack_realisations', 'contribution' => 'project_circuithack_contribution'],
        'links' => [['Visit Website', 'https://circuit-hack.netlify.app/', 'site']],
        'downloads' => [],
    ],
    [
        'slug' => 'breendonk-memorial', 'group' => 'web', 'featured' => false, 'year' => '2025',
        'title' => 'Breendonk Memorial', 'course' => 'project_breendonk_ects', 'status' => 'done',
        'what' => 'p_breendonk_what', 'role' => 'p_solo',
        'stack' => ['HTML', 'CSS'],
        'folder' => 'breendonk',
        'texts' => ['context' => 'project_breendonk_context', 'realisations' => 'project_breendonk_realisations'],
        'links' => [['Visit Website', 'https://breendonk.netlify.app', 'site']],
        'downloads' => [],
    ],
];

<?php
/**
 * My skills, bundled into "what I can build with them" (the folders on the CV).
 * Used by cv.php (the folders), projects.php (?stack= and the head of ?tool=) and project.php
 * ("part of" link back to the CV). Tool names are as in the project stacks
 * (includes/projects_data.php); use [label, tool] when the CV says it differently.
 *   projects: slugs, in the order the polaroids stick out of the folder
 *   tape:     colour of the label tape (1 blue, 2 red, 3 black)
 */
function skill_stacks(): array
{
    static $stacks = null;
    return $stacks ??= [
        'laravel'   => ['name' => __('stack_laravel'), 'can' => __('stack_laravel_can'), 'tape' => 2,
                        'tools' => ['PHP', 'Laravel', 'Livewire', 'Alpine.js', 'Tailwind CSS', 'SQLite'], 'projects' => ['gamescope', 'kvv-rauw']],
        'fullstack' => ['name' => __('stack_fullstack'), 'can' => __('stack_fullstack_can'), 'tape' => 1,
                        'tools' => ['Angular', 'TypeScript', '.NET', 'C#', 'EF Core', 'PostgreSQL', [__('APIs'), 'APIs'], 'Docker'], 'projects' => ['chess']],
        'ar'        => ['name' => __('stack_ar'), 'can' => __('stack_ar_can'), 'tape' => 3,
                        'tools' => ['Unity', 'C#', 'Vuforia'], 'projects' => ['streetforge', 'ar-signal-lost', 'ar-genie-in-a-box', 'ar-happy-bday-card']],
        'mobile'    => ['name' => __('stack_mobile'), 'can' => __('stack_mobile_can'), 'tape' => 1,
                        'tools' => ['Flutter', 'Dart', 'Firebase'], 'projects' => ['streetforge']],
        'plc'       => ['name' => __('stack_plc'), 'can' => __('stack_plc_can'), 'tape' => 2,
                        'tools' => [[__('PLC programming'), 'Siemens PLC'], 'TIA Portal', 'Ladder Logic', [__('HMI design'), 'HMI']], 'projects' => ['plc-screen-system']],
        'iot'       => ['name' => __('stack_iot'), 'can' => __('stack_iot_can'), 'tape' => 3,
                        'tools' => ['Orange Pi', 'Python', 'MQTT'], 'projects' => ['the-vault']],
        'sites'     => ['name' => __('stack_sites'), 'can' => __('stack_sites_can'), 'tape' => 1,
                        'tools' => ['HTML', 'CSS', 'JavaScript'], 'projects' => ['circuit-hack', 'breendonk-memorial']],
        'design'    => ['name' => __('stack_design'), 'can' => __('stack_design_can'), 'tape' => 2,
                        'tools' => ['Figma', [__('UML & system design'), 'ERD'], 'Use cases', 'URS'], 'projects' => ['feest-op-tafel']],
    ];
}

/** The tools I use every day, in every kind of project. */
function skill_way(): array
{
    return ['Git', 'GitHub Actions', 'Docker', [__('Testing & debugging'), 'Testing'], 'Agile/Scrum', 'Linux/Bash', 'VS Code', 'Visual Studio', 'PhpStorm'];
}

/** Learned the basics at school, no own project with it (yet). */
function skill_school(): array
{
    return ['Java', 'React', 'MySQL', 'Postman', __('Network fundamentals')];
}

/** What I know of each school basic: shown on the back of its tag on the CV */
function skill_school_known(): array
{
    $keys = ['school_java', 'school_react', 'school_mysql', 'school_postman', 'school_network'];
    return array_map(fn($k) => explode('|', __($k)), array_combine(array_map(fn($t) => skill_pair($t)[0], skill_school()), $keys));
}

/** [label, tool] for a plain name or a [label, tool] pair. */
function skill_pair($t): array
{
    return is_array($t) ? $t : [$t, $t];
}

/** The folders a project belongs to. */
function stacks_for_project(string $slug): array
{
    return array_filter(skill_stacks(), fn($s) => in_array($slug, $s['projects'], true));
}

/** The folders a tool is in (by tool slug). */
function stacks_for_tool(string $toolSlug): array
{
    return array_filter(skill_stacks(), function ($s) use ($toolSlug) {
        foreach ($s['tools'] as $t) if (tool_slug(skill_pair($t)[1]) === $toolSlug) return true;
        return false;
    });
}

/**
 * A tool as a word in the text: underlined in pencil and a link to its projects when a
 * project uses it. On the CV ($drawer) the link opens the side panel instead (js/skills.js),
 * without JS it still goes to the projects page. $from = where the back button leads to.
 */
function tool_word(string $label, string $tool, bool $drawer = false, string $from = ''): string
{
    $url = tool_url($tool);
    if (!$url) return '<span class="kg-tool is-school">' . e($label) . '</span>';
    if ($from !== '') $url .= '&from=' . rawurlencode($from);
    return '<a href="' . e($url) . '" class="kg-tool"' . ($drawer ? ' data-drawer="' . e(tool_slug($tool)) . '"' : '') . '>' . e($label) . '</a>';
}

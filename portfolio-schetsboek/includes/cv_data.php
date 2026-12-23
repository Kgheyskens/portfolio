<?php
// CV data (source: files/cv_KaynGheyskens.pdf). All user-facing strings use __().

$cv_contact = [
    'name'    => 'Kayn Gheyskens',
    'title'   => __('Applied Computer Science student'),
    'email'   => 'gheyskens.kayn@gmail.com',
    'phone'   => '+32 474 19 80 50',
    'place'   => '2250 Olen',
    'license' => __('Driving licence B'),
    'site'    => 'kgworks.be',
];

$cv_profile = 'cv_profile';

$cv_jobs = [
    ['employer' => 'Trenta Sette', 'role' => __('Sous-chef'), 'years' => '2022 – ' . __('now'), 'note' => __('Flexible hours alongside my studies'), 'details' => [
        __('Creating desserts and deciding the dessert menu myself'),
        __('Occasionally helping out at the sushi bar Kintsukuroi next door'),
    ]],
    ['employer' => 'De Boekt', 'role' => __('Sous-chef'), 'years' => '2021 – 2022', 'note' => __('Weekends and holidays'), 'details' => [
        __('Started with washing dishes and worked my way up to sous-chef'),
    ]],
];

$cv_education = [
    ['title' => __('Internship at Thermal Focus'), 'school' => 'Oud-Turnhout', 'years' => __('Mar – May 2027'), 'details' => []],
    // 'learned': a fold-out with what I learned here that is not in a project (see skill_school_known())
    ['title' => __('Bachelor Applied Computer Science'), 'school' => 'Thomas More, Geel', 'years' => '2024 – ' . __('now'), 'learned' => true, 'details' => [
        __('Web development with PHP, Laravel, JavaScript and React'),
        __('Object-oriented programming in C#/.NET and Java'),
        __('Databases, APIs, security and operating systems'),
    ]],
    ['title' => __('Electromechanics (Electronics-ICT)'), 'school' => 'Githo Nijlen', 'years' => '2018 – 2024', 'details' => [
        __('Started in Industrial Sciences, switched to Electromechanics in the third year'),
        __('Internship at DCM: developed a PLC screen to monitor the flow of a machine'),
        __('Worked with TIA Portal V17 and Siemens PLC systems'),
    ]],
];

// Skills on the CV. A skill that a project uses links to /projects?tool={slug} and shows
// little polaroids of those projects on hover (cv.php). Plain string = the name as it is in
// the project stacks (includes/projects_data.php). Use [label, tool] when the CV says it differently.
$cv_skill_groups = [
    __('Web')                    => ['PHP', 'Laravel', 'Livewire', 'JavaScript', 'TypeScript', 'Alpine.js', 'HTML', 'CSS', 'Tailwind CSS', 'Angular', 'React'],
    __('Software & data')        => ['C#', '.NET', 'EF Core', 'Java', 'Python', 'SQLite', 'MySQL', 'PostgreSQL', [__('APIs'), 'APIs']],
    __('AR & mobile')            => ['Unity', 'Vuforia', 'Flutter', 'Dart', 'Firebase'],
    __('Industrial')             => [[__('PLC programming'), 'Siemens PLC'], 'TIA Portal', 'Ladder Logic', [__('HMI design'), 'HMI'], 'Orange Pi', 'MQTT', __('Network fundamentals')],
    __('Tools & way of working') => ['Git', 'GitHub Actions', 'Docker', 'Figma', [__('UML & system design'), 'ERD'], [__('Testing & debugging'), 'Testing'], 'Agile/Scrum', 'Linux/Bash', 'VS Code', 'Visual Studio', 'PhpStorm', 'Postman'],
];

$cv_languages = [
    [__('Dutch'), __('native')],
    [__('English'), 'B2'],
    [__('French'), 'A1'],
];

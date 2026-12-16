<?php
// CV data - all user-facing strings use __() for translation.

$cv_contact = [
    'name' => 'Kayn Gheyskens',
    'title' => __('Applied Computer Science Student'),
    'email' => 'gheyskens.kayn@gmail.com',
    'phone' => '+32 474 19 80 50',
    'address' => 'Weeen 8, 2250 Olen',
    'license' => 'B',
];

$cv_personal_skills = [
    __('Creativity'),
    __('Adaptability'),
    __('Attention to detail'),
    __('Time management'),
    __('Self-motivated'),
    __('Quick learner'),
];

$languages = [
    __('English (Fluent)'),
    __('Dutch (Fluent)'),
    __('French (Basics)'),
];

$cv_education = [
    ['title' => __('Electromechanics'), 'school' => 'Githo Nijlen, Nijlen', 'years' => '2018 - 2024', 'details' => [
        __('Specialization in Electronics-ICT'),
        __('Internship at DCM: developed a PLC screen to monitor machine flow'),
        __('Worked with TIA Portal V17 and Siemens PLC systems'),
    ]],
    ['title' => __('Bachelor Applied Computer Sciences'), 'school' => 'Thomas More, Geel', 'years' => '2024 - ' . __('present'), 'details' => [
        __('Web development with PHP, Laravel, JavaScript, React'),
        __('Object-oriented programming with C# / .NET and Java'),
        __('Databases, APIs, security and operating systems'),
    ]],
];

$cv_jobs = [
    ['employer' => 'De Boekt', 'role' => __('Sous-chef'), 'years' => '2021 - 2022', 'details' => [
        __('Weekends and vacation work'),
        __('Started with washing dishes and worked my way up to sous-chef'),
    ]],
    ['employer' => 'Trenta Sette', 'role' => __('Sous-chef'), 'years' => '2022 - ' . __('present'), 'details' => [
        __('Flexible hours alongside studies'),
        __('Creating desserts and putting creativity into the dishes'),
        __('I also occasionally work at the sushi bar "Kintsukuroi" next door when they need extra help'),
    ]],
];

$cv_hobbies = [
    ['title' => __('Drawing, Painting, Cooking, Coding'), 'points' => [
        __('Daily working on drawings and wall paintings.'),
        __('Cooking delicious desserts at home and at work.'),
        __('Coding in free time, creating mods and games with friends and building my personal website.'),
    ]]
];

$cv_skills = [
    // Technical
    ['category' => 'Technical', 'name' => 'HTML / CSS / Tailwind'],
    ['category' => 'Technical', 'name' => 'PHP / Laravel'],
    ['category' => 'Technical', 'name' => 'JavaScript'],
    ['category' => 'Technical', 'name' => 'React'],
    ['category' => 'Technical', 'name' => 'C# / .NET'],
    ['category' => 'Technical', 'name' => 'Java'],
    ['category' => 'Technical', 'name' => 'Python'],
    ['category' => 'Technical', 'name' => 'MySQL / Databases'],
    ['category' => 'Technical', 'name' => 'APIs'],
    ['category' => 'Technical', 'name' => 'Git'],

    // Hard Skills (concrete knowledge & applied skills)
    ['category' => 'Hard', 'name' => __('Electronics / ICT')],
    ['category' => 'Hard', 'name' => __('PLC Programming')],
    ['category' => 'Hard', 'name' => __('HMI Design')],
    ['category' => 'Hard', 'name' => __('Network Fundamentals')],
    ['category' => 'Hard', 'name' => __('Agile / Scrum')],
    ['category' => 'Hard', 'name' => __('UML & System Design')],
    ['category' => 'Hard', 'name' => __('Testing & Debugging')],
    ['category' => 'Hard', 'name' => __('Responsive Web Design')],

    // Tools & Platforms
    ['category' => 'Tools', 'name' => 'VS Code'],
    ['category' => 'Tools', 'name' => 'Visual Studio'],
    ['category' => 'Tools', 'name' => 'Composer / NPM'],
    ['category' => 'Tools', 'name' => 'GitHub'],
    ['category' => 'Tools', 'name' => 'Linux / Bash'],
    ['category' => 'Tools', 'name' => 'Docker'],
    ['category' => 'Tools', 'name' => 'Figma'],
    ['category' => 'Tools', 'name' => 'Postman'],
    ['category' => 'Tools', 'name' => 'JetBrains'],

    // Soft
    ['category' => 'Soft', 'name' => __('Problem Solving')],
    ['category' => 'Soft', 'name' => __('Teamwork')],
    ['category' => 'Soft', 'name' => __('Communication')],
    ['category' => 'Soft', 'name' => __('Work under pressure')],
    ['category' => 'Soft', 'name' => __('Critical thinking')],

    // Personal
    ['category' => 'Personal', 'name' => __('Creativity')],
    ['category' => 'Personal', 'name' => __('Adaptability')],
    ['category' => 'Personal', 'name' => __('Attention to detail')],
    ['category' => 'Personal', 'name' => __('Self-motivated')],
    ['category' => 'Personal', 'name' => __('Quick learner')],
];

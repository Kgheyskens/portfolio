<?php

function glass_card_open($class = '') {
    echo '<div class="spotlight-card bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-lg rounded-xl sm:rounded-2xl border border-gray-200/60 dark:border-gray-700/60 ' . $class . '">';
}

function glass_card_close() {
    echo '</div>';
}

function skill_bar($name, $percentage) {
    ?>
    <div>
        <div class="flex justify-between mb-1">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?= e($name) ?></span>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?= e($percentage) ?>%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-600">
            <div class="bg-gradient-to-r from-brand-blue-500 to-brand-blue-400 h-2.5 rounded-full transition-all duration-1000"
                 style="width: <?= e($percentage) ?>%"></div>
        </div>
    </div>
    <?php
}

/**
 * Renders a skill as a styled badge.
 *
 * @param string $name The name of the skill.
 * @param string $category The category of the skill (e.g., 'Technical', 'Tools', 'Soft').
 */
function skill_badge($name, $category = 'default') {
    $colors = [
        'Technical' => 'bg-blue-200 text-blue-800 dark:bg-blue-500/30 dark:text-blue-100',
        'Hard'      => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'Tools'     => 'bg-green-200 text-green-800 dark:bg-green-500/30 dark:text-green-100',
        'Soft'      => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'Personal'  => 'bg-purple-200 text-purple-800 dark:bg-purple-500/30 dark:text-purple-100',
        'default'   => 'bg-gray-200 text-gray-800 dark:bg-gray-500/30 dark:text-gray-100',
    ];
    $colorClass = $colors[$category] ?? $colors['default'];
    ?>
    <span class="inline-block px-3 py-1 text-sm font-medium rounded-full <?= $colorClass ?>">
        <?= e($name) ?>
    </span>
    <?php
}

/**
 * Renders an item in a vertical timeline format.
 *
 * @param string $title The main title (e.g., job role, degree).
 * @param string $subtitle The secondary text (e.g., company, school).
 * @param string $years The time period.
 * @param array $details A list of details or responsibilities.
 */
function timeline_item($title, $subtitle, $years, $details = []) {
    ?>
    <div class="py-3">
        <p class="text-xs font-medium text-brand-blue-500 dark:text-brand-blue-300 mb-0.5"><?= e($years) ?></p>
        <h4 class="text-base font-bold text-gray-800 dark:text-white leading-snug"><?= e($title) ?></h4>
        <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><?= e($subtitle) ?></p>
        <?php if (!empty($details)): ?>
            <div class="mt-2 space-y-1">
                <?php foreach ($details as $detail): ?>
                    <p class="text-sm text-gray-600 dark:text-gray-200 leading-relaxed"><?= e($detail) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

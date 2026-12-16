<?php
session_start();

// Allowed locales
$allowedLocales = ['en', 'nl', 'fr', 'de'];

// Get locale from session, default to 'en'
$locale = $_SESSION['locale'] ?? 'en';
if (!in_array($locale, $allowedLocales)) {
    $locale = 'en';
}

// Load translations
$translationsFile = __DIR__ . '/../lang/' . $locale . '.json';
$translations = [];
if (file_exists($translationsFile)) {
    $translations = json_decode(file_get_contents($translationsFile), true) ?: [];
}

// Translation function
function __($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

// HTML escape helper
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Current page for nav highlighting
$currentPage = $currentPage ?? 'home';

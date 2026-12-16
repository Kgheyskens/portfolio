<?php
session_start();

$allowedLocales = ['en', 'nl', 'fr', 'de'];
$lang = $_GET['lang'] ?? 'en';

if (in_array($lang, $allowedLocales)) {
    $_SESSION['locale'] = $lang;
}

// Redirect back to the referring page, or home
$referer = $_SERVER['HTTP_REFERER'] ?? '/';
header('Location: ' . $referer);
exit;

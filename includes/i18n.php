<?php
// includes/i18n.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$allowed_langs = ['en', 'am', 'om'];

// Change language if requested
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Default to English
$current_lang = $_SESSION['lang'] ?? 'en';

// Load language dictionary
$lang_file = __DIR__ . "/lang/{$current_lang}.php";
$translations = [];
if (file_exists($lang_file)) {
    $translations = include $lang_file;
} else {
    $translations = include __DIR__ . '/lang/en.php';
}

/**
 * Translate a key into the current language
 */
function __(string $key): string {
    global $translations;
    return $translations[$key] ?? $key;
}

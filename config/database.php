<?php
/**
 * config.php — Global configuration.
 * Keep ALL environment-specific values here so deployment to another
 * WAMP/LAMP host is a one-file change. No business logic in this file.
 */

// ---- Database credentials (edit for your WAMP install) -------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');               // default WAMP MySQL password is empty
define('DB_NAME', 'bookstore');
define('DB_CHARSET', 'utf8mb4');

// ---- Application settings -----------------------------------------------
define('SITE_NAME',  'Online BookStore');
define('SITE_URL',   'http://localhost/bookstores'); // no trailing slash
define('UPLOAD_DIR', __DIR__ . '/uploads/books/');
define('UPLOAD_URL', SITE_URL . '/uploads/books/');

// Session lifetime in seconds (30 minutes inactivity timeout)
define('SESSION_TIMEOUT', 1800);

// Currency
define('CURRENCY_SYMBOL', '$');

// Error reporting — turn OFF display_errors in production
define('APP_DEBUG', true);
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Force UTC for consistent order timestamps
date_default_timezone_set('UTC');

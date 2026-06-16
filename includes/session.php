<?php
/**
 * session.php — Hardened session bootstrap.
 * Must be required at the TOP of every PHP entry-point (before output).
 *
 * Security measures:
 *  - HttpOnly + SameSite cookies (XSS / CSRF mitigation)
 *  - Strict mode (rejects uninitialised session IDs — fixation defence)
 *  - Inactivity timeout (SESSION_TIMEOUT)
 *  - Periodic session_regenerate_id() to limit hijack window
 */
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_name('BOOKSTORESID');
    session_start();
}

// --- Inactivity timeout --------------------------------------------------
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    // Expired: wipe and force re-login.
    $_SESSION = [];
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();

// --- Periodic regeneration (every 15 min) --------------------------------
if (!isset($_SESSION['created_at'])) {
    $_SESSION['created_at'] = time();
} elseif (time() - $_SESSION['created_at'] > 900) {
    session_regenerate_id(true);
    $_SESSION['created_at'] = time();
}

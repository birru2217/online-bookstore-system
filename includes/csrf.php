<?php
/**
 * csrf.php — Tiny CSRF helper.
 *
 *   csrf_field()             -> echoes <input> for forms
 *   csrf_token()             -> returns the token string
 *   csrf_check($posted)      -> bool, use hash_equals to prevent timing leaks
 *   csrf_require()           -> aborts request with 403 on mismatch (use in POST handlers)
 */
require_once __DIR__ . '/session.php';

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): void {
    echo '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_check(?string $posted): bool {
    return !empty($posted)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $posted);
}

function csrf_require(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (!csrf_check($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die('Invalid CSRF token. Please reload the page and try again.');
    }
}

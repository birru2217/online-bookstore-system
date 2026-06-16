<?php
/**
 * db.php — Single mysqli connection used throughout the app.
 * Using mysqli (procedural) keeps consistency with the procedural PHP
 * architecture of this project. Prepared statements are mandatory for
 * any query that touches user input — see helpers in functions.php.
 */
require_once __DIR__ . '/../config.php';

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    // Fail closed — never expose DB internals to the user.
    http_response_code(500);
    if (APP_DEBUG) {
        die('DB connection failed: ' . htmlspecialchars($mysqli->connect_error));
    }
    die('Service temporarily unavailable.');
}
$mysqli->set_charset(DB_CHARSET);

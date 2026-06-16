<?php
/**
 * functions.php — Reusable utility layer.
 * Sanitisation, validation, redirects, money/format helpers, flash messages.
 */
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

// ------------------------- OUTPUT ESCAPING -------------------------------
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ------------------------- REDIRECT --------------------------------------
function redirect(string $path): void {
    // Only allow same-site redirects to avoid open-redirect bugs.
    if (preg_match('#^https?://#i', $path)) {
        if (strpos($path, SITE_URL) !== 0) $path = SITE_URL;
    } else if ($path[0] !== '/') {
        $path = SITE_URL . '/' . $path;
    } else {
        $path = SITE_URL . $path;
    }
    header('Location: ' . $path);
    exit;
}

// ------------------------- VALIDATION ------------------------------------
function clean_string($v, int $max = 255): string {
    return mb_substr(trim((string)$v), 0, $max);
}

function valid_email(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function valid_int($v, int $min = 0, int $max = PHP_INT_MAX): bool {
    if (!is_numeric($v)) return false;
    $i = (int)$v;
    return $i >= $min && $i <= $max;
}

function valid_price($v): bool {
    return is_numeric($v) && (float)$v >= 0 && (float)$v <= 1000000;
}

// ------------------------- FLASH MESSAGES --------------------------------
function flash_set(string $type, string $msg): void {
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
}
function flash_render(): string {
    if (empty($_SESSION['_flash'])) return '';
    $out = '';
    foreach ($_SESSION['_flash'] as $f) {
        $out .= '<div class="flash flash-' . e($f['type']) . '">' . e($f['msg']) . '</div>';
    }
    $_SESSION['_flash'] = [];
    return $out;
}

// ------------------------- MONEY -----------------------------------------
function money(float $v): string {
    return CURRENCY_SYMBOL . number_format($v, 2);
}

// ------------------------- AUTH HELPERS ----------------------------------
function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function is_admin(): bool     { return !empty($_SESSION['admin_id']); }
function current_admin_id(): ?int   { return $_SESSION['admin_id'] ?? null; }
function current_admin_role(): string { return $_SESSION['admin_role'] ?? 'admin'; }
function is_super_admin(): bool { return is_admin() && current_admin_role() === 'super_admin'; }

function require_login(): void {
    if (!is_logged_in()) {
        flash_set('error', 'Please log in to continue.');
        redirect('/login.php');
    }
}
function require_admin(): void {
    if (!is_admin()) {
        flash_set('error', 'Admin access required.');
        redirect('/admin/login.php');
    }
}
function require_super_admin(): void {
    require_admin();
    if (!is_super_admin()) {
        flash_set('error', 'Super-admin access required.');
        redirect('/admin/index.php');
    }
}

// ------------------------- PAYWALL / OWNERSHIP ---------------------------
function user_owns_book(mysqli $db, int $userId, int $bookId): bool {
    if ($userId <= 0 || $bookId <= 0) return false;
    $stmt = $db->prepare('SELECT 1 FROM book_purchases WHERE user_id=? AND book_id=? LIMIT 1');
    $stmt->bind_param('ii', $userId, $bookId);
    $stmt->execute(); $stmt->store_result();
    $owns = $stmt->num_rows > 0;
    $stmt->close();
    return $owns;
}

function grant_book_ownership(mysqli $db, int $userId, int $bookId, ?int $orderId = null): void {
    $stmt = $db->prepare('INSERT IGNORE INTO book_purchases (user_id,book_id,order_id) VALUES (?,?,?)');
    $stmt->bind_param('iii', $userId, $bookId, $orderId);
    $stmt->execute(); $stmt->close();
}

// ------------------------- SETTINGS (key/value) --------------------------
function get_setting(mysqli $db, string $key, ?string $default = null): ?string {
    static $cache = [];
    if (array_key_exists($key, $cache)) return $cache[$key];
    $stmt = $db->prepare('SELECT v FROM settings WHERE k=? LIMIT 1');
    $stmt->bind_param('s', $key); $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc(); $stmt->close();
    return $cache[$key] = $r['v'] ?? $default;
}
function set_setting(mysqli $db, string $key, string $value): void {
    $stmt = $db->prepare('INSERT INTO settings (k,v) VALUES (?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
    $stmt->bind_param('ss', $key, $value);
    $stmt->execute(); $stmt->close();
}
function setting_enabled(mysqli $db, string $key, bool $default = false): bool {
    $v = get_setting($db, $key, $default ? '1' : '0');
    return $v === '1' || $v === 'true' || $v === 'on';
}

function get_settings_by_group(mysqli $db, string $group): array {
    $stmt = $db->prepare('SELECT k,v FROM settings WHERE `group`=? ORDER BY k');
    $stmt->bind_param('s', $group);
    $stmt->execute();
    $result = $stmt->get_result();
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[$row['k']] = $row['v'];
    }
    $stmt->close();
    return $settings;
}

function admin_audit_log(mysqli $db, int $adminId, string $event, string $details = '', ?int $userId = null): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $stmt = $db->prepare(
        'INSERT INTO activity_logs (admin_id,user_id,event,details,ip_address,user_agent,created_at) VALUES (?,?,?,?,?,?,NOW())'
    );
    $stmt->bind_param('iissss', $adminId, $userId, $event, $details, $ip, $agent);
    $stmt->execute();
    $stmt->close();
}

function require_admin_permission(string $permission): void {
    if (!is_super_admin()) {
        // additional RBAC rules can be enforced here in the future.
        flash_set('error', 'Permission denied.');
        redirect('/admin/index.php');
    }
}

function hash_api_key(string $value): string {
    return hash('sha256', $value, false);
}

// ------------------------- CART HELPERS ----------------------------------
function cart_count(mysqli $db): int {
    if (is_logged_in()) {
        $stmt = $db->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=?');
        $uid = current_user_id();
        $stmt->bind_param('i', $uid);
        $stmt->execute();
        $stmt->bind_result($n);
        $stmt->fetch();
        $stmt->close();
        return (int)$n;
    }
    if (empty($_SESSION['guest_cart'])) return 0;
    return array_sum($_SESSION['guest_cart']);
}

// ------------------------- PAGINATION ------------------------------------
function paginate(int $total, int $perPage, int $current): array {
    $pages = max(1, (int)ceil($total / $perPage));
    $current = max(1, min($pages, $current));
    return ['pages' => $pages, 'current' => $current, 'offset' => ($current - 1) * $perPage];
}

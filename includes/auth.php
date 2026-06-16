<?php
/**
 * auth.php — Registration, login, logout for users + admins.
 * Uses password_hash (BCRYPT default) and session_regenerate_id on login.
 */
require_once __DIR__ . '/functions.php';

function register_user(mysqli $db, string $name, string $email, string $password, string &$err = ''): bool {
    $name  = clean_string($name, 100);
    $email = clean_string(strtolower($email), 190);
    if ($name === '' || !valid_email($email) || strlen($password) < 8) {
        $err = 'Provide a name, valid email, and a password of at least 8 characters.';
        return false;
    }
    // Uniqueness check
    $stmt = $db->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) { $err = 'Email already registered.'; $stmt->close(); return false; }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (name,email,password_hash,created_at) VALUES (?,?,?,NOW())');
    $stmt->bind_param('sss', $name, $email, $hash);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function login_user(mysqli $db, string $email, string $password, string &$err = ''): bool {
    $email = clean_string(strtolower($email), 190);
    $stmt = $db->prepare('SELECT id,name,password_hash FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$res || !password_verify($password, $res['password_hash'])) {
        $err = 'Invalid credentials.';
        return false;
    }
    // Rotate session ID — critical defence against fixation.
    session_regenerate_id(true);
    $_SESSION['user_id']   = (int)$res['id'];
    $_SESSION['user_name'] = $res['name'];

    // Migrate guest cart into DB
    if (!empty($_SESSION['guest_cart'])) {
        foreach ($_SESSION['guest_cart'] as $bid => $qty) {
            cart_add_db($db, (int)$res['id'], (int)$bid, (int)$qty);
        }
        unset($_SESSION['guest_cart']);
    }
    return true;
}

function login_admin(mysqli $db, string $email, string $password, string &$err = ''): bool {
    $email = clean_string(strtolower($email), 190);
    $stmt = $db->prepare('SELECT id,name,password_hash,role FROM admins WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$res || !password_verify($password, $res['password_hash'])) {
        $err = 'Invalid admin credentials.';
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['admin_id']   = (int)$res['id'];
    $_SESSION['admin_name'] = $res['name'];
    $_SESSION['admin_role'] = $res['role'] ?? 'admin';
    return true;
}

/**
 * register_admin — create a new admin account.
 * Only callable by a super_admin (caller must enforce this).
 */
function register_admin(mysqli $db, string $name, string $email, string $password,
                        string $role, int $createdBy, string &$err = ''): bool {
    $name  = clean_string($name, 100);
    $email = clean_string(strtolower($email), 190);
    if (!in_array($role, ['super_admin','admin'], true)) $role = 'admin';
    if ($name === '' || !valid_email($email) || strlen($password) < 8) {
        $err = 'Provide a name, valid email, and a password of at least 8 characters.';
        return false;
    }
    $stmt = $db->prepare('SELECT id FROM admins WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) { $err = 'An admin with that email already exists.'; $stmt->close(); return false; }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO admins (name,email,password_hash,role,created_by,created_at) VALUES (?,?,?,?,?,NOW())');
    $stmt->bind_param('ssssi', $name, $email, $hash, $role, $createdBy);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function logout_all(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// Used by login_user to merge guest cart.
function cart_add_db(mysqli $db, int $userId, int $bookId, int $qty): void {
    $stmt = $db->prepare(
        'INSERT INTO cart (user_id,book_id,quantity,added_at) VALUES (?,?,?,NOW())
         ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)');
    $stmt->bind_param('iii', $userId, $bookId, $qty);
    $stmt->execute();
    $stmt->close();
}

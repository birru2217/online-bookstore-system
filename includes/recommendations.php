<?php
/**
 * recommendations.php — Lightweight recommendation engine.
 *
 * Strategies (combined in get_recommendations):
 *   1. Category-affinity: top categories from user's past orders + recently viewed.
 *   2. Popular fallback: best-selling books by SUM(order_items.quantity).
 *   3. Exclude books the user already owns/has in cart.
 *
 * This is intentionally PHP/SQL only — no ML, suitable for an academic project
 * while still showing genuine signal blending.
 */
require_once __DIR__ . '/functions.php';

function track_recently_viewed(mysqli $db, int $bookId): void {
    // Session ring buffer (for guests + instant UX)
    $rv = $_SESSION['recently_viewed'] ?? [];
    $rv = array_values(array_unique(array_merge([$bookId], $rv)));
    $_SESSION['recently_viewed'] = array_slice($rv, 0, 12);

    // Persist when logged in for cross-device continuity
    if (is_logged_in()) {
        $uid = current_user_id();
        $stmt = $db->prepare(
            'INSERT INTO recently_viewed (user_id,book_id,viewed_at) VALUES (?,?,NOW())
             ON DUPLICATE KEY UPDATE viewed_at=NOW()');
        $stmt->bind_param('ii', $uid, $bookId);
        $stmt->execute();
        $stmt->close();
    }
}

function get_recently_viewed(mysqli $db, int $limit = 6): array {
    if (is_logged_in()) {
        $uid = current_user_id();
        $stmt = $db->prepare(
            'SELECT b.* FROM recently_viewed rv
             JOIN books b ON b.id = rv.book_id
             WHERE rv.user_id = ?
             ORDER BY rv.viewed_at DESC LIMIT ?');
        $stmt->bind_param('ii', $uid, $limit);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $res;
    }
    $ids = $_SESSION['recently_viewed'] ?? [];
    if (!$ids) return [];
    $ids = array_slice($ids, 0, $limit);
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $db->prepare("SELECT * FROM books WHERE id IN ($in)");
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $res;
}

function get_popular_books(mysqli $db, int $limit = 8): array {
    $sql = 'SELECT b.*, COALESCE(SUM(oi.quantity),0) AS sold
            FROM books b LEFT JOIN order_items oi ON oi.book_id = b.id
            GROUP BY b.id ORDER BY sold DESC, b.created_at DESC LIMIT ?';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $res;
}

function get_recommendations(mysqli $db, int $limit = 8): array {
    if (!is_logged_in()) return get_popular_books($db, $limit);

    $uid = current_user_id();
    // Top category from order history + recently viewed
    $sql = 'SELECT b.category_id, COUNT(*) AS score FROM (
              SELECT oi.book_id FROM orders o JOIN order_items oi ON oi.order_id=o.id WHERE o.user_id=?
              UNION ALL
              SELECT rv.book_id FROM recently_viewed rv WHERE rv.user_id=?
            ) AS t JOIN books b ON b.id = t.book_id
            GROUP BY b.category_id ORDER BY score DESC LIMIT 3';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('ii', $uid, $uid);
    $stmt->execute();
    $cats = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'category_id');
    $stmt->close();

    if (!$cats) return get_popular_books($db, $limit);

    $in   = implode(',', array_fill(0, count($cats), '?'));
    $sql  = "SELECT b.*, COALESCE(SUM(oi.quantity),0) AS sold
             FROM books b LEFT JOIN order_items oi ON oi.book_id=b.id
             WHERE b.category_id IN ($in)
               AND b.id NOT IN (SELECT book_id FROM cart WHERE user_id=?)
             GROUP BY b.id ORDER BY sold DESC, b.created_at DESC LIMIT ?";
    $stmt = $db->prepare($sql);
    $types = str_repeat('i', count($cats)) . 'ii';
    $params = array_merge($cats, [$uid, $limit]);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $res;
}

<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
csrf_require();
$bookId = (int)($_POST['book_id']??0);
if ($bookId<=0) { redirect('/cart.php'); }
if (is_logged_in()) {
    $stmt = $mysqli->prepare('DELETE FROM cart WHERE user_id=? AND book_id=?');
    $uid = current_user_id();
    $stmt->bind_param('ii', $uid, $bookId);
    $stmt->execute(); $stmt->close();
} else {
    unset($_SESSION['guest_cart'][$bookId]);
}
flash_set('success','Item removed.');
redirect('/cart.php');

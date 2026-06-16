<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
csrf_require();
$bookId = (int)($_POST['book_id']??0);
$qty    = max(1,(int)($_POST['qty']??1));
if ($bookId<=0) { flash_set('error','Bad book.'); redirect('/cart.php'); }

if (is_logged_in()) {
    $stmt = $mysqli->prepare('UPDATE cart SET quantity=? WHERE user_id=? AND book_id=?');
    $uid = current_user_id();
    $stmt->bind_param('iii', $qty, $uid, $bookId);
    $stmt->execute(); $stmt->close();
} else {
    if (isset($_SESSION['guest_cart'][$bookId])) $_SESSION['guest_cart'][$bookId] = $qty;
}
flash_set('success','Cart updated.');
redirect('/cart.php');

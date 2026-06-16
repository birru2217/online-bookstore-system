<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
// Token in URL — accept GET because wishlist heart is a link, but still validate
if (!csrf_check($_GET['token']??null)) { http_response_code(403); die('Bad token'); }
$bookId = (int)($_GET['id']??0);
if ($bookId<=0) redirect('/index.php');
$uid = current_user_id();
$stmt = $mysqli->prepare('INSERT IGNORE INTO wishlist (user_id,book_id) VALUES (?,?)');
$stmt->bind_param('ii', $uid, $bookId);
$stmt->execute(); $stmt->close();
flash_set('success','Added to wishlist.');
redirect('/book.php?id=' . $bookId);

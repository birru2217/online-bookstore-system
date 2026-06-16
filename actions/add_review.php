<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
csrf_require();
$bookId = (int)($_POST['book_id']??0);
$rating = max(1,min(5,(int)($_POST['rating']??0)));
$body   = clean_string($_POST['body']??'', 1000);
if ($bookId<=0) redirect('/index.php');
$uid = current_user_id();
$stmt = $mysqli->prepare(
  'INSERT INTO reviews (user_id,book_id,rating,body) VALUES (?,?,?,?)
   ON DUPLICATE KEY UPDATE rating=VALUES(rating), body=VALUES(body)');
$stmt->bind_param('iiis', $uid, $bookId, $rating, $body);
$stmt->execute(); $stmt->close();
flash_set('success','Thanks for your review!');
redirect('/book.php?id=' . $bookId);

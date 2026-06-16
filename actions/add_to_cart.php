<?php
/** AJAX add-to-cart — returns JSON. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); echo json_encode(['ok'=>false,'error'=>'POST only']); exit; }
if (!csrf_check($_POST['csrf_token']??null)) { http_response_code(403); echo json_encode(['ok'=>false,'error'=>'Bad token']); exit; }

$bookId = (int)($_POST['book_id']??0);
$qty    = max(1,(int)($_POST['qty']??1));
if ($bookId<=0) { echo json_encode(['ok'=>false,'error'=>'Bad book']); exit; }

// Stock check
$stmt = $mysqli->prepare('SELECT stock FROM books WHERE id=?');
$stmt->bind_param('i',$bookId); $stmt->execute();
$stmt->bind_result($stock); $stmt->fetch(); $stmt->close();
if ($stock===null) { echo json_encode(['ok'=>false,'error'=>'Not found']); exit; }
if ($qty>$stock)   { echo json_encode(['ok'=>false,'error'=>'Not enough stock']); exit; }

if (is_logged_in()) {
    require_once __DIR__ . '/../includes/auth.php';
    cart_add_db($mysqli, current_user_id(), $bookId, $qty);
} else {
    $_SESSION['guest_cart'][$bookId] = ($_SESSION['guest_cart'][$bookId]??0) + $qty;
}
echo json_encode(['ok'=>true,'count'=>cart_count($mysqli)]);

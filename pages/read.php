<?php
/**
 * read.php — Streams a book PDF inline (browser viewer).
 * Requires login + a matching row in book_purchases (or paywall disabled).
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$id = isset($_GET['id']) && valid_int($_GET['id'],1) ? (int)$_GET['id'] : 0;
if (!$id) { http_response_code(404); die('Book not found'); }

$stmt = $mysqli->prepare('SELECT id,title,pdf_file FROM books WHERE id=? LIMIT 1');
$stmt->bind_param('i',$id); $stmt->execute();
$book = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$book) { http_response_code(404); die('Book not found'); }

$paywall = setting_enabled($mysqli, 'paywall_enabled', true);
$uid     = current_user_id();
if ($paywall && !is_admin() && !user_owns_book($mysqli, $uid, $id)) {
    flash_set('error', get_setting($mysqli,'paywall_message','Purchase this book to read or download.'));
    redirect('/book.php?id=' . $id);
}

// Resolve file
$file = null;
if (!empty($book['pdf_file']) && is_file(UPLOAD_DIR . $book['pdf_file'])) {
    $file = UPLOAD_DIR . $book['pdf_file'];
} elseif (is_file(UPLOAD_DIR . 'book_' . $id . '.pdf')) {
    $file = UPLOAD_DIR . 'book_' . $id . '.pdf';
}
if (!$file) { http_response_code(404); die('PDF not available'); }

$disposition = (isset($_GET['dl']) && $_GET['dl']==='1') ? 'attachment' : 'inline';
$safeName = preg_replace('/[^A-Za-z0-9._-]+/', '_', $book['title']) . '.pdf';

header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($file));
header('Content-Disposition: ' . $disposition . '; filename="' . $safeName . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=0, must-revalidate');
readfile($file);
exit;

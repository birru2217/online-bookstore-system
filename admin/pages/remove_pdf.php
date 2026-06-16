<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/books.php');
csrf_require();
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) { flash_set('error','Invalid book id.'); redirect('/admin/books.php'); }

// Look up stored filename in DB
$stmt = $mysqli->prepare('SELECT pdf_file FROM books WHERE id=? LIMIT 1');
$stmt->bind_param('i', $id); $stmt->execute();
$row = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (empty($row['pdf_file'])) { flash_set('error','No PDF recorded for this book.'); redirect('/admin/books.php'); }
$path = UPLOAD_DIR . $row['pdf_file'];
$ok = true;
if (is_file($path)) {
    $ok = unlink($path);
}
// Clear DB field regardless of file deletion success to keep consistent state
$stmt = $mysqli->prepare('UPDATE books SET pdf_file=NULL WHERE id=?');
$stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
if ($ok) flash_set('success','PDF removed.'); else flash_set('error','Could not remove PDF file, database cleared.');
redirect('/admin/books.php');

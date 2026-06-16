<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Wishlist';
$uid = current_user_id();

$stmt = $mysqli->prepare(
  'SELECT b.* FROM wishlist w JOIN books b ON b.id=w.book_id WHERE w.user_id=? ORDER BY w.added_at DESC');
$stmt->bind_param('i', $uid); $stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
require __DIR__ . '/../includes/header.php';
?>
<h1>Your wishlist</h1>
<?php if (!$books): ?><p>Empty. Add books from any product page.</p>
<?php else: ?>
<div class="grid">
  <?php foreach ($books as $b) include __DIR__ . '/../includes/_book_card.php'; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>

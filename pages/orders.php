<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Your Orders';
$uid = current_user_id();
$stmt = $mysqli->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');
$stmt->bind_param('i', $uid); $stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
require __DIR__ . '/../includes/header.php';
?>
<h1>Order history</h1>
<?php if (!$orders): ?>
  <p>No orders yet. <a href="catalog.php">Start shopping →</a></p>
<?php else: ?>
<table class="t">
  <thead><tr><th>#</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td>#<?= (int)$o['id'] ?></td>
      <td><?= e($o['created_at']) ?></td>
      <td><?= money((float)$o['total']) ?></td>
      <td><?= e($o['status']) ?></td>
      <td><a href="order_confirmation.php?id=<?= (int)$o['id'] ?>">View</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>

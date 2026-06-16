<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Order Confirmation';
$uid = current_user_id();
$id  = isset($_GET['id']) && valid_int($_GET['id'],1) ? (int)$_GET['id'] : 0;

$stmt = $mysqli->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');
$stmt->bind_param('ii', $id, $uid); $stmt->execute();
$order = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$order) { http_response_code(404); die('Order not found'); }

$stmt = $mysqli->prepare(
  'SELECT oi.*,b.title FROM order_items oi JOIN books b ON b.id=oi.book_id WHERE oi.order_id=?');
$stmt->bind_param('i', $id); $stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();

require __DIR__ . '/../includes/header.php';
?>
<h1>Thank you!</h1>
<p>Your order <strong>#<?= (int)$id ?></strong> is <strong><?= e($order['status']) ?></strong>.</p>
<table class="t">
  <thead><tr><th>Book</th><th>Qty</th><th>Unit</th><th>Subtotal</th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): ?>
    <tr>
      <td><?= e($it['title']) ?></td>
      <td><?= (int)$it['quantity'] ?></td>
      <td><?= money((float)$it['unit_price']) ?></td>
      <td><?= money((float)$it['unit_price']*(int)$it['quantity']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="3" style="text-align:right">Total</th><th><?= money((float)$order['total']) ?></th></tr></tfoot>
</table>
<p style="margin-top:1rem"><a class="btn" href="orders.php">View all orders</a> <a class="btn btn-secondary" href="catalog.php">Continue shopping</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>

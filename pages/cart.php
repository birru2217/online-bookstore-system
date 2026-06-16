<?php
/** Cart page — works for logged-in (DB) and guests (session). */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Your Cart';

// Build items array regardless of source
$items = []; $total = 0;
if (is_logged_in()) {
    $uid = current_user_id();
    $stmt = $mysqli->prepare(
      'SELECT c.book_id, c.quantity, b.title, b.author, b.price, b.stock, b.cover_image
       FROM cart c JOIN books b ON b.id=c.book_id WHERE c.user_id=?');
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} elseif (!empty($_SESSION['guest_cart'])) {
    $ids = array_keys($_SESSION['guest_cart']);
    $in  = implode(',', array_fill(0,count($ids),'?'));
    $stmt = $mysqli->prepare("SELECT id AS book_id,title,author,price,stock,cover_image FROM books WHERE id IN ($in)");
    $stmt->bind_param(str_repeat('i',count($ids)), ...$ids);
    $stmt->execute();
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
        $row['quantity'] = $_SESSION['guest_cart'][$row['book_id']] ?? 1;
        $items[] = $row;
    }
    $stmt->close();
}
foreach ($items as $it) $total += $it['price'] * $it['quantity'];

require __DIR__ . '/../includes/header.php';
?>
<h1>Your Cart</h1>
<?php if (!$items): ?>
  <p>Your cart is empty. <a href="catalog.php">Browse books →</a></p>
<?php else: ?>
<table class="t">
  <thead><tr><th>Book</th><th>Price</th><th style="width:130px">Qty</th><th>Subtotal</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($items as $it): ?>
    <tr>
      <td><a href="book.php?id=<?= (int)$it['book_id'] ?>"><?= e($it['title']) ?></a><br><small><?= e($it['author']) ?></small></td>
      <td><?= money((float)$it['price']) ?></td>
      <td>
        <form method="post" action="actions/update_cart.php" style="display:flex;gap:.25rem">
          <?php csrf_field(); ?>
          <input type="hidden" name="book_id" value="<?= (int)$it['book_id'] ?>">
          <input type="number" name="qty" value="<?= (int)$it['quantity'] ?>" min="1" max="<?= (int)$it['stock'] ?>" style="width:70px;padding:.3rem">
          <button class="btn btn-secondary" style="padding:.3rem .6rem">Update</button>
        </form>
      </td>
      <td><?= money((float)$it['price']*(int)$it['quantity']) ?></td>
      <td>
        <form method="post" action="actions/remove_cart.php" onsubmit="return confirm('Remove?')">
          <?php csrf_field(); ?>
          <input type="hidden" name="book_id" value="<?= (int)$it['book_id'] ?>">
          <button class="btn btn-danger" style="padding:.3rem .6rem">×</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
  <tfoot><tr><th colspan="3" style="text-align:right">Total</th><th colspan="2"><?= money($total) ?></th></tr></tfoot>
</table>
<p style="text-align:right;margin-top:1rem"><a class="btn" href="checkout.php">Proceed to Checkout →</a></p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>

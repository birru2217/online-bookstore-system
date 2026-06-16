<?php
/** Checkout — collects shipping, creates order in 'pending' status,
 *  then redirects to payment.php (simulated gateway). */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Checkout';
$uid = current_user_id();

// Load cart items
$stmt = $mysqli->prepare(
  'SELECT c.book_id,c.quantity,b.title,b.price,b.stock
   FROM cart c JOIN books b ON b.id=c.book_id WHERE c.user_id=?');
$stmt->bind_param('i', $uid); $stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
if (!$items) { flash_set('error','Cart is empty.'); redirect('/cart.php'); }
$total = 0; foreach ($items as $it) $total += $it['price']*$it['quantity'];

$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $name  = clean_string($_POST['name']??'',120);
    $addr  = clean_string($_POST['address']??'',255);
    $phone = clean_string($_POST['phone']??'',30);
    if ($name==''||$addr==''||$phone=='') { $err='All shipping fields are required.'; }
    else {
        // Stock recheck within transaction
        $mysqli->begin_transaction();
        try {
            foreach ($items as $it) {
                if ($it['quantity'] > $it['stock']) {
                    throw new Exception('Not enough stock for "' . $it['title'] . '".');
                }
            }
            $stmt = $mysqli->prepare(
              'INSERT INTO orders (user_id,total,status,shipping_name,shipping_addr,shipping_phone)
               VALUES (?,?,?,?,?,?)');
            $status = 'pending';
            $stmt->bind_param('idssss', $uid, $total, $status, $name, $addr, $phone);
            $stmt->execute();
            $orderId = $stmt->insert_id;
            $stmt->close();

            $ins = $mysqli->prepare(
              'INSERT INTO order_items (order_id,book_id,quantity,unit_price) VALUES (?,?,?,?)');
            $upd = $mysqli->prepare('UPDATE books SET stock=stock-? WHERE id=? AND stock>=?');
            foreach ($items as $it) {
                $ins->bind_param('iiid', $orderId, $it['book_id'], $it['quantity'], $it['price']);
                $ins->execute();
                $upd->bind_param('iii', $it['quantity'], $it['book_id'], $it['quantity']);
                $upd->execute();
                if ($upd->affected_rows === 0) throw new Exception('Stock changed for "' . $it['title'] . '".');
            }
            $ins->close(); $upd->close();

            // Empty cart
            $del = $mysqli->prepare('DELETE FROM cart WHERE user_id=?');
            $del->bind_param('i', $uid); $del->execute(); $del->close();

            $mysqli->commit();
            redirect('/payment.php?order=' . $orderId);
        } catch (Throwable $ex) {
            $mysqli->rollback();
            $err = $ex->getMessage();
        }
    }
}

// Prefill from profile
$stmt = $mysqli->prepare('SELECT name,phone,address FROM users WHERE id=?');
$stmt->bind_param('i', $uid); $stmt->execute();
$u = $stmt->get_result()->fetch_assoc(); $stmt->close();

require __DIR__ . '/../includes/header.php';
?>
<h1>Checkout</h1>
<?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem">
  <form class="form" data-validate method="post" style="margin:0;max-width:none">
    <h2 style="margin-top:0">Shipping details</h2>
    <?php csrf_field(); ?>
    <label>Full name <input type="text" name="name" required maxlength="120" value="<?= e($_POST['name']??$u['name']) ?>"></label>
    <label>Address <textarea name="address" rows="3" required maxlength="255"><?= e($_POST['address']??$u['address']) ?></textarea></label>
    <label>Phone <input type="text" name="phone" required maxlength="30" value="<?= e($_POST['phone']??$u['phone']) ?>"></label>
    <button class="btn btn-block" style="margin-top:1rem">Continue to Payment →</button>
  </form>
  <aside class="form" style="margin:0">
    <h3 style="margin-top:0">Order summary</h3>
    <?php foreach ($items as $it): ?>
      <div style="display:flex;justify-content:space-between;font-size:.92rem;margin:.25rem 0">
        <span><?= e($it['title']) ?> × <?= (int)$it['quantity'] ?></span>
        <span><?= money($it['price']*$it['quantity']) ?></span>
      </div>
    <?php endforeach; ?>
    <hr>
    <div style="display:flex;justify-content:space-between;font-weight:700">
      <span>Total</span><span><?= money($total) ?></span>
    </div>
  </aside>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * payment.php — SIMULATED gateway (no real card processing).
 * Validates Luhn algorithm, expiry, CVV; randomly succeeds (~90%).
 * Stores result in payments table + flips order status to 'paid' on success.
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Payment';

$orderId = isset($_GET['order']) && valid_int($_GET['order'],1) ? (int)$_GET['order'] : 0;
$uid = current_user_id();

$stmt = $mysqli->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');
$stmt->bind_param('ii', $orderId, $uid); $stmt->execute();
$order = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$order) { http_response_code(404); die('Order not found'); }
if ($order['status'] !== 'pending') { redirect('/order_confirmation.php?id=' . $orderId); }

$err = '';
function luhn(string $n): bool {
    $sum=0; $alt=false;
    for ($i=strlen($n)-1;$i>=0;$i--) {
        $d=(int)$n[$i];
        if ($alt){ $d*=2; if ($d>9) $d-=9; }
        $sum+=$d; $alt=!$alt;
    }
    return $sum%10===0;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $num = preg_replace('/\s+/','',$_POST['card_number']??'');
    $exp = $_POST['card_expiry']??'';
    $cvv = $_POST['card_cvv']??'';
    $name= clean_string($_POST['card_name']??'',120);

    if (!preg_match('/^\d{13,19}$/',$num) || !luhn($num)) $err='Invalid card number.';
    elseif (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/',$exp,$m)) $err='Invalid expiry (MM/YY).';
    elseif (!preg_match('/^\d{3,4}$/',$cvv)) $err='Invalid CVV.';
    elseif ($name==='') $err='Cardholder name required.';
    else {
        // Expiry check
        $expY = 2000 + (int)$m[2]; $expM = (int)$m[1];
        $expEnd = strtotime(sprintf('%04d-%02d-01 +1 month', $expY, $expM));
        if ($expEnd < time()) $err='Card expired.';
    }

    if (!$err) {
        $last4 = substr($num,-4);
        $ref   = strtoupper(bin2hex(random_bytes(8)));
        // Simulate gateway: 90% success
        $success = (random_int(1,10) !== 1);
        $status  = $success ? 'completed' : 'failed';

        $stmt = $mysqli->prepare(
          'INSERT INTO payments (order_id,amount,method,card_last4,status,transaction_ref)
           VALUES (?,?,?,?,?,?)');
        $method='card';
        $stmt->bind_param('idssss', $orderId, $order['total'], $method, $last4, $status, $ref);
        $stmt->execute(); $stmt->close();

        if ($success) {
            $upd = $mysqli->prepare("UPDATE orders SET status='paid' WHERE id=?");
            $upd->bind_param('i', $orderId); $upd->execute(); $upd->close();

            // Grant the user permanent ownership of every book in this order — unlocks read/download.
            $it = $mysqli->prepare('SELECT book_id FROM order_items WHERE order_id=?');
            $it->bind_param('i', $orderId); $it->execute();
            $res = $it->get_result();
            while ($row = $res->fetch_assoc()) {
                grant_book_ownership($mysqli, $uid, (int)$row['book_id'], $orderId);
            }
            $it->close();

            flash_set('success','Payment successful! Reference: ' . $ref);
            redirect('/order_confirmation.php?id=' . $orderId);
        } else {
            $err='Payment declined by simulated gateway. Please try again.';
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>
<form class="form" data-validate method="post">
  <h1>Payment</h1>
  <p>Order #<?= (int)$orderId ?> · Total <strong><?= money((float)$order['total']) ?></strong></p>
  <?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>
  <p style="background:#fff8e1;padding:.5rem;border-radius:6px;font-size:.85rem">
    <strong>Demo mode:</strong> no real card is charged. Try <code>4111 1111 1111 1111</code>, any future MM/YY, any 3-digit CVV.
  </p>
  <?php csrf_field(); ?>
  <label>Cardholder name <input type="text" name="card_name" required maxlength="120"></label>
  <label>Card number <input type="text" name="card_number" required inputmode="numeric" maxlength="23"></label>
  <div class="row">
    <label>Expiry (MM/YY) <input type="text" name="card_expiry" required placeholder="MM/YY" maxlength="5"></label>
    <label>CVV <input type="text" name="card_cvv" required inputmode="numeric" maxlength="4"></label>
  </div>
  <button class="btn btn-block" style="margin-top:1rem">Pay <?= money((float)$order['total']) ?></button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>

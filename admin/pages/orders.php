<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$pageTitle='Orders';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $id     = (int)($_POST['id']??0);
    $status = $_POST['status']??'';
    $allowed = ['pending','paid','shipped','delivered','cancelled'];
    if ($id>0 && in_array($status,$allowed,true)) {
        $stmt = $mysqli->prepare('UPDATE orders SET status=? WHERE id=?');
        $stmt->bind_param('si',$status,$id); $stmt->execute(); $stmt->close();
        flash_set('success','Order updated.');
    }
    redirect('/admin/orders.php');
}

$orders = $mysqli->query(
  'SELECT o.*,u.name AS user FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 200'
)->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/../../includes/admin_header.php';
?>
<h1>Orders</h1>
<table class="t">
  <thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Created</th><th>Update</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr id="o<?= (int)$o['id'] ?>">
      <td>#<?= (int)$o['id'] ?></td>
      <td><?= e($o['user']) ?></td>
      <td><?= money((float)$o['total']) ?></td>
      <td><?= e($o['status']) ?></td>
      <td><?= e($o['created_at']) ?></td>
      <td>
        <form method="post" style="display:flex;gap:.25rem">
          <?php csrf_field();?>
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
          <select name="status">
            <?php foreach (['pending','paid','shipped','delivered','cancelled'] as $s): ?>
              <option <?= $s===$o['status']?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn" style="padding:.3rem .6rem">Save</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../../includes/admin_footer.php';

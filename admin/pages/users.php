<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$pageTitle='Users';
$users = $mysqli->query('SELECT id,name,email,phone,created_at,
  (SELECT COUNT(*) FROM orders WHERE user_id=users.id) AS orders
  FROM users ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/../../includes/admin_header.php';
?>
<h1>Users</h1>
<table class="t">
  <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Joined</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= e($u['name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['phone']) ?></td>
      <td><?= (int)$u['orders'] ?></td>
      <td><?= e($u['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../../includes/admin_footer.php';

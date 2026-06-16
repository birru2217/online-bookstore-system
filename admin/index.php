<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle='Admin Dashboard';

$stats = [];
$stats['users']    = (int)$mysqli->query('SELECT COUNT(*) FROM users')->fetch_row()[0];
$stats['books']    = (int)$mysqli->query('SELECT COUNT(*) FROM books')->fetch_row()[0];
$stats['orders']   = (int)$mysqli->query('SELECT COUNT(*) FROM orders')->fetch_row()[0];
$stats['revenue']  = (float)$mysqli->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status IN ('paid','shipped','delivered')")->fetch_row()[0];

$recent = $mysqli->query('SELECT o.id,o.total,o.status,o.created_at,u.name AS user
                          FROM orders o JOIN users u ON u.id=o.user_id
                          ORDER BY o.created_at DESC LIMIT 10')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/includes/admin_header.php';
?>
<h1>Dashboard</h1>
<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
  <?php foreach (['Users'=>$stats['users'],'Books'=>$stats['books'],'Orders'=>$stats['orders'],'Revenue'=>money($stats['revenue'])] as $k=>$v): ?>
    <div class="card" style="padding:1rem;text-align:center">
      <div style="color:var(--muted);font-size:.85rem"><?= e($k) ?></div>
      <div style="font-size:1.7rem;font-weight:700;color:var(--primary)"><?= is_string($v)?e($v):$v ?></div>
    </div>
  <?php endforeach; ?>
</div>
<h2 style="margin-top:2rem">Recent orders</h2>
<table class="t">
  <thead><tr><th>#</th><th>User</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
  <tbody>
  <?php foreach ($recent as $r): ?>
    <tr>
      <td><a href="orders.php#o<?= (int)$r['id'] ?>">#<?= (int)$r['id'] ?></a></td>
      <td><?= e($r['user']) ?></td>
      <td><?= money((float)$r['total']) ?></td>
      <td><?= e($r['status']) ?></td>
      <td><?= e($r['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/includes/admin_footer.php';

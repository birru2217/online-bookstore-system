<?php
// admin_sidebar.php — admin navigation side panel.
?>
<aside class="admin-side"> 
  <a href="<?= e(SITE_URL) ?>/admin/index.php"><i class="ph ph-squares-four" style="font-size:1.2rem;"></i> Dashboard</a>
  <a href="<?= e(SITE_URL) ?>/admin/books.php"><i class="ph ph-books" style="font-size:1.2rem;"></i> Books</a>
  <a href="<?= e(SITE_URL) ?>/admin/categories.php"><i class="ph ph-folder" style="font-size:1.2rem;"></i> Categories</a>
  <a href="<?= e(SITE_URL) ?>/admin/orders.php"><i class="ph ph-shopping-cart" style="font-size:1.2rem;"></i> Orders</a>
  <a href="<?= e(SITE_URL) ?>/admin/users.php"><i class="ph ph-users" style="font-size:1.2rem;"></i> Users</a>
  <?php if (is_super_admin()): ?>
    <a href="<?= e(SITE_URL) ?>/admin/admins.php"><i class="ph ph-shield-check" style="font-size:1.2rem;"></i> Manage Admins</a>
    <a href="<?= e(SITE_URL) ?>/admin/settings.php"><i class="ph ph-gear" style="font-size:1.2rem;"></i> System Settings</a>
  <?php endif; ?>
</aside>

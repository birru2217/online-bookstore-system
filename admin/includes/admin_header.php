<?php
require_once __DIR__ . '/../../includes/functions.php';
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?></title>
<link rel="stylesheet" href="<?= e(SITE_URL) ?>/assets/css/style.css">
<script src="https://unpkg.com/@phosphor-icons/web"></script>
</head><body>
<header class="site-header"><div class="container nav">
  <a class="brand" href="<?= e(SITE_URL) ?>/admin/index.php">Admin · <?= e(SITE_NAME) ?></a>
  <nav class="nav-links">
    <a href="<?= e(SITE_URL) ?>/index.php"><i class="ph ph-globe" style="font-size:1.15rem;"></i> View site</a>
    <?php if (is_admin()): ?><a href="<?= e(SITE_URL) ?>/admin/logout.php"><i class="ph ph-sign-out" style="font-size:1.15rem;"></i> Logout</a><?php endif; ?>
    <button id="theme-toggle" class="btn btn-secondary" type="button" style="margin-left:1rem;">🌙</button>
  </nav>
</div></header>
<main class="container main">
<?= flash_render() ?>
<?php if (is_admin()): ?>
<div class="admin-wrap">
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
    <div style="margin-top:1rem;padding-top:.5rem;border-top:1px solid var(--border);font-size:.8rem;color:var(--muted)">
      Signed in as<br><strong><?= e($_SESSION['admin_name'] ?? '') ?></strong><br>
      <em><?= e(current_admin_role()) ?></em>
    </div>
  </aside>
  <section>
<?php endif; ?>

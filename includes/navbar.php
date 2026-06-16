<?php
// navbar.php — reusable top navigation markup.
if (!isset($_cart_count)) {
    if (isset($mysqli) && function_exists('cart_count')) {
        $_cart_count = cart_count($mysqli);
    } elseif (!empty($_SESSION['guest_cart']) && is_array($_SESSION['guest_cart'])) {
        $_cart_count = array_sum($_SESSION['guest_cart']);
    } else {
        $_cart_count = 0;
    }
}
?>
<nav class="nav-links">
  <a href="<?= e(SITE_URL) ?>/catalog.php"><i class="ph ph-books" style="font-size:1.15rem;"></i> <?= e(__('catalog')) ?></a>
  <a href="<?= e(SITE_URL) ?>/how_it_works.php"><i class="ph ph-info" style="font-size:1.15rem;"></i> <?= e(__('how_it_works')) ?></a>
  <a href="<?= e(SITE_URL) ?>/cart.php">
    <i class="ph ph-shopping-cart" style="font-size:1.15rem;"></i>
    <?= e(__('cart')) ?> <span id="cart-badge" class="badge"><?= (int)$_cart_count ?></span>
  </a>
  <?php if (is_logged_in()): ?>
    <a href="<?= e(SITE_URL) ?>/profile.php"><i class="ph ph-user" style="font-size:1.15rem;"></i> <?= e($_SESSION['user_name']) ?></a>
    <?php if (is_admin()): ?>
      <a href="<?= e(SITE_URL) ?>/admin/index.php" style="color:var(--accent);font-weight:600"><i class="ph-fill ph-shield-check" style="font-size:1.15rem;"></i> Admin Panel</a>
    <?php endif; ?>
    <a href="<?= e(SITE_URL) ?>/settings.php"><i class="ph ph-gear" style="font-size:1.15rem;"></i> <?= e(__('settings')) ?></a>
    <a href="<?= e(SITE_URL) ?>/orders.php"><i class="ph ph-package" style="font-size:1.15rem;"></i> <?= e(__('orders')) ?></a>
    <a href="<?= e(SITE_URL) ?>/wishlist.php"><i class="ph ph-heart" style="font-size:1.15rem;"></i> <?= e(__('wishlist')) ?></a>
    <a href="<?= e(SITE_URL) ?>/logout.php"><i class="ph ph-sign-out" style="font-size:1.15rem;"></i> <?= e(__('logout')) ?></a>
  <?php else: ?>
    <a href="<?= e(SITE_URL) ?>/login.php"><i class="ph ph-sign-in" style="font-size:1.15rem;"></i> <?= e(__('login')) ?></a>
    <a href="<?= e(SITE_URL) ?>/register.php"><i class="ph ph-user-plus" style="font-size:1.15rem;"></i> <?= e(__('register')) ?></a>
  <?php endif; ?>
  <a href="<?= e(SITE_URL) ?>/about.php"><i class="ph ph-info" style="font-size:1.15rem;"></i> About Us</a>
  <a href="<?= e(SITE_URL) ?>/contact.php"><i class="ph ph-phone" style="font-size:1.15rem;"></i> Contact</a>
  <form action="" method="get" style="display:inline-block;margin-left:0.5rem;">
    <?php foreach($_GET as $k => $v) if($k !== 'lang') echo '<input type="hidden" name="'.e($k).'" value="'.e($v).'">'; ?>
    <select name="lang" onchange="this.form.submit()" style="padding:0.3rem 0.5rem;border-radius:4px;border:1px solid var(--border);background:var(--surface);color:var(--ink);font-size:0.85rem;cursor:pointer;outline:none;">
      <option value="en" <?= $current_lang === 'en' ? 'selected' : '' ?>>EN</option>
      <option value="am" <?= $current_lang === 'am' ? 'selected' : '' ?>>አማርኛ</option>
      <option value="om" <?= $current_lang === 'om' ? 'selected' : '' ?>>Oromoo</option>
    </select>
  </form>
  <button id="theme-toggle" class="btn-secondary" style="padding:0.4rem;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-left:0.2rem;" type="button" title="Toggle theme">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
  </button>
</nav>

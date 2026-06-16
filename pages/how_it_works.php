<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'How it works';
require __DIR__ . '/../includes/header.php';
?>
<article class="form" style="max-width:900px">
  <h1>How it works</h1>
  <p>Browse the catalog, add books to your cart, and complete checkout via the Payments page. You can create an account to save orders and wishlist items. Admins manage inventory from the admin panel.</p>
  <h3>Reading & downloads</h3>
  <p>If a book has a PDF attached by the administrator, you'll see "Read online" and "Download PDF" buttons on the book detail page.</p>
  <h3>Security</h3>
  <p>Passwords are hashed and sessions are hardened. Always review configuration before deploying to production.</p>
</article>
<?php require __DIR__ . '/../includes/footer.php';

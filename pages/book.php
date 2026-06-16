<?php
/** Single book detail page + add-to-cart form + reviews. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/recommendations.php';
require_once __DIR__ . '/../includes/csrf.php';

$id = isset($_GET['id']) && valid_int($_GET['id'], 1) ? (int)$_GET['id'] : 0;
if (!$id) { http_response_code(404); die('Book not found'); }

$stmt = $mysqli->prepare('SELECT b.*, c.name AS category_name
                          FROM books b LEFT JOIN categories c ON c.id=b.category_id
                          WHERE b.id=? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$book) { http_response_code(404); die('Book not found'); }

track_recently_viewed($mysqli, $id);

// Reviews
$stmt = $mysqli->prepare('SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.book_id=? ORDER BY r.created_at DESC');
$stmt->bind_param('i', $id);
$stmt->execute();
$reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$avg = $reviews ? array_sum(array_column($reviews,'rating'))/count($reviews) : 0;

$pageTitle = $book['title'] . ' — ' . SITE_NAME;
require __DIR__ . '/../includes/header.php';
?>
<article class="detail">
  <div class="cover">
    <?php if (!empty($book['cover_image'])): ?>
      <img src="<?= e(UPLOAD_URL . $book['cover_image']) ?>" alt="<?= e($book['title']) ?>">
    <?php endif; ?>
  </div>
  <div>
    <h1 style="margin-top:0"><?= e($book['title']) ?></h1>
    <p style="color:var(--muted);margin:.25rem 0">by <?= e($book['author']) ?> · <?= e($book['category_name']) ?></p>
    <?php if ($reviews): ?>
      <p>★ <?= number_format($avg,1) ?> (<?= count($reviews) ?> reviews)</p>
    <?php endif; ?>
    <p style="font-size:1.5rem;color:var(--primary);font-weight:700"><?= money((float)$book['price']) ?></p>
    <p><?= nl2br(e($book['description'])) ?></p>
    <p style="color:<?= $book['stock']>0?'var(--success)':'var(--danger)' ?>">
      <?= $book['stock']>0 ? 'In stock (' . (int)$book['stock'] . ')' : 'Out of stock' ?>
    </p>

    <?php if ($book['stock'] > 0): ?>
    <form class="add-to-cart-form" action="<?= e(SITE_URL) ?>/actions/add_to_cart.php" method="post" style="display:flex;gap:.5rem;align-items:center">
      <?php csrf_field(); ?>
      <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
      <input type="number" name="qty" value="1" min="1" max="<?= (int)$book['stock'] ?>" style="width:80px;padding:.5rem">
      <button class="btn">Add to Cart</button>
      <?php if (is_logged_in()): ?>
        <a class="btn btn-secondary" href="<?= e(SITE_URL) ?>/actions/add_wishlist.php?id=<?= (int)$book['id'] ?>&token=<?= e(csrf_token()) ?>">♡ Wishlist</a>
      <?php endif; ?>
    </form>
    <?php endif; ?>
    <?php
      // PDF availability + paywall check. Files are served via read.php / download.php,
      // never directly from /uploads (see uploads/books/.htaccess).
      $has_pdf = (!empty($book['pdf_file']) && is_file(UPLOAD_DIR . $book['pdf_file']))
              || is_file(UPLOAD_DIR . 'book_' . (int)$book['id'] . '.pdf');
      $paywall_on = setting_enabled($mysqli, 'paywall_enabled', true);
      $owns       = is_logged_in() && user_owns_book($mysqli, current_user_id(), (int)$book['id']);
      $can_access = $has_pdf && (!$paywall_on || $owns || is_admin());
      if ($has_pdf):
    ?>
      <p style="margin-top:.75rem">
        <?php if ($can_access): ?>
          <a class="btn" href="<?= e(SITE_URL) ?>/read.php?id=<?= (int)$book['id'] ?>" target="_blank">Read online</a>
          <a class="btn btn-secondary" href="<?= e(SITE_URL) ?>/download.php?id=<?= (int)$book['id'] ?>">Download PDF</a>
        <?php else: ?>
          <span class="flash flash-error" style="display:inline-block;padding:.4rem .6rem">
            🔒 <?= e(get_setting($mysqli,'paywall_message','Purchase this book to read or download the PDF.')) ?>
          </span>
          <?php if (!is_logged_in()): ?>
            <a class="btn btn-secondary" href="<?= e(SITE_URL) ?>/login.php">Log in to purchase</a>
          <?php endif; ?>
        <?php endif; ?>
      </p>
    <?php endif; ?>
  </div>
</article>

<section style="margin-top:2rem">
  <h2>Reviews</h2>
  <?php if (!$reviews): ?><p>No reviews yet.</p><?php endif; ?>
  <?php foreach ($reviews as $r): ?>
    <div style="background:var(--surface);padding:1rem;border:1px solid var(--border);border-radius:var(--radius);margin-bottom:.6rem">
      <strong><?= e($r['name']) ?></strong> · ★ <?= (int)$r['rating'] ?>
      <small style="color:var(--muted)">· <?= e($r['created_at']) ?></small>
      <p style="margin:.4rem 0 0"><?= nl2br(e($r['body'])) ?></p>
    </div>
  <?php endforeach; ?>

  <?php if (is_logged_in()): ?>
  <form class="form" data-validate method="post" action="<?= e(SITE_URL) ?>/actions/add_review.php">
    <h3 style="margin-top:0">Leave a review</h3>
    <?php csrf_field(); ?>
    <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
    <label>Rating
      <select name="rating" required>
        <?php for ($i=5;$i>=1;$i--) echo "<option value=$i>$i</option>"; ?>
      </select>
    </label>
    <label>Your thoughts <textarea name="body" rows="3" maxlength="1000"></textarea></label>
    <button class="btn">Post review</button>
  </form>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

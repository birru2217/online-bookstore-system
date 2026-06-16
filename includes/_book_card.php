<?php /* Partial: render one book card. Expects $b array. */ ?>
<a class="card" href="<?= e(SITE_URL) ?>/book.php?id=<?= (int)$b['id'] ?>">
  <div class="cover">
    <?php if (!empty($b['cover_image'])): ?>
      <img src="<?= e(UPLOAD_URL . $b['cover_image']) ?>" alt="<?= e($b['title']) ?>">
    <?php endif; ?>
  </div>
  <div class="body">
    <div class="title"><?= e($b['title']) ?></div>
    <div class="author"><?= e($b['author']) ?></div>
    <div class="price"><?= money((float)$b['price']) ?></div>
  </div>
</a>

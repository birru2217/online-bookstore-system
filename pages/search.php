<?php
/** Search — FULLTEXT with LIKE fallback for short tokens. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Search — ' . SITE_NAME;

$q = clean_string($_GET['q'] ?? '', 100);
$books = [];
if ($q !== '') {
    if (strlen($q) >= 4) {
        // FULLTEXT in natural language mode + relevance score
        $stmt = $mysqli->prepare(
          'SELECT *, MATCH(title,author,description) AGAINST(? IN NATURAL LANGUAGE MODE) AS rel
           FROM books WHERE MATCH(title,author,description) AGAINST(? IN NATURAL LANGUAGE MODE)
           ORDER BY rel DESC LIMIT 50');
        $stmt->bind_param('ss', $q, $q);
    } else {
        $like = '%' . $q . '%';
        $stmt = $mysqli->prepare(
          'SELECT * FROM books WHERE title LIKE ? OR author LIKE ?
           ORDER BY title LIMIT 50');
        $stmt->bind_param('ss', $like, $like);
    }
    $stmt->execute();
    $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
require __DIR__ . '/../includes/header.php';
?>
<h1>Search results for &ldquo;<?= e($q) ?>&rdquo;</h1>
<?php if (!$books): ?>
  <p>No books matched your search.</p>
<?php else: ?>
  <div class="grid">
    <?php foreach ($books as $b) include __DIR__ . '/../includes/_book_card.php'; ?>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>

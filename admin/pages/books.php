<?php
/** Admin book list + delete. Create/edit handled by book_form.php */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$pageTitle='Manage Books';

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['_action']??'')==='delete') {
    csrf_require();
    $id = (int)($_POST['id']??0);
    if ($id>0) {
        $stmt = $mysqli->prepare('DELETE FROM books WHERE id=?');
        $stmt->bind_param('i',$id); $stmt->execute(); $stmt->close();
        flash_set('success','Book deleted.');
    }
    redirect('/admin/books.php');
}

$books = $mysqli->query('SELECT b.*,c.name AS cat FROM books b JOIN categories c ON c.id=b.category_id ORDER BY b.id DESC')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/../../includes/admin_header.php';
?>
<div style="display:flex;justify-content:space-between;align-items:center">
  <h1>Books</h1>
  <a class="btn" href="book_form.php">+ New book</a>
</div>
<table class="t">
  <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Stock</th><th>PDF</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($books as $b): ?>
    <tr>
      <td><?= (int)$b['id'] ?></td>
      <td><?= e($b['title']) ?></td>
      <td><?= e($b['author']) ?></td>
      <td><?= e($b['cat']) ?></td>
      <td><?= money((float)$b['price']) ?></td>
      <td><?= (int)$b['stock'] ?></td>
      <td>
        <?php if (!empty($b['pdf_file']) && is_file(UPLOAD_DIR . $b['pdf_file'])): ?>
          <?php $size = filesize(UPLOAD_DIR . $b['pdf_file']); $mtime = filemtime(UPLOAD_DIR . $b['pdf_file']); ?>
          <a class="btn" style="padding:.25rem .5rem" href="<?= e(SITE_URL) ?>/read.php?id=<?= (int)$b['id'] ?>" target="_blank">View</a>
          <small style="display:block;color:var(--muted);font-size:.8rem"><?= round($size/1024,1) ?> KB · <?= date('Y-m-d', $mtime) ?></small>
          <form method="post" action="remove_pdf.php" style="display:inline;margin-left:.3rem">
            <?php csrf_field(); ?>
            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
            <button class="btn btn-danger" style="padding:.2rem .45rem">Delete</button>
          </form>
        <?php else: ?>
          —
        <?php endif; ?>
      </td>
      <td style="display:flex;gap:.3rem">
        <a class="btn btn-secondary" style="padding:.25rem .5rem" href="book_form.php?id=<?= (int)$b['id'] ?>">Edit</a>
        <form method="post" onsubmit="return confirm('Delete?')" style="display:inline">
          <?php csrf_field(); ?>
          <input type="hidden" name="_action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button class="btn btn-danger" style="padding:.25rem .5rem">×</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../../includes/admin_footer.php';

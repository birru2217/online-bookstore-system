<?php
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();
$pageTitle='Categories';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    if (($_POST['_action']??'')==='add') {
        $name = clean_string($_POST['name']??'',80);
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i','-', $name));
        if ($name!=='') {
            $stmt = $mysqli->prepare('INSERT IGNORE INTO categories (name,slug) VALUES (?,?)');
            $stmt->bind_param('ss',$name,$slug); $stmt->execute(); $stmt->close();
            flash_set('success','Category added.');
        }
    } elseif (($_POST['_action']??'')==='delete') {
        $id=(int)($_POST['id']??0);
        if ($id>0) {
            $stmt=$mysqli->prepare('DELETE FROM categories WHERE id=?');
            $stmt->bind_param('i',$id); $stmt->execute(); $stmt->close();
            flash_set('success','Deleted (if no books referenced it).');
        }
    }
    redirect('/admin/categories.php');
}

$cats = $mysqli->query('SELECT c.*, (SELECT COUNT(*) FROM books WHERE category_id=c.id) AS n FROM categories c ORDER BY c.name')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/../../includes/admin_header.php';
?>
<h1>Categories</h1>
<form class="form" method="post" style="max-width:520px">
  <?php csrf_field();?>
  <input type="hidden" name="_action" value="add">
  <label>New category <input type="text" name="name" required maxlength="80"></label>
  <button class="btn">Add</button>
</form>
<table class="t">
  <thead><tr><th>Name</th><th>Slug</th><th>Books</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($cats as $c): ?>
    <tr>
      <td><?= e($c['name']) ?></td>
      <td><?= e($c['slug']) ?></td>
      <td><?= (int)$c['n'] ?></td>
      <td>
        <form method="post" onsubmit="return confirm('Delete?')">
          <?php csrf_field();?>
          <input type="hidden" name="_action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="btn btn-danger" style="padding:.25rem .5rem">×</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../../includes/admin_footer.php';

<?php
/** Admin create/edit book — handles cover upload safely. */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = ['id'=>0,'title'=>'','author'=>'','isbn'=>'','description'=>'','price'=>'','stock'=>0,'category_id'=>0,'subcategory_id'=>null,'cover_image'=>null,'pdf_file'=>null];
if ($id) {
    $stmt = $mysqli->prepare('SELECT * FROM books WHERE id=?');
    $stmt->bind_param('i',$id); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($row) $book = $row;
}
$pageTitle = $book['id'] ? 'Edit book' : 'New book';
$err='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $title  = clean_string($_POST['title']??'',200);
    $author = clean_string($_POST['author']??'',150);
    $isbn   = clean_string($_POST['isbn']??'',20);
    if ($isbn === '') $isbn = null;
    $desc   = clean_string($_POST['description']??'', 5000);
    $price  = (float)($_POST['price']??0);
    $stock  = max(0,(int)($_POST['stock']??0));
    $cat    = (int)($_POST['category_id']??0);
    $sub    = !empty($_POST['subcategory_id']) ? (int)$_POST['subcategory_id'] : null;

    if ($title===''||$author===''||!valid_price($price)||$cat<=0) {
        $err='Title, author, valid price and category are required.';
    } else {
        // Cover upload (optional)
        $coverName = $book['cover_image'];
        if (!empty($_FILES['cover']['name']) && $_FILES['cover']['error']===UPLOAD_ERR_OK) {
            $tmp  = $_FILES['cover']['tmp_name'];
            $info = getimagesize($tmp);
            if (!$info) { $err='Cover must be a valid image.'; }
            else {
                $extMap = [IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'];
                if (!isset($extMap[$info[2]])) { $err='Only JPG/PNG/WebP allowed.'; }
                else {
                    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
                    $coverName = bin2hex(random_bytes(8)) . '.' . $extMap[$info[2]];
                    move_uploaded_file($tmp, UPLOAD_DIR . $coverName);
                }
            }
        }

        if (!$err) {
            if ($book['id']) {
                $stmt = $mysqli->prepare('UPDATE books SET title=?,author=?,isbn=?,description=?,price=?,stock=?,category_id=?,subcategory_id=?,cover_image=? WHERE id=?');
                $stmt->bind_param('ssssdiiisi', $title,$author,$isbn,$desc,$price,$stock,$cat,$sub,$coverName,$book['id']);
            } else {
                $stmt = $mysqli->prepare('INSERT INTO books (title,author,isbn,description,price,stock,category_id,subcategory_id,cover_image) VALUES (?,?,?,?,?,?,?,?,?)');
                $stmt->bind_param('ssssdiiis', $title,$author,$isbn,$desc,$price,$stock,$cat,$sub,$coverName);
            }
            if ($stmt->execute()) {
              // Determine saved book id (new or existing)
              $savedId = $book['id'] ? $book['id'] : $mysqli->insert_id;
              // Handle PDF upload (optional) — store filename in DB
              if (!empty($_FILES['pdf']['name']) && $_FILES['pdf']['error']===UPLOAD_ERR_OK) {
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
                $tmpPdf = $_FILES['pdf']['tmp_name'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($tmpPdf);
                if ($mime === 'application/pdf') {
                  // remove old pdf if present
                  if (!empty($book['pdf_file']) && is_file(UPLOAD_DIR . $book['pdf_file'])) {
                    @unlink(UPLOAD_DIR . $book['pdf_file']);
                  }
                  $pdfName = 'pdf_' . bin2hex(random_bytes(8)) . '.pdf';
                  if (move_uploaded_file($tmpPdf, UPLOAD_DIR . $pdfName)) {
                    $up = $mysqli->prepare('UPDATE books SET pdf_file=? WHERE id=?');
                    $up->bind_param('si', $pdfName, $savedId);
                    $up->execute(); $up->close();
                    $book['pdf_file'] = $pdfName;
                  }
                } else {
                  flash_set('error', 'Uploaded file is not a valid PDF.');
                }
              }
              $stmt->close(); flash_set('success','Saved.'); redirect('/admin/books.php');
            }
            $err = $stmt->error; $stmt->close();
        }
    }
    // Repopulate
    $book = array_merge($book, compact('title','author','isbn','desc','price','stock','cat','sub'));
    $book['description'] = $desc; $book['category_id']=$cat; $book['subcategory_id']=$sub;
}

$cats = $mysqli->query('SELECT id,name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$subs = $mysqli->query('SELECT id,name,category_id FROM subcategories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/../../includes/admin_header.php';
?>
<form action="?id=<?= (int)$book['id'] ?>" class="form" data-validate method="post" enctype="multipart/form-data" style="max-width:720px">
  <h1><?= $book['id']?'Edit book':'New book' ?></h1>
  <?php if($err):?><div class="flash flash-error"><?= e($err)?></div><?php endif;?>
  <?php csrf_field();?>
  <label>Title <input type="text" name="title" required maxlength="200" value="<?= e($book['title']) ?>"></label>
  <label>Author <input type="text" name="author" required maxlength="150" value="<?= e($book['author']) ?>"></label>
  <div class="row">
    <label>ISBN <input type="text" name="isbn" maxlength="20" value="<?= e($book['isbn']) ?>"></label>
    <label>Price <input type="number" name="price" min="0" step="0.01" required value="<?= e($book['price']) ?>"></label>
  </div>
  <div class="row">
    <label>Stock <input type="number" name="stock" min="0" required value="<?= (int)$book['stock'] ?>"></label>
    <label>Category
      <select name="category_id" required>
        <option value="">— select —</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $book['category_id']==$c['id']?'selected':''?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
  <label>Subcategory
    <select name="subcategory_id">
      <option value="">—</option>
      <?php foreach ($subs as $s): ?>
        <option value="<?= (int)$s['id'] ?>" <?= $book['subcategory_id']==$s['id']?'selected':''?>><?= e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Description <textarea name="description" rows="5" maxlength="5000"><?= e($book['description']) ?></textarea></label>
  <label>Cover image <input type="file" name="cover" accept="image/*"></label>
  <label>Book PDF (optional) <input type="file" name="pdf" accept="application/pdf"></label>
  <?php if ($book['cover_image']): ?>
    <img src="<?= e(UPLOAD_URL . $book['cover_image']) ?>" style="max-width:140px;margin:.5rem 0">
  <?php endif; ?>
  <?php if (!empty($book['pdf_file']) && is_file(UPLOAD_DIR . $book['pdf_file'])): ?>
    <p style="margin:.5rem 0">Existing PDF: <a href="<?= e(SITE_URL) ?>/read.php?id=<?= (int)$book['id'] ?>" target="_blank">View</a>
    <button form="remove-pdf-form" class="btn btn-danger" style="padding:.25rem .5rem; margin-left:.5rem">Delete PDF</button>
    </p>
  <?php endif; ?>
  <button class="btn">Save</button>
  <a href="books.php" style="margin-left:.5rem">Cancel</a>
</form>

<?php if (!empty($book['pdf_file']) && is_file(UPLOAD_DIR . $book['pdf_file'])): ?>
<form id="remove-pdf-form" method="post" action="remove_pdf.php" style="display:none;">
  <?php csrf_field(); ?>
  <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
</form>
<?php endif; ?>
<?php require __DIR__ . '/../../includes/admin_footer.php';

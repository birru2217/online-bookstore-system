<?php
/** Catalog — filter by category, price range; paginate. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Catalog — ' . SITE_NAME;

$cat       = isset($_GET['cat']) && valid_int($_GET['cat'], 1) ? (int)$_GET['cat'] : 0;
$min       = isset($_GET['min']) && is_numeric($_GET['min']) ? (float)$_GET['min'] : 0;
$max       = isset($_GET['max']) && is_numeric($_GET['max']) ? (float)$_GET['max'] : 0;
$page      = isset($_GET['p']) && valid_int($_GET['p'], 1) ? (int)$_GET['p'] : 1;
$perPage   = 12;

// Build dynamic WHERE with bound params
$where = []; $params = []; $types = '';
if ($cat) { $where[] = 'category_id=?'; $params[] = $cat; $types .= 'i'; }
if ($min > 0) { $where[] = 'price>=?'; $params[] = $min; $types .= 'd'; }
if ($max > 0) { $where[] = 'price<=?'; $params[] = $max; $types .= 'd'; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Count
$stmt = $mysqli->prepare("SELECT COUNT(*) FROM books $whereSql");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute(); $stmt->bind_result($total); $stmt->fetch(); $stmt->close();

$pg = paginate((int)$total, $perPage, $page);

// Fetch page
$sql = "SELECT * FROM books $whereSql ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $mysqli->prepare($sql);
$pp = $perPage; $off = $pg['offset'];
$paramsP = array_merge($params, [$pp, $off]);
$typesP  = $types . 'ii';
$stmt->bind_param($typesP, ...$paramsP);
$stmt->execute();
$books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Categories
$cats = $mysqli->query('SELECT id,name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<h1>Catalog</h1>
<div class="catalog">
  <aside class="filters">
    <form method="get" action="catalog.php">
      <h3>Category</h3>
      <label><input type="radio" name="cat" value="" <?= !$cat?'checked':'' ?>> All</label>
      <?php foreach ($cats as $c): ?>
        <label><input type="radio" name="cat" value="<?= (int)$c['id'] ?>" <?= $cat===(int)$c['id']?'checked':'' ?>> <?= e($c['name']) ?></label>
      <?php endforeach; ?>
      <h3 style="margin-top:1rem">Price</h3>
      <label>Min <input type="number" name="min" min="0" step="0.01" value="<?= $min?:'' ?>"></label>
      <label>Max <input type="number" name="max" min="0" step="0.01" value="<?= $max?:'' ?>"></label>
      <button class="btn btn-block" style="margin-top:.75rem">Apply</button>
    </form>
  </aside>

  <section>
    <?php if (!$books): ?>
      <p>No books match your filters.</p>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($books as $b) include __DIR__ . '/../includes/_book_card.php'; ?>
      </div>
      <?php if ($pg['pages'] > 1):
        $q = $_GET; ?>
        <nav class="pagination">
          <?php for ($i=1; $i<=$pg['pages']; $i++):
            $q['p']=$i;
            $href = 'catalog.php?' . http_build_query($q); ?>
            <?php if ($i===$pg['current']): ?>
              <span class="active"><?= $i ?></span>
            <?php else: ?>
              <a href="<?= e($href) ?>"><?= $i ?></a>
            <?php endif; ?>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
/** Manage Admins — list, add, delete. Super-admin only. */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_super_admin();
$pageTitle = 'Manage Admins';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name  = $_POST['name']  ?? '';
        $email = $_POST['email'] ?? '';
        $pass  = $_POST['password'] ?? '';
        $role  = $_POST['role'] ?? 'admin';
        if (register_admin($mysqli, $name, $email, $pass, $role, current_admin_id(), $err)) {
            flash_set('success', 'Admin "' . htmlspecialchars($name) . '" added.');
            redirect('/admin/admins.php');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === current_admin_id()) {
            $err = 'You cannot delete your own account.';
        } elseif ($id > 0) {
            // Prevent removing the last super_admin
            $cnt = (int)$mysqli->query("SELECT COUNT(*) FROM admins WHERE role='super_admin'")->fetch_row()[0];
            $row = $mysqli->query("SELECT role FROM admins WHERE id=$id")->fetch_assoc();
            if ($row && $row['role'] === 'super_admin' && $cnt <= 1) {
                $err = 'Cannot remove the last super-admin.';
            } else {
                $stmt = $mysqli->prepare('DELETE FROM admins WHERE id=?');
                $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
                flash_set('success', 'Admin removed.');
                redirect('/admin/admins.php');
            }
        }
    } elseif ($action === 'role') {
        $id = (int)($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? 'admin';
        if (!in_array($role, ['super_admin','admin'], true)) $role = 'admin';
        if ($id === current_admin_id() && $role !== 'super_admin') {
            $err = 'You cannot demote yourself.';
        } else {
            $stmt = $mysqli->prepare('UPDATE admins SET role=? WHERE id=?');
            $stmt->bind_param('si', $role, $id); $stmt->execute(); $stmt->close();
            flash_set('success', 'Role updated.');
            redirect('/admin/admins.php');
        }
    }
}

$admins = $mysqli->query(
  'SELECT a.id,a.name,a.email,a.role,a.created_at,a.created_by,
          (SELECT name FROM admins a2 WHERE a2.id=a.created_by) AS created_by_name
   FROM admins a ORDER BY a.role DESC, a.created_at ASC'
)->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../../includes/admin_header.php';
?>
<h1>Manage Admins</h1>
<?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>

<section class="card" style="padding:1rem;margin-bottom:1.5rem">
  <h2 style="margin-top:0">Add new admin</h2>
  <form method="post" class="form" style="margin:0;max-width:none">
    <?php csrf_field(); ?>
    <input type="hidden" name="action" value="add">
    <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
      <label>Name <input type="text" name="name" required maxlength="100"></label>
      <label>Email <input type="email" name="email" required maxlength="190"></label>
    </div>
    <div class="row" style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
      <label>Password (min 8 chars) <input type="password" name="password" required minlength="8"></label>
      <label>Role
        <select name="role">
          <option value="admin">Admin</option>
          <option value="super_admin">Super Admin</option>
        </select>
      </label>
    </div>
    <button class="btn" style="margin-top:.75rem">Create admin</button>
  </form>
</section>

<h2>Existing admins</h2>
<table class="t">
  <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>By</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($admins as $a): ?>
    <tr>
      <td><?= (int)$a['id'] ?></td>
      <td><?= e($a['name']) ?><?php if ($a['id']===current_admin_id()): ?> <small>(you)</small><?php endif; ?></td>
      <td><?= e($a['email']) ?></td>
      <td>
        <form method="post" style="display:inline">
          <?php csrf_field(); ?>
          <input type="hidden" name="action" value="role">
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <select name="role" onchange="if(confirm('Change role?'))this.form.submit()">
            <option value="admin"       <?= $a['role']==='admin'?'selected':'' ?>>Admin</option>
            <option value="super_admin" <?= $a['role']==='super_admin'?'selected':'' ?>>Super Admin</option>
          </select>
        </form>
      </td>
      <td><?= e($a['created_at']) ?></td>
      <td><?= e($a['created_by_name'] ?? '—') ?></td>
      <td>
        <?php if ($a['id'] !== current_admin_id()): ?>
        <form method="post" style="display:inline" onsubmit="return confirm('Delete this admin?')">
          <?php csrf_field(); ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-secondary" style="padding:.25rem .6rem">Delete</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../../includes/admin_footer.php';

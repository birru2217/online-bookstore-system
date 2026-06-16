<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Your Profile';
$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $name    = clean_string($_POST['name']??'', 100);
    $phone   = clean_string($_POST['phone']??'', 30);
    $address = clean_string($_POST['address']??'', 255);
    $stmt = $mysqli->prepare('UPDATE users SET name=?, phone=?, address=? WHERE id=?');
    $stmt->bind_param('sssi', $name, $phone, $address, $uid);
    $stmt->execute(); $stmt->close();
    $_SESSION['user_name'] = $name;
    flash_set('success','Profile updated.');
    redirect('/profile.php');
}

$stmt = $mysqli->prepare('SELECT name,email,phone,address FROM users WHERE id=?');
$stmt->bind_param('i', $uid); $stmt->execute();
$u = $stmt->get_result()->fetch_assoc(); $stmt->close();
require __DIR__ . '/../includes/header.php';
?>
<form class="form" data-validate method="post">
  <h1>Your Profile</h1>
  <?php csrf_field(); ?>
  <label>Name <input type="text" name="name" required maxlength="100" value="<?= e($u['name']) ?>"></label>
  <label>Email <input type="email" value="<?= e($u['email']) ?>" disabled></label>
  <label>Phone <input type="text" name="phone" maxlength="30" value="<?= e($u['phone']) ?>"></label>
  <label>Shipping address <textarea name="address" rows="3" maxlength="255"><?= e($u['address']) ?></textarea></label>
  <button class="btn">Save</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>

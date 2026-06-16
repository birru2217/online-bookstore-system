<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Register'; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $ok = register_user($mysqli, $_POST['name']??'', $_POST['email']??'', $_POST['password']??'', $err);
    if ($ok) { flash_set('success','Account created — please log in.'); redirect('/login.php'); }
}
require __DIR__ . '/../includes/header.php';
?>
<form class="form" data-validate method="post" novalidate>
  <h1>Create account</h1>
  <?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>
  <?php csrf_field(); ?>
  <label>Name <input type="text" name="name" required maxlength="100" value="<?= e($_POST['name']??'') ?>"></label>
  <label>Email <input type="email" name="email" required maxlength="190" value="<?= e($_POST['email']??'') ?>"></label>
  <label>Password <input type="password" name="password" required data-min="8"></label>
  <label>Confirm Password <input type="password" name="password_confirm" required data-min="8"></label>
  <button class="btn btn-block" style="margin-top:1rem">Register</button>
  <p style="text-align:center;margin-top:.75rem">Have an account? <a href="login.php">Log in</a></p>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>

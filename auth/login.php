<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
if (is_admin()) redirect('/admin/index.php');
if (is_logged_in()) redirect('/index.php');
$pageTitle = 'Login'; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_require();
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if (login_admin($mysqli, $email, $password, $err)) {
        redirect('/admin/index.php');
    }
    if (login_user($mysqli, $email, $password, $err)) {
        flash_set('success','Welcome back!');
        redirect('/index.php');
    }
    if ($err === 'Invalid admin credentials.') {
        $err = 'Invalid credentials.';
    }
}
require __DIR__ . '/../includes/header.php';
?>
<form class="form" data-validate method="post" novalidate>
  <h1>Login</h1>
  <?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>
  <?php csrf_field(); ?>
  <label>Email <input type="email" name="email" required maxlength="190" value="<?= e($_POST['email']??'') ?>"></label>
  <label>Password <input type="password" name="password" required></label>
  <button class="btn btn-block" style="margin-top:1rem">Login</button>
  <p style="text-align:center;margin-top:.75rem">New here? <a href="register.php">Create account</a></p>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>

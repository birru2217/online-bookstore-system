<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();
$pageTitle = 'Settings';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    // Distinguish between profile update and password change
    if (isset($_POST['change_password'])) {
        $cur = $_POST['current_password'] ?? '';
        $n1  = $_POST['new_password'] ?? '';
        $n2  = $_POST['new_password_confirm'] ?? '';
        if (strlen($n1) < 8) { $err = 'New password must be at least 8 characters.'; }
        elseif ($n1 !== $n2) { $err = 'New passwords do not match.'; }
        else {
            $stmt = $mysqli->prepare('SELECT password_hash FROM users WHERE id=? LIMIT 1');
            $uid = current_user_id(); $stmt->bind_param('i', $uid); $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc(); $stmt->close();
            if (!$row || !password_verify($cur, $row['password_hash'])) { $err = 'Current password is incorrect.'; }
            else {
                $hash = password_hash($n1, PASSWORD_DEFAULT);
                $stmt = $mysqli->prepare('UPDATE users SET password_hash=? WHERE id=?');
                $stmt->bind_param('si', $hash, $uid);
                if ($stmt->execute()) { $stmt->close(); flash_set('success','Password changed.'); redirect('/settings.php'); }
                $err = 'Could not change password.'; $stmt->close();
            }
        }
    } else {
        $name = clean_string($_POST['name'] ?? '', 100);
        $email = clean_string(strtolower($_POST['email'] ?? ''), 190);
        if ($name === '' || !valid_email($email)) {
            $err = 'Provide a valid name and email.';
        } else {
            $stmt = $mysqli->prepare('UPDATE users SET name=?, email=? WHERE id=?');
            $uid = current_user_id();
            $stmt->bind_param('ssi', $name, $email, $uid);
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name;
                flash_set('success', 'Profile updated.');
                redirect('/settings.php');
            } else {
                $err = 'Could not update profile.';
            }
            $stmt->close();
        }
    }
}

// Load current user
$stmt = $mysqli->prepare('SELECT name,email FROM users WHERE id=? LIMIT 1');
$uid = current_user_id();
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
require __DIR__ . '/../includes/header.php';
?>
<form class="form" data-validate method="post">
  <h1>Settings</h1>
  <?php if ($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>
  <?php csrf_field(); ?>
  <label>Name <input type="text" name="name" required maxlength="100" value="<?= e($res['name'] ?? '') ?>"></label>
  <label>Email <input type="email" name="email" required maxlength="190" value="<?= e($res['email'] ?? '') ?>"></label>
  <button class="btn">Save</button>
</form>
<form class="form" data-validate method="post" style="max-width:520px;margin-top:1rem">
    <h2 style="margin-top:0">Change password</h2>
    <?php csrf_field(); ?>
    <label>Current password <input type="password" name="current_password" required></label>
    <label>New password <input type="password" name="new_password" data-min="8" required></label>
    <label>Confirm new password <input type="password" name="new_password_confirm" required></label>
    <button class="btn" name="change_password" type="submit">Change password</button>
</form>
<?php require __DIR__ . '/../includes/footer.php';

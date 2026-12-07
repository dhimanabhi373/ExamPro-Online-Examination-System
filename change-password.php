<?php
require_once __DIR__ . '/config/functions.php';
$user = require_login(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $old=$_POST['old_password']??''; $new=$_POST['new_password']??'';
 $s=$pdo->prepare('SELECT password FROM users WHERE id=?'); $s->execute([$user['id']]); $hash=$s->fetchColumn();
 if (!password_verify($old,$hash)) $error='Current password is incorrect.';
 elseif (strlen($new)<8) $error='New password must contain at least 8 characters.';
 else { $s=$pdo->prepare('UPDATE users SET password=? WHERE id=?'); $s->execute([password_hash($new,PASSWORD_DEFAULT),$user['id']]); set_flash('Password updated.'); redirect($user['role']==='admin'?'admin/dashboard.php':'student/dashboard.php'); }
}
page_header('Change password'); ?>
<div class="auth card"><h1>Change password</h1><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Current password</label><input type="password" name="old_password" required><label>New password</label><input type="password" name="new_password" minlength="8" required><button class="btn full">Update password</button></form></div>
<?php page_footer(); ?>

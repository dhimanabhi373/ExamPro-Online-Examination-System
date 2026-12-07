<?php
require_once __DIR__ . '/config/functions.php';
if (current_user()) redirect(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf();
 $email = trim($_POST['email'] ?? '');
 $password = $_POST['password'] ?? '';
 $stmt = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=?');
 $stmt->execute([$email]); $u = $stmt->fetch();
 if ($u && password_verify($password, $u['password'])) {
  session_regenerate_id(true);
  unset($u['password']); $_SESSION['user'] = $u;
  redirect($u['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
 }
 $error = 'Invalid email address or password.';
}
page_header('Login');
?>
<div class="auth card"><h1>Welcome back</h1><p class="muted">Sign in to continue to your examination portal.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Email address</label><input type="email" name="email" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn full">Sign in</button></form><p class="muted">New student? <a href="<?= BASE_URL ?>/register.php">Create an account</a></p></div>
<?php page_footer(); ?>

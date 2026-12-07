<?php
require_once __DIR__ . '/config/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf();
 $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? ''));
 $password = $_POST['password'] ?? '';
 if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) $error = 'Enter a name, valid email and password of at least 8 characters.';
 else {
  try {
   $stmt = $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'student')");
   $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
   set_flash('Registration successful. Please sign in.'); redirect('login.php');
  } catch (PDOException $ex) { $error = 'That email address is already registered.'; }
 }
}
page_header('Student registration');
?>
<div class="auth card"><h1>Create student account</h1><p class="muted">Register to access available examinations.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Full name</label><input name="name" maxlength="100" required>
<label>Email address</label><input type="email" name="email" required>
<label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required>
<button class="btn full">Register</button></form></div>
<?php page_footer(); ?>

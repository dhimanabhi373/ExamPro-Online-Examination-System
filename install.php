<?php
require_once __DIR__ . '/config/config.php';
$schema = file_get_contents(__DIR__ . '/database/schema.sql');
try {
    $pdo->exec($schema);
    $email = 'admin@example.com';
    $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if (!$check->fetch()) {
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $stmt->execute(['System Administrator', $email, password_hash('Admin@123', PASSWORD_DEFAULT), 'admin']);
    }
    echo '<h2>Installation completed successfully.</h2><p>Admin login: admin@example.com</p><p>Temporary password: Admin@123</p><p><b>Change this password immediately and delete install.php.</b></p><p><a href="login.php">Go to login</a></p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Installation failed. Check that database online_exam exists and config is correct. Details: ' . htmlspecialchars($e->getMessage());
}

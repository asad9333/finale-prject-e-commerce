<?php
require 'includes/db.php';

$email = 'admin@shop.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("DELETE FROM admins WHERE email = ?");
$stmt->execute([$email]);

$stmt = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES ('Super Admin', ?, ?)");
$stmt->execute([$email, $password]);

echo "✅ Done! Login: admin@shop.com / admin123";
?>
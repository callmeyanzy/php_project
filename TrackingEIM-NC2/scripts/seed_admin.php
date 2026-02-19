<?php
// scripts/seed_admin.php
// Run this script once (via browser or CLI) to create a default admin user.
// Safety: only run this script if a file named `.enable_install` exists in project root
$enableFile = __DIR__ . '/../.enable_install';
if (!file_exists($enableFile)) {
    exit('Seeder disabled. To enable, create an empty file named .enable_install in the project root.');
}

require_once __DIR__ . '/../config/database.php';

// CHANGE THESE BEFORE RUNNING IN PRODUCTION
$adminName = 'Administrator';
$adminEmail = 'admin@example.com';
$adminPassword = 'admin123'; // change after first login

$pdo = Database::getConnection();

// check if user exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute([':email' => $adminEmail]);
$exists = $stmt->fetch();

if ($exists) {
    echo "Admin user already exists: {$adminEmail}";
    exit;
}

$hashed = password_hash($adminPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
$stmt->execute([
    ':name' => $adminName,
    ':email' => $adminEmail,
    ':password' => $hashed,
    ':role' => 'admin'
]);

echo "Admin user created: {$adminEmail} (password: {$adminPassword})\n";
echo "Please delete .enable_install and this script after use for security.";

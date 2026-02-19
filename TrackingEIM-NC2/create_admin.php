<?php
// Quick script to create admin user with correct password hash
require_once __DIR__ . '/config/database.php';

$name = 'Administrator';
$email = 'admin@example.com';
$password = 'admin123';
$role = 'admin';

$hashed = password_hash($password, PASSWORD_DEFAULT);

$pdo = Database::getConnection();
$stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
$result = $stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':password' => $hashed,
    ':role' => $role
]);

if ($result) {
    echo "SUCCESS: Admin user created!\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "\nYou can now login at: http://localhost:8000/\n";
} else {
    echo "ERROR: Could not create admin user.\n";
    print_r($stmt->errorInfo());
}
?>

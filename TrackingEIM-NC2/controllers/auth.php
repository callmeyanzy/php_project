<?php
// controllers/auth.php - simple dispatcher for auth actions
require_once __DIR__ . '/../bootstrap.php';

$action = $_GET['action'] ?? '';
if ($action === 'logout') {
    AuthController::logout();
}

// default: redirect to login
header('Location: login.php');
exit;

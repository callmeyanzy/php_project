<?php
require_once __DIR__ . '/config/database.php';
session_start();

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/models/Student.php';

$user = $_SESSION['user'];
$totalStudents = Student::getTotalStudents();

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/dashboard.php';
require __DIR__ . '/views/layouts/footer.php';

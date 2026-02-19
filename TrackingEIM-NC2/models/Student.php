<?php
// models/Student.php
require_once __DIR__ . '/../config/database.php';

class Student
{
    public static function getTotalStudents(): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT COUNT(*) as cnt FROM students');
        $row = $stmt->fetch();
        return (int)$row['cnt'];
    }
}

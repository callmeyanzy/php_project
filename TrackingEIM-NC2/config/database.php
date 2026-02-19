<?php
// config/database.php
// Simple PDO database connector. Edit credentials below.

class Database {
    private static $host = '127.0.0.1';
    private static $db   = 'eim_progress_db';
    private static $user = 'root';
    private static $pass = '';
    private static $charset = 'utf8mb4';
    private static $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=" . self::$charset;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            self::$pdo = new PDO($dsn, self::$user, self::$pass, $options);
            return self::$pdo;
        } catch (PDOException $e) {
            // In production, log this instead of echoing
            exit('Database connection failed: ' . $e->getMessage());
        }
    }
}

// Usage: $pdo = Database::getConnection();

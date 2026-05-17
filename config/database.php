<?php
/**
 * Database Configuration
 * Library Management System - BCS-651
 */

class Database {
    private static ?PDO $instance = null;

    private static string $host;
    private static string $dbname;
    private static string $username;
    private static string $password;
    private static string $charset = 'utf8mb4';

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            self::loadConfig();
            self::$instance = self::createConnection();
        }
        return self::$instance;
    }

    private static function loadConfig(): void {
        self::$host     = $_ENV['DB_HOST']     ?? 'localhost';
        self::$dbname   = $_ENV['DB_NAME']     ?? 'library_db';
        self::$username = $_ENV['DB_USER']     ?? 'root';
        self::$password = $_ENV['DB_PASSWORD'] ?? '';
    }

    private static function createConnection(): PDO {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            self::$host,
            self::$dbname,
            self::$charset
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            return new PDO($dsn, self::$username, self::$password, $options);
        } catch (PDOException $e) {
            // Log error without exposing credentials
            error_log('DB Connection failed: ' . $e->getMessage());
            throw new RuntimeException('Database connection failed. Please try again later.');
        }
    }

    // Prevent instantiation and cloning
    private function __construct() {}
    private function __clone() {}
}

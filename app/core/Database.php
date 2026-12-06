<?php
class Database {
    private static $pdo;
    static function get() {
        if (!self::$pdo) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            if (defined('PDO::MYSQL_ATTR_SSL_CA') && DB_SSL_CA && is_file(DB_SSL_CA)) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
                if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
            }
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            self::$pdo->exec('ALTER TABLE products MODIFY image LONGTEXT NULL');
            self::$pdo->exec("CREATE TABLE IF NOT EXISTS suppliers (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                contact VARCHAR(120) NULL,
                phone VARCHAR(40) NULL,
                email VARCHAR(160) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB");
            self::ensureAdmin(self::$pdo);
        }
        return self::$pdo;
    }
    private static function ensureAdmin($pdo) {
        $username = getenv('ADMIN_USERNAME') ?: '';
        $password = getenv('ADMIN_PASSWORD') ?: '';
        if ($username === '' || $password === '') return;
        $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count === 0) {
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
        }
    }
}

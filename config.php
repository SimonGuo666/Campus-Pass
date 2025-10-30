<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name'); // 请替换为您的数据库名称
define('DB_USER', 'your_database_user'); // 请替换为您的数据库用户名
define('DB_PASS', 'your_database_password'); // 请替换为您的数据库密码
define('DB_CHARSET', 'utf8');

// 超级管理员密码，请替换为您的实际密码
define('SUPERADMIN_PASSWORD', 'your_superadmin_password');

class Database {
    private static $instance = null;
    private $pdo;
    private $error;

    private function __construct() {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            die("Database connection failed: " . $this->error);
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Shanghai');
?>

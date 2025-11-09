<?php
// server/api/Database.php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host = 'localhost';         // ganti kalau DB di device lain
        $db   = 'concertflow';   // nama database kamu
        $user = 'root';
        $pass = '';
        $charset = 'utf8';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $opts = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        );

        try {
            $this->pdo = new PDO($dsn, $user, $pass, $opts);
        } catch (PDOException $e) {
            // Jangan expose password di production
            http_response_code(500);
            echo json_encode(['status'=>'error','code'=>500,'message'=>'DB connection failed']);
            exit;
        }
    }

    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }
}

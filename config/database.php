<?php
class Database {
    private $host = 'localhost';
    private $db   = 'grantmatch';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';
    public $pdo;
    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            $this->pdo = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('Database connection failed: '.htmlspecialchars($e->getMessage()));
        }
    }
}
function db(){ static $d=null; if(!$d){$d=new Database();} return $d->pdo; }

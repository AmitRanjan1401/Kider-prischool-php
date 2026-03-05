<?php
require_once 'config.php';

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // ✅ AAPKA EXACT CONNECTION CODE
        $this->connection = mysqli_connect(
            DB_HOST,     // 127.0.0.1
            DB_USER,     // root
            DB_PASS,     // (blank)
            DB_NAME,     // kider_preschool
            DB_PORT      // 3307 ⚡ IMPORTANT
        );
        
        // Check connection
        if (!$this->connection) {
            die("Database Connection Failed: " . mysqli_connect_error());
        }
        
        // Set charset
        mysqli_set_charset($this->connection, "utf8mb4");
    }
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql) {
        $result = mysqli_query($this->connection, $sql);
        if (!$result) {
            die("Query Error: " . mysqli_error($this->connection));
        }
        return $result;
    }
    
    public function escape($string) {
        return mysqli_real_escape_string($this->connection, $string);
    }
    
    public function lastInsertId() {
        return mysqli_insert_id($this->connection);
    }
    
    public function affectedRows() {
        return mysqli_affected_rows($this->connection);
    }
    
    public function close() {
        mysqli_close($this->connection);
    }
}

// ✅ HELPER FUNCTION - Direct connection do
function db() {
    return Database::getInstance()->getConnection();
}
?>
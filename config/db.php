<?php
class Database {
    private $host = 'localhost';
    // private $db_name = 'inventory_stock_tracking_system';
    // private $username = 'root';
    // private $password = '';
    
    private $db_name = 'np02cs4a240020';
    private $username = 'np02cs4a240020';
    private $password = '4aj0TinMda';
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // No explicit port in DSN; uses MySQL default for the host
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch(PDOException $exception) {
            // Log the detailed error, but show a generic message
            error_log("PDO Connection Error: " . $exception->getMessage());
            throw $exception;
        }
        return $this->conn;
    }
}
?>
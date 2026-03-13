<?php

namespace Config;
class Database {
    private $conn;
    private $host = "localhost";
    private $user = "root";
    private $pass = "rootroot";
    private $db   = "php_crud";
    public function __construct() {
    $this->conn = new \mysqli($this->host, $this->user, $this->pass, $this->db);
    if ($this->conn->connect_error) {
        die("Connection Failed: " . $this->conn->connect_error);
    }
}
    public function getConnection() {
        return $this->conn;
    }
}

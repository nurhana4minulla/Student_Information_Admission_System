<?php

class Database {
    private $host = "127.0.0.1";
    private $username = "root";
    private $password = "";
    private $dbname = "admission"; 

    protected $conn;

    public function connect() {
        $this->conn = null;

        // 1. Detect if we are on a Live Server (Hostinger/cPanel)
        // Adjust these values once you create the database on Hostinger
        if ($_SERVER['SERVER_NAME'] !== 'localhost' && $_SERVER['SERVER_NAME'] !== '127.0.0.1') {
            $this->host = "localhost"; // Usually 'localhost' even on live servers
            $this->username = "u123456789_admin"; // REPLACE with Hostinger Database Username
            $this->password = "YourStrongPassword123!"; // REPLACE with Hostinger Database Password
            $this->dbname = "u123456789_admission"; // REPLACE with Hostinger Database Name
        }

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->dbname, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Optional: cleaner arrays
        } catch(PDOException $e) {
            // On live site, don't show specific DB errors to users (Security)
            if ($_SERVER['SERVER_NAME'] === 'localhost') {
                echo "Connection Error: " . $e->getMessage();
            } else {
                echo "System Error: Unable to connect to database. Please try again later.";
            }
        }

        return $this->conn;
    }
}


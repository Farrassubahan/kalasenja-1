<?php
class Database
{
    // private $host = "localhost";   // Ganti dengan host database Anda
    // private $username = "root";    // Ganti dengan username database Anda
    // private $password = "";        // Ganti dengan password database Anda jika ada
    // private $dbname = "kalasenja_db";  // Ganti dengan nama database Anda
    // private $conn;

    private $host = "db.starshipcloud.my.id";
    private $port = 32190;
    private $dbname = "db_b09f3cae";
    private $username = "usr_b09f3cae";
    private $password = "cm1PlSX7DFgyUzhdpdTy9YwC";
    private $conn;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        // Membuat koneksi
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        // Mengecek koneksi
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function closeConnection()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Contoh penggunaan
$db = new Database();
$conn = $db->getConnection();

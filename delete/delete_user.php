<?php
require_once('../models/Auth.php');
include('../php/config.php');

session_start();
class UserHandler
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Method untuk menghapus pengguna berdasarkan ID
    public function deleteUser($userId)
    {
        $sql = "DELETE FROM tbl_m_user WHERE id_tmu = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new Exception("Error deleting user: " . $stmt->error);
        }
    }
}

// Cek apakah admin sudah login dan memiliki hak akses
checkAdminRole();

// Cek apakah ada ID yang diterima via POST
if (isset($_POST['delete_id'])) {
    $userId = $_POST['delete_id'];

    try {
        // Menggunakan UserHandler untuk menghapus pengguna
        $userHandler = new UserHandler($conn);
        if ($userHandler->deleteUser($userId)) {
            echo 'success'; // Kirim respons sukses
        }
    } catch (Exception $e) {
        echo 'error'; // Kirim respons error
    }
}

$conn->close();
?>

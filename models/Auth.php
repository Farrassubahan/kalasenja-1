<?php

class Auth {
    private $role;

    public function __construct($role) {
        $this->role = $role;
        $this->checkRole();
    }

    // Fungsi untuk memeriksa apakah role valid
    private function checkRole() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $this->role) {
            header('Location: ../fungsi/login.php'); // Arahkan ke login jika role tidak valid
            exit;
        }
    }
}

// Fungsi untuk memeriksa role admin
function checkAdminRole() {
    new Auth('admin'); // Periksa apakah role adalah admin
}

// Fungsi untuk memeriksa role kasir
function checkCashierRole() {
    new Auth('cashier'); // Periksa apakah role adalah cashier
}
?>

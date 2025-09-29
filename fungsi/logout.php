<?php
class LogoutHandler {
    public function __construct() {
        // Pastikan session sudah dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function logout($redirect = true, $responseForAjax = false) {
        // Hapus semua data session
        session_unset();

        // Hancurkan session
        session_destroy();

        // Berikan respons untuk AJAX atau lakukan redirect
        if ($responseForAjax) {
            echo 'Logout berhasil';
        } elseif ($redirect) {
            header('Location: login.php');
            exit();
        }
    }
}

// Contoh penggunaan
$logoutHandler = new LogoutHandler();

// Logout dengan redirect ke halaman login
// $logoutHandler->logout();

// Logout dengan respons untuk AJAX
// $logoutHandler->logout(false, true);

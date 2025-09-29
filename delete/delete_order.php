<?php
session_start();
require_once('../models/Auth.php');
require_once('../models/Cart.php'); // Mengimpor Cart class

// Cek peran user menggunakan Auth class
checkCashierRole();

// Membuat objek Cart untuk mengelola keranjang
$cart = new Cart($conn);

// Menginisialisasi keranjang jika belum ada
$cart->initializeCart();

// Pastikan ada index yang diterima
if (isset($_POST['index'])) {
    $index = $_POST['index'];

    // Cek apakah keranjang kosong
    if ($cart->isCartEmpty()) {
        echo "Keranjang kosong.";
    } else {
        // Hapus item dari keranjang
        if ($cart->deleteItem($index)) {
            // Dapatkan role untuk menentukan halaman redirect
            $role = isset($_SESSION['role']) ? $_SESSION['role'] : null;

            if ($role == 'cashier') {
                // Redirect untuk cashier
                header('Location: ../add/add_order.php');
            } else {
                // Redirect untuk role lainnya
                header('Location: ../index.php');
            }
            exit();
        } else {
            echo "Item tidak ditemukan dalam keranjang.";
        }
    }
} else {
    echo "Tidak ada item yang dipilih untuk dihapus.";
}
?>

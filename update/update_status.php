<?php
session_start();
// Pastikan koneksi ke database sudah ada
require_once('../php/config.php');
require_once('../models/StatusOrder.php');

// Pastikan ID dan metode request valid
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_tmo'])) {
    $id_tmo = $_POST['id_tmo'];

    // URL sebelumnya untuk redirect
    $redirectUrl = $_SERVER['HTTP_REFERER']; // URL halaman sebelumnya

    // Membuat objek StatusOrder
    $statusOrder = new StatusOrder($conn, $id_tmo, $redirectUrl);

    // Coba update status
    $statusOrder->updateStatus();
} else {
    echo "Invalid request.";
}
?>

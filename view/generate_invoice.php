<?php
require('../vendor/fpdf/fpdf.php'); // Pastikan path FPDF sesuai dengan lokasi di server Anda
session_start();
include('../php/config.php');
require_once('../models/Auth.php');

checkCashierRole();

// Pastikan ID order ada di URL
if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
} else {
    echo "Order ID is missing.";
    exit;
}

// Query untuk mengambil data order
$sql = "SELECT o.id_tmo, u.name_tmu, o.dateOrder_tmo, o.customerName_tmo, o.totalOrder_tmo, o.statusOrder_tmo, pm.paymentMethod_tmpm, o.typeOrder_tmo
        FROM tbl_m_order o
        JOIN tbl_m_user u ON o.id_tmu = u.id_tmu
        JOIN tbl_m_paymentmethod pm ON o.id_tmpm = pm.id_tmpm
        WHERE o.id_tmo = '$order_id'";

$result = $conn->query($sql);
$order = $result->fetch_assoc();

// Jika data order tidak ditemukan
if (!$order) {
    echo "Order details not found.";
    exit;
}

// Query untuk mengambil item yang dipesan
$sql_items = "SELECT t.id_tto, m.menu_tmm, t.quantity_tto, t.subTotal_tto
              FROM tbl_t_order t
              JOIN tbl_m_menu m ON t.id_tmm = m.id_tmm
              WHERE t.id_tmo = '$order_id'";

$items_result = $conn->query($sql_items);

// Inisialisasi total amount
$totalAmount = 0;

// Membuat instance FPDF dengan ukuran kertas kustom (80mm x 200mm)
$pdf = new FPDF('P', 'mm', array(80, 200)); // 80mm x 200mm untuk struk
$pdf->AddPage();

// Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Kala Senja Coffee', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Unnamed Road, Sirnabaya, Telukjambe Timur', 0, 1, 'C');
$pdf->Cell(0, 6, 'West Java 41361', 0, 1, 'C');
$pdf->Ln(5);

// Informasi order
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, "Nama Kasir: {$order['name_tmu']}", 0, 1);
$pdf->Cell(0, 6, "Nama Customer: {$order['customerName_tmo']}", 0, 1);
$pdf->Cell(0, 6, "Tanggal: " . date('d-m-Y', strtotime($order['dateOrder_tmo'])), 0, 1);
$pdf->Cell(0, 6, "Metode Pembayaran: {$order['paymentMethod_tmpm']}", 0, 1);
$pdf->Cell(0, 6, "Tipe Order: {$order['typeOrder_tmo']}", 0, 1);
$pdf->Ln(5);

// Daftar item yang dipesan
$pdf->SetFont('Arial', '', 9);
$no = 1;
while ($item = $items_result->fetch_assoc()) {
    $subtotal = $item['subTotal_tto'];
    $totalAmount += $subtotal;

    // Menampilkan menu, quantity dan subtotal
    $pdf->Cell(0, 6, "{$no}. {$item['menu_tmm']} x {$item['quantity_tto']}  Rp " . number_format($subtotal, 2, ',', '.'), 0, 1);
    $no++;
}

// Total
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 6, 'Total: Rp ' . number_format($totalAmount, 2, ',', '.'), 0, 1, 'R');
$pdf->Ln(5);

// Footer
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 6, 'Terima kasih atas kunjungan Anda!', 0, 1, 'C');

// Output PDF
$pdf->Output();
?>

<?php
require '../vendor/autoload.php'; // Path ke autoload jika menggunakan Composer

use Dompdf\Dompdf;

// Include file konfigurasi database
include('../php/config.php');

// Query untuk mendapatkan metode pembayaran
$queryPaymentMethods = "SELECT DISTINCT paymentMethod_tmpm FROM tbl_m_paymentmethod";
$paymentMethodsResult = $conn->query($queryPaymentMethods);

$paymentMethods = [];
if ($paymentMethodsResult->num_rows > 0) {
    while ($row = $paymentMethodsResult->fetch_assoc()) {
        $paymentMethods[] = $row['paymentMethod_tmpm'];
    }
}

// Query untuk data menu paling laris
$queryBestSeller = "
    SELECT m.menu_tmm, SUM(t.quantity_tto) AS total_quantity
    FROM tbl_m_menu m
    JOIN tbl_t_order t ON m.id_tmm = t.id_tmm
    GROUP BY m.id_tmm
    ORDER BY total_quantity DESC
    LIMIT 5";
$bestSellerResult = $conn->query($queryBestSeller);

// Query untuk menu kurang laris
$queryLeastSold = "
    SELECT m.menu_tmm, COALESCE(SUM(t.quantity_tto), 0) AS total_quantity
    FROM tbl_m_menu m
    LEFT JOIN tbl_t_order t ON m.id_tmm = t.id_tmm
    GROUP BY m.id_tmm
    ORDER BY total_quantity ASC
    LIMIT 5";
$leastSoldResult = $conn->query($queryLeastSold);

// Query untuk transaksi
$queryTransactions = "
    SELECT m.menu_tmm, m.price_tmm, SUM(t.quantity_tto) AS total_quantity, 
           SUM(t.quantity_tto * m.price_tmm) AS total_price
    FROM tbl_t_order t
    JOIN tbl_m_menu m ON t.id_tmm = m.id_tmm
    GROUP BY m.id_tmm";
$transactionsResult = $conn->query($queryTransactions);

// Query untuk total pendapatan penjualan
$queryRevenue = "
    SELECT SUM(o.totalOrder_tmo) AS total_penjualan, COUNT(o.id_tmo) AS total_jumlah_penjualan
    FROM tbl_m_order o
    WHERE o.statusOrder_tmo = 'Close'";
$revenueResult = $conn->query($queryRevenue);
$rowRevenue = $revenueResult->fetch_assoc();
$totalPenjualan = $rowRevenue['total_penjualan'] ?? 0;
$totalJumlahPenjualan = $rowRevenue['total_jumlah_penjualan'] ?? 0;

// Mulai konten HTML untuk PDF
$html = '<h1>Laporan Menu dan Transaksi</h1>';

// Menu Paling Laris
$html .= '<h2>Menu Paling Laris</h2>';
$html .= '<table border="1" style="width:100%; border-collapse:collapse; margin-bottom: 20px;">
<thead>
    <tr>
        <th>Nama Menu</th>
        <th>Total Terjual</th>
    </tr>
</thead>
<tbody>';
if ($bestSellerResult->num_rows > 0) {
    while ($row = $bestSellerResult->fetch_assoc()) {
        $html .= "<tr>
            <td>{$row['menu_tmm']}</td>
            <td>{$row['total_quantity']}</td>
        </tr>";
    }
} else {
    $html .= '<tr><td colspan="2">Tidak ada data</td></tr>';
}
$html .= '</tbody></table>';

// Menu Kurang Laris
$html .= '<h2>Menu Kurang Laris</h2>';
$html .= '<table border="1" style="width:100%; border-collapse:collapse; margin-bottom: 20px;">
<thead>
    <tr>
        <th>Nama Menu</th>
        <th>Total Terjual</th>
    </tr>
</thead>
<tbody>';
if ($leastSoldResult->num_rows > 0) {
    while ($row = $leastSoldResult->fetch_assoc()) {
        $html .= "<tr>
            <td>{$row['menu_tmm']}</td>
            <td>{$row['total_quantity']}</td>
        </tr>";
    }
} else {
    $html .= '<tr><td colspan="2">Tidak ada data</td></tr>';
}
$html .= '</tbody></table>';

// Detail Transaksi Menu
$html .= '<h2>Detail Transaksi Menu</h2>';
$html .= '<table border="1" style="width:100%; border-collapse:collapse; margin-bottom: 20px;">
<thead>
    <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>Harga Satuan</th>
        <th>Quantity</th>
        <th>Subtotal</th>
    </tr>
</thead>
<tbody>';
$totalHargaKeseluruhan = 0;
$totalQuantity = 0;
$no = 1;

if ($transactionsResult->num_rows > 0) {
    while ($row = $transactionsResult->fetch_assoc()) {
        $html .= "<tr>
            <td>{$no}</td>
            <td>{$row['menu_tmm']}</td>
            <td>Rp " . number_format($row['price_tmm'], 0, ',', '.') . "</td>
            <td>{$row['total_quantity']}</td>
            <td>Rp " . number_format($row['total_price'], 0, ',', '.') . "</td>
        </tr>";
        $totalQuantity += $row['total_quantity'];
        $totalHargaKeseluruhan += $row['total_price'];
        $no++;
    }
} else {
    $html .= '<tr><td colspan="5">Tidak ada data transaksi</td></tr>';
}

$html .= '</tbody>
<tfoot>
    <tr>
        <td colspan="3" style="font-weight:bold;">Total</td>
        <td>' . $totalQuantity . '</td>
        <td>Rp ' . number_format($totalHargaKeseluruhan, 0, ',', '.') . '</td>
    </tr>
</tfoot>
</table>';

// Dompet (Metode Pembayaran)
$html .= '<h2>Dompet (Metode Pembayaran)</h2>';
$html .= '<table border="1" style="width:100%; border-collapse:collapse; margin-bottom: 20px;">
<thead>
    <tr>
        <th>Metode Pembayaran</th>
        <th>Total Transaksi</th>
    </tr>
</thead>
<tbody>';

if (!empty($paymentMethods)) {
    foreach ($paymentMethods as $method) {
        // Query untuk mendapatkan total transaksi berdasarkan metode pembayaran
        $query = "
            SELECT SUM(o.totalOrder_tmo) AS total_transaksi 
            FROM tbl_m_order o
            JOIN tbl_m_paymentmethod p ON o.id_tmpm = p.id_tmpm
            WHERE o.statusOrder_tmo = 'Close' AND p.paymentMethod_tmpm = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $method);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $totalNominal = $row['total_transaksi'] ?? 0;

        $html .= "<tr>
            <td>{$method}</td>
            <td>Rp " . number_format($totalNominal, 0, ',', '.') . "</td>
        </tr>";
    }
} else {
    $html .= '<tr><td colspan="2">Tidak ada metode pembayaran yang tersedia.</td></tr>';
}

$html .= '</tbody></table>';

// Menambahkan Total Pendapatan Penjualan di bawah
$html .= '<div class="revenue" style="display: flex; flex-direction: column; align-items: center; margin-top: 20px;">
    <h2 style="font-size: 15px;">Total Pendapatan Penjualan</h2>
    <p style="font-size: 14px;"><strong>Total Penjualan:</strong> Rp ' . number_format($totalPenjualan, 2, ',', '.') . '</p>
</div>';

// Inisialisasi Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// (Opsional) Atur ukuran kertas dan orientasi
$dompdf->setPaper('A4', 'portrait');

// Render PDF
$dompdf->render();

// Unduh PDF otomatis
$dompdf->stream("laporan_menu_dan_dompet.pdf", ["Attachment" => true]);

$conn->close();
?>

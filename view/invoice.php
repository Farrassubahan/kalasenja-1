<?php
session_start();
include('../php/config.php');
require_once('../models/Auth.php');

checkCashierRole();

// Get the order ID from the URL
if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
} else {
    echo "Order ID is missing.";
    exit;
}

// Query to fetch the main order details
$sql = "SELECT o.id_tmo, u.name_tmu, o.dateOrder_tmo, o.customerName_tmo, o.totalOrder_tmo, o.statusOrder_tmo, pm.paymentMethod_tmpm, o.typeOrder_tmo, o.id_tmpm
        FROM tbl_m_order o
        JOIN tbl_m_user u ON o.id_tmu = u.id_tmu
        JOIN tbl_m_paymentmethod pm ON o.id_tmpm = pm.id_tmpm
        WHERE o.id_tmo = '$order_id'";

$result = $conn->query($sql);
$order = $result->fetch_assoc();

// If order details are not found, exit
if (!$order) {
    echo "Order details not found.";
    exit;
}

// Query to fetch the ordered items
$sql_items = "SELECT t.id_tto, m.menu_tmm, t.quantity_tto, t.subTotal_tto, t.note_tto
              FROM tbl_t_order t
              JOIN tbl_m_menu m ON t.id_tmm = m.id_tmm
              WHERE t.id_tmo = '$order_id'";

$items_result = $conn->query($sql_items);

// Initialize total amount
$totalAmount = 0;

// Process form submission for updating order details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['statusOrder_tmo'];

    // Update the order details
    $update_sql = "UPDATE tbl_m_order
                   SET statusOrder_tmo = '$new_status'
                   WHERE id_tmo = '$order_id'";

    if ($conn->query($update_sql) === TRUE) {
        // Refresh the order data after update
        $order = $conn->query($sql)->fetch_assoc();
        header('Location: ../cashier/cashier_kelola_order.php');
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch all payment methods for the dropdown
$sql_payment_methods = "SELECT id_tmpm, paymentMethod_tmpm FROM tbl_m_paymentmethod";
$payment_methods_result = $conn->query($sql_payment_methods);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - <?= $order['customerName_tmo'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }
        .receipt-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .receipt-header {
            text-align: center;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .receipt-header h2 {
            margin: 0;
        }
        .receipt-details {
            margin-top: 10px;
            font-size: 14px;
            border-top: 2px solid #ddd;
            padding-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        table th, table td {
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f1f1f1;
        }
        .total-row {
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
        .footer p {
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="receipt-container">
        <div class="receipt-header">
            <h2>Kala Senja Coffee</h2>
        </div>

        <p><strong>Nama Customer:</strong> <?= $order['customerName_tmo'] ?></p>
        <p><strong>Nama Kasir:</strong> <?= $order['name_tmu'] ?></p>
        <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($order['dateOrder_tmo'])) ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= $order['paymentMethod_tmpm'] ?></p>
        <p><strong>Tipe Order:</strong> <?= $order['typeOrder_tmo'] ?></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if ($items_result->num_rows > 0) {
                        $no = 1;
                        while ($item = $items_result->fetch_assoc()) {
                            $subtotal = $item['subTotal_tto'];
                            $totalAmount += $subtotal; // Add to total
                            echo "<tr>
                                    <td>" . $no++ . "</td>
                                    <td>" . $item['menu_tmm'] . "</td>
                                    <td>" . $item['quantity_tto'] . "</td>
                                    <td>Rp " . number_format($subtotal, 2, ',', '.') . "</td>
                                    <td>" . $item['note_tto'] . "</td> 
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No items found</td></tr>";
                    }
                ?>
            </tbody>
        </table>

        <div class="receipt-details">
            <table>
                <tr class="total-row">
                    <td colspan="3" style="text-align:right;">Total:</td>
                    <td colspan="2">Rp <?= number_format($totalAmount, 2, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Unnamed Road, Sirnabaya, Telukjambe Timur, Karawang, West Java 41361</p>
        </div>
    </div>
        <!-- Tambahkan tombol Print dan Back -->
        <div style="text-align: center; margin-top: 20px;">
    <!-- Tombol untuk membuka PDF -->
            <a href="generate_invoice.php?id=<?= $order_id ?>" target="_blank" style="padding: 10px 20px; font-size: 16px; text-decoration: none; background-color: #007bff; color: white; border-radius: 5px;">Print</a>
            <!-- Tombol untuk kembali ke halaman sebelumnya -->
            <button onclick="window.location.href='../cashier/cashier_home.php'" style="padding: 10px 20px; font-size: 16px; background-color: #6c757d; color: white; border: none; border-radius: 5px;">Back</button>
        </div>


</body>
</html>

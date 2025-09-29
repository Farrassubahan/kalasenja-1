<?php
require_once('../models/Auth.php');
include('../php/config.php');

session_start();

class PaymentMethodHandler
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Method to delete payment method
    public function deletePaymentMethod($paymentMethodId)
    {
        // Query untuk menghapus data metode pembayaran berdasarkan ID
        $query = "DELETE FROM tbl_m_paymentmethod WHERE id_tmpm = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $paymentMethodId);

        if ($stmt->execute()) {
            return true;
        } else {
            throw new Exception("Error deleting payment method: " . $stmt->error);
        }
    }
}

// Cek apakah admin sudah login dan memiliki hak akses
checkAdminRole();

// Cek apakah ID metode pembayaran ada dalam URL
if (isset($_GET['id'])) {
    $paymentMethodId = $_GET['id'];

    try {
        $paymentMethodHandler = new PaymentMethodHandler($conn);
        // Menghapus metode pembayaran berdasarkan ID
        $paymentMethodHandler->deletePaymentMethod($paymentMethodId);

        // Redirect setelah berhasil menghapus
        header('Location: ../admin/admin_payment_methode.php');
        exit;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID metode pembayaran tidak ditemukan.";
}

$conn->close();
?>

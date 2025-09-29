<?php
class Cart
{
    private $conn;
    private $session_id;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->session_id = session_id(); // Mendapatkan session_id untuk pengguna saat ini
    }

    // Method untuk mendapatkan metode pembayaran
    public function getPaymentMethods()
    {
        $payment_methods = [];
        try {
            $sql = "SELECT id_tmpm, paymentMethod_tmpm FROM tbl_m_paymentmethod";
            $result = $this->conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $payment_methods[] = $row;
                }
            } else {
                echo "Tidak ada metode pembayaran yang ditemukan.";
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
        return $payment_methods;
    }

    // Method untuk menghitung total harga dari keranjang
    public function calculateTotalPrice()
    {
        $total_price = 0;
        if (isset($_SESSION['cart'][$this->session_id])) {
            // Cek apakah ada item dalam keranjang
            if (!empty($_SESSION['cart'][$this->session_id])) {
                // Iterasi melalui setiap item dalam keranjang untuk menghitung total harga
                foreach ($_SESSION['cart'][$this->session_id] as $item) {
                    $total_price += $item['price'] * $item['quantity']; // Menghitung total
                }
            }
        }
        return $total_price;
    }

    // Method untuk memeriksa dan menginisialisasi keranjang
    public function initializeCart()
    {
        if (!isset($_SESSION['cart'][$this->session_id])) {
            $_SESSION['cart'][$this->session_id] = []; // Inisialisasi keranjang jika kosong untuk session ini
        }
    }

    // Method untuk menghapus item dari keranjang
    public function deleteItem($index)
    {
        if (isset($_SESSION['cart'][$this->session_id])) {
            unset($_SESSION['cart'][$this->session_id][$index]);
            return true;
        }
        return false;
    }

    // Method untuk memeriksa apakah keranjang kosong
    public function isCartEmpty()
    {
        return !isset($_SESSION['cart'][$this->session_id]) || empty($_SESSION['cart'][$this->session_id]);
    }
}
?>

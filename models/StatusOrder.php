<?php
// Pastikan Anda sudah melakukan koneksi ke database di file ini atau di file terpisah

class StatusOrder {
    private $conn;
    private $id_tmo;
    private $redirectUrl;

    // Konstruktor untuk menginisialisasi koneksi database, id_tmo dan URL redirect
    public function __construct($conn, $id_tmo, $redirectUrl) {
        $this->conn = $conn;
        $this->id_tmo = $id_tmo;
        $this->redirectUrl = $redirectUrl;
    }

    // Fungsi untuk mengubah status order menjadi 'close'
    public function updateStatus() {
        // Status langsung diubah menjadi 'close'
        $newStatus = 'Close';

        // Update status order
        $sql = "UPDATE tbl_m_order SET statusOrder_tmo = ? WHERE id_tmo = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $newStatus, $this->id_tmo);

        if ($stmt->execute()) {
            // Redirect setelah update status berhasil
            header("Location: " . $this->redirectUrl . "?update=success");
            exit;
        } else {
            // Redirect jika terjadi error
            header("Location: " . $this->redirectUrl . "?update=error");
            exit;
        }
    }
}
?>

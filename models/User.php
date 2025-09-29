<?php
class User {
    protected $conn;
    protected $user_id;
    protected $role;

    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
        // Dapatkan role dari sesi pengguna
        $this->role = $_SESSION['role'] ?? null;
    }

    // Cek apakah pengguna admin
    public function isAdmin() {
        return $this->role === 'admin';
    }

    // Ambil data pengguna
    public function getUserData() {
        $sql = "SELECT id_tmu, animal_tmu FROM tbl_m_user WHERE id_tmu = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $this->user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>

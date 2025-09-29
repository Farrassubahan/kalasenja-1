<?php
class UserProfile
{
    private $conn;
    private $user;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->checkSession();
        $this->loadUserData($_SESSION['user_id']);
    }

    private function checkSession()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start(); // Hanya mulai sesi jika belum dimulai
        }
        
        if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'cashier'])) {
            // Jika user tidak login atau role bukan admin/cashier, arahkan ke login
            header('Location: ../fungsi/login.php');
            exit();
        }
    }
        
    private function loadUserData($userId)
    {
        $sql = "SELECT id_tmu, email_tmu, name_tmu, role_tmu, password_tmu, animal_tmu FROM tbl_m_user WHERE id_tmu = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $this->user = $result->fetch_assoc();
        } else {
            die("User tidak ditemukan.");
        }

        $stmt->close();
    }

    public function getUserData()
    {
        return $this->user;
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}

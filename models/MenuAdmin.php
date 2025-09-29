<?php

class AdminMenu {
    protected $conn;

    public function __construct($db) {
        $this->conn = $db->getConnection();
    }

    public function getMenuById($id) {
        $sql = "SELECT * FROM tbl_m_menu WHERE id_tmm = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}

class DeleteMenu extends AdminMenu {
    public function deleteMenuById($id) {
        $sql = "DELETE FROM tbl_m_menu WHERE id_tmm = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            throw new Exception("Error deleting menu: " . $stmt->error);
        }
        $stmt->close();
    }
}

class UpdateMenu extends AdminMenu {
    public function updateMenu($id, $menuName, $price, $desc, $category, $photoPath, $stock) {
        $sql = "UPDATE tbl_m_menu SET menu_tmm = ?, price_tmm = ?, desc_tmm = ?, photo_tmm = ?, categoryMenu_tmm = ?, stock_tmm = ? WHERE id_tmm = ?";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $this->conn->error);
        }

        $stmt->bind_param("sdsssii", $menuName, $price, $desc, $photoPath, $category, $stock, $id);

        if (!$stmt->execute()) {
            throw new Exception("Error updating menu: " . $stmt->error);
        }

        $stmt->close();
    }

    public function uploadPhoto($file) {
        $uploadDir = "../uploads/";
        $fileName = basename($file['name']);
        $filePath = $uploadDir . $fileName;

        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception("Only JPG, JPEG, and PNG files are allowed.");
        }

        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            throw new Exception("Failed to upload image.");
        }

        return $filePath;
    }
}
?>

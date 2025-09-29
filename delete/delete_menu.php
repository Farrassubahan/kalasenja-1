<?php
session_start();
require_once('../models/Auth.php');
include('../php/config.php');
include('../models/MenuAdmin.php');

checkAdminRole();

try {
    $db = new Database();
    $deleteMenu = new DeleteMenu($db);

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $deleteMenu->deleteMenuById($id);
        echo "<script>alert('Menu deleted successfully'); window.location.href = '../admin/admin_home.php';</script>";
    } else {
        throw new Exception("No menu ID provided.");
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

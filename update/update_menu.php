<?php
session_start();
require_once('../models/Auth.php');
include('../php/config.php');
include('../models/MenuAdmin.php');

checkAdminRole();

try {
    $db = new Database();
    $updateMenu = new UpdateMenu($db);

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $menu = $updateMenu->getMenuById($id);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $menuName = $_POST['menu'];
        $price = $_POST['price'];
        $desc = $_POST['desc'];
        $category = $_POST['categoryMenu'];
        $stock = $_POST['stock'];

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $photoPath = $updateMenu->uploadPhoto($_FILES['photo']);
        } else {
            $photoPath = $menu['photo_tmm'];
        }

        $updateMenu->updateMenu($id, $menuName, $price, $desc, $category, $photoPath, $stock);
        echo "<script>alert('Menu updated successfully'); window.location.href = '../admin/admin_home.php';</script>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Kala Senja Coffee</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Styling untuk Body */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1a1b23; /* Warna latar belakang gelap */
            color: #fff; /* Warna teks putih */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
        }

        /* Heading */
        h2 {
            font-size: 24px;
            color: #e5e5e5;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Container untuk form */
        .container {
            width: 100%;
            max-width: 600px; /* Ukuran maksimal card */
            background-color: #2c2f3b; /* Warna gelap untuk card */
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); /* Efek bayangan untuk card */
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Memastikan tombol tidak tertutup */
        }

        /* Scrollable content */
        .form-content {
            overflow-y: auto;
            flex-grow: 1;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 14px;
            color: #bbb; /* Warna label abu-abu terang */
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #444; /* Border abu-abu gelap */
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
            background-color: #3a3e49; /* Background input gelap */
            color: #fff; /* Warna teks putih untuk input */
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #3498db; /* Warna biru terang saat fokus */
            outline: none;
        }

        /* Styling untuk Tombol */
        .form-group button {
            width: 100%;
            padding: 12px;
            background-color: #4caf50; /* Warna hijau untuk tombol */
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-group button:hover {
            background-color: #45a049; /* Efek hover hijau lebih gelap */
        }

        /* Error Message */
        .error-message {
            background-color: #e74c3c; /* Merah terang untuk error */
            color: #fff;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        /* Responsive Design untuk layar kecil */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 20px;
            }

            h2 {
                font-size: 20px;
            }

            .form-group input,
            .form-group textarea,
            .form-group select,
            .form-group button {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <h2>Edit Menu</h2>
    <div class="container">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-content">
                <!-- Menu Name -->
                <div class="form-group">
                    <label for="menu">Menu Name:</label>
                    <input type="text" name="menu" id="menu" value="<?php echo $menu['menu_tmm']; ?>" required>
                </div>

                <!-- Price -->
                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" name="price" id="price" value="<?php echo $menu['price_tmm']; ?>" required>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="desc">Description:</label>
                    <textarea name="desc" id="desc" rows="4" required></textarea>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="categoryMenu">Category:</label>
                    <select name="categoryMenu" id="categoryMenu" required>
                        <option value="Food" <?php echo ($menu['categoryMenu_tmm'] == 'Food') ? 'selected' : ''; ?>>Food</option>
                        <option value="Beverage" <?php echo ($menu['categoryMenu_tmm'] == 'Beverage') ? 'selected' : ''; ?>>Drink</option>
                        <option value="Dessert" <?php echo ($menu['categoryMenu_tmm'] == 'Dessert') ? 'selected' : ''; ?>>Snack</option>
                    </select>
                </div>

                <!-- Upload Photo -->
                <div class="form-group">
                    <label for="photo">Upload New Photo (optional):</label>
                    <input type="file" name="photo" id="photo" accept="image/*">
                </div>

                <input type="hidden" name="stock" id="stock" value="<?php echo $menu['stock_tmm']; ?>">
            </div>

            <div class="form-group">
                <button type="submit">Update Menu</button>
            </div>
        </form>
    </div>

</body>
</html>

<?php
session_start(); // Memulai session
include('../php/config.php'); // Koneksi ke database

// Query untuk mengambil data menu dari tabel
$sql = "SELECT * FROM tbl_m_menu"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kala Senja Coffee</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/logout-confirmation.js"></script>

    <style>
        /* Styling untuk tombol Checkout */
        .checkout-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background-color: #FF8C00;
            border: none;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        .checkout-btn:hover {
            background-color: #e57f00;
        }

        .checkout-btn i {
            font-size: 24px;
        }

        a {
            text-decoration: none;
        }
        .category-select {
            font-size: 16px;
            padding: 8px;
            width: 200px;
            border-radius: 5px;
            border: 1px solidrgb(0, 19, 44);
            margin-bottom: 20px;
            background-color: #22242f;
            color: white;
        }
        @media (max-width: 600px) {
            .notification {
                width: 100%; /* Lebar 100% untuk perangkat mobile */
                font-size: 14px; /* Ukuran font lebih kecil */
            }
        }
        .notification {
            background-color: #ff4d4d; /* Background merah terang */
            color: white; /* Teks berwarna putih */
            padding: 15px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px; /* Jarak antara notifikasi dan bagian header lainnya */
            border-radius: 5px; /* Sudut yang sedikit melengkung */
            position: fixed;
            top: 20px; /* Letakkan di atas halaman */
            left: 50%;
            transform: translateX(-50%); /* Posisikan di tengah secara horizontal */
            width: 90%; /* Ukuran lebar 90% dari layar */
            z-index: 9999; /* Pastikan berada di atas elemen lainnya */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Bayangan lembut */
        }
    </style>
</head>
<body>
    <!-- Dashboard Content -->
    <div class="container">
        <main id="dashboard" class="content-section active">
            <header>
                <div class="top-bar">
                    <div class="kala-senja">
                        <h1>Welcome to Kala Senja Coffee</h1>
                        <?php
                            // Output the date in "Month Year" and "Day of the Month, Time" format
                            echo date('jS F Y');
                        ?>
                    </div>
                    <img src="../uploads/logo.jpg" alt="Profile" class="profile-img">
                </div>
                <div>
                    <div class="menu-nav">
                        <h2>Menu List</h2>
                        <select class="category-select" id="category-select">
                            <option value="all">All</option>
                            <option value="Food">Food</option>
                            <option value="Beverage">Drink</option>
                            <option value="Dessert">Snack</option>
                        </select>
                    </div>
                </div>
            </header>

            <div class="dishes-grid" id="dishes-container">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='dish-card' data-category='" . $row['categoryMenu_tmm'] . "'>";
                        echo "<img src='" . $row['photo_tmm'] . "' alt='Dish' class='dish-img'>";
                        echo "<h3>" . $row['menu_tmm'] . "</h3>";
                        echo "<p class='price'>Rp. " . number_format($row['price_tmm'], 2, ',', '.') . "</p>";
                        echo "<p style='font-size: 0.9rem;'>" . $row['desc_tmm'] . "</p>";
                        echo "<p>Stock: " . $row['stock_tmm'] . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No menu available.</p>";
                }
                ?>
            </div>

        </main>
    </div>
    <script>
        const categorySelect = document.getElementById('category-select');
        const dishesContainer = document.getElementById('dishes-container');
        categorySelect.addEventListener('change', function() {
            const selectedCategory = this.value;
            const dishCards = dishesContainer.getElementsByClassName('dish-card');

            Array.from(dishCards).forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (selectedCategory === 'all' || selectedCategory === cardCategory) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

<?php
$conn->close(); // Tutup koneksi database setelah selesai
?>

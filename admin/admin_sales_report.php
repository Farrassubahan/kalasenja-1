<?php
session_start();
require_once('../models/Auth.php');
include('../models/Report.php');
include('../php/config.php');

checkAdminRole();

// Mendapatkan bulan dan tahun dari query string, default ke bulan dan tahun saat ini
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Membuat objek Report
$report = new Report($conn, $month, $year);

// Mendapatkan semua metode pembayaran
$paymentMethods = $report->getPaymentMethods();

// Mendapatkan total penjualan
$totalPenjualan = $report->getTotalSales();

// Mendapatkan total jumlah item yang terjual
$totalJumlahPenjualan = $report->getTotalItemsSold();

// Mendapatkan semua transaksi
$transactions = $report->getTransactions();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management - Kala Senja Coffee</title>
<link rel="stylesheet" href="../css/style.css">
<script src="https://unpkg.com/@phosphor-icons/web"></script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../js/logout-confirmation.js"></script>
<!-- jQuery CDN (untuk AJAX) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
        /* Styling untuk Body */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1a1b23;
            color: #fff;
            margin: 0;
            padding: 0;
        }

        /* Header dan Title */
        .top-bar-settings {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background-color: #2c2f3b;
        }

        .settings-header h1 {
            margin: 0;
            color: #e5e5e5;
        }

        /* Profil dan Navbar */
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        .container-button {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            margin: 20px;
        }
        .container-button a {
            text-decoration: none;
            display: block;
            background-color: #2f3740;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 120px;  /* Adjust width as needed */
            text-align: center;
            transition: all 0.3s ease;
        }
        .container-button a .revenue,
        .container-button a .wallet,
        .container-button a .menu-sales {
            font-size: 2em;
            color: #fff;
            margin-bottom: 10px;
            text-decoration: none;
        }
        a{
            text-decoration: none;
        }
        /* Hover Effect untuk Button */
        .container-button a:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
            background-color: #3d4754;
        }
        /* Tata letak Flexbox untuk card-container */
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Atur agar konten di tengah */
            gap: 20px; /* Jarak antar card */
        }

        /* Styling untuk card */
        .card {
            background-color: #2f3740;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            flex: 1 1 calc(25% - 20px); /* Card memiliki lebar 25% dengan margin */
            max-width: 200px; /* Maksimal lebar card */
            box-sizing: border-box; /* Pastikan padding tidak memengaruhi ukuran */
            transition: transform 0.3s ease;
        }

        /* Gambar dalam Card */
        .card img {
            width: 100%;
            height: auto;
            max-width: 150px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        /* Hover effect untuk card */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }
        .btn {
            text-align: center; /* Menyelaraskan tombol di tengah */
            margin-top: 20px; /* Memberikan jarak atas */
            background-color: white; /* Latar belakang putih */
            color: black; /* Warna teks hitam */
            padding: 8px 20px; /* Memberikan padding agar tombol sedikit lebih besar */
            text-decoration: none; /* Menghilangkan garis bawah pada link */
            border: 2px solid black; /* Menambahkan border hitam */
            display: inline-block; /* Agar ukuran tombol sesuai dengan teks */
            font-weight: bold; /* Memberikan ketebalan pada teks */
            border-radius: 4px; /* Membuat sudut tombol sedikit membulat */
            transition: background-color 0.3s ease; /* Menambahkan transisi untuk efek hover */
        }

        .btn:hover {
            background-color:rgb(126, 126, 126); /* Memberikan efek hover dengan latar belakang abu-abu terang */
        }
        /* Media Query untuk layar kecil */
        @media (max-width: 768px) {
            .card {
                flex: 1 1 calc(50% - 20px); /* Lebar card menjadi 50% pada layar kecil */
                max-width: 150px; /* Sesuaikan lebar maksimum */
            }

            .card img {
                max-width: 100px; /* Gambar lebih kecil pada layar kecil */
            }
        }

        @media (max-width: 480px) {
            .card {
                flex: 1 1 calc(100% - 20px); /* Lebar penuh pada layar sangat kecil */
            }
        }

    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="../admin/admin_home.php">
            <div class="sidebar-icon " data-icon="home"><i class="ph ph-house"></i></div>
        </a>
        <a href="../admin/admin_sales_report.php">
            <div class="sidebar-icon active" data-icon="report"><i class="ph ph-chart-line-up"></i></div>
        </a>
        <a href="../admin/admin_settings.php">
            <div class="sidebar-icon " data-icon="users"><i class="ph ph-gear-six"></i></div>
        </a>
        <a href="javascript:void(0)" id="logout-btn" class="logout-btn">
            <div class="sidebar-icon" data-icon="logout"><i class="ph ph-sign-out"></i></div>
        </a>
    </aside>

    <!-- Navbar untuk Mobile -->

    <div class="mobile-navbar">
        <a href="../admin/admin_home.php">
            <div class="mobile-icon " data-icon="home"><i class="ph ph-house"></i></div>
        </a>
        <a href="../admin/admin_sales_report.php">
            <div class="mobile-icon active" data-icon="report"><i class="ph ph-chart-line-up"></i></div>
        </a>
        <a href="../admin/admin_settings.php">
            <div class="mobile-icon" data-icon="users"><i class="ph ph-gear-six"></i></div>
        </a>
        <a href="javascript:void(0)" id="logout-btn" class="logout-btn">
            <div class="mobile-icon" data-icon="logout"><i class="ph ph-sign-out"></i></div>
        </a>
    </div>

    <!-- Dashboard Content -->
    <div class="container">
        <main id="users" class="content-section active">
            <header>
                <div class="top-bar-settings">
                    <div class="settings-header">
                        <h1>Sales Report</h1>
                        <?php
                            // Output the date in "Month Year" and "Day of the Month, Time" format
                            echo date('jS F Y');
                        ?>
                    </div>
                    <img src="../uploads/logo.jpg" alt="Profile" class="profile-img">
                </div>
                <hr class="divider">
            </header>
            <form method="GET" action="admin_sales_report.php" style="margin-bottom: 20px;">
        <label for="month">Bulan:</label>
        <select name="month" id="month">
            <?php
            $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='$i' " . ($i == $month ? 'selected' : '') . ">{$months[$i - 1]}</option>";
            }
            ?>
        </select>

        <label for="year">Tahun:</label>
        <select name="year" id="year">
            <?php
            $currentYear = date('Y');
            for ($i = 2020; $i <= $currentYear; $i++) {
                echo "<option value='$i' " . ($i == $year ? 'selected' : '') . ">$i</option>";
            }
            ?>
        </select>

        <button type="submit">Tampilkan</button>
    </form>
            <div class="revenue" style="display: flex; flex-direction: column; align-items: center;">
                <h2>Total Pendapatan Penjualan</h2>
                <p><strong>Total Penjualan:</strong> Rp <?php echo number_format($totalPenjualan, 2, ',', '.'); ?></p>
                <p><strong>Total Jumlah Penjualan:</strong> <?php echo $totalJumlahPenjualan; ?> item</p>
            </div>
            <div style="margin-bottom: 1.5rem;"></div>
            <hr class="divider">
            <div style="margin-bottom: 1.5rem;"></div>
            <div class="wallet" style="display: flex; flex-direction: column; align-items: center;">
                <h2>Dompet</h2>
            </div>
            <div class="card-container">
                <?php foreach ($paymentMethods as $method): ?>
                    <div class="card">
                        <div class="card-header">
                            <?php echo $method; ?>
                        </div>
                        <div class="card-body">
                            <?php
                            // Pastikan variabel bulan dan tahun diterima dari input pengguna (misalnya, melalui $_GET atau $_POST)
                            $month = $_GET['month'] ?? date('m'); // Default ke bulan ini jika tidak ada input
                            $year = $_GET['year'] ?? date('Y');   // Default ke tahun ini jika tidak ada input

                            // Query untuk menghitung total transaksi berdasarkan metode pembayaran dengan filter bulan dan tahun
                            $query = "
                                SELECT SUM(o.totalOrder_tmo) AS total_transaksi 
                                FROM tbl_m_order o
                                JOIN tbl_m_paymentmethod p ON o.id_tmpm = p.id_tmpm
                                WHERE o.statusOrder_tmo = 'Close' 
                                AND p.paymentMethod_tmpm = ? 
                                AND MONTH(o.dateOrder_tmo) = ? 
                                AND YEAR(o.dateOrder_tmo) = ?
                                GROUP BY p.paymentMethod_tmpm
                            ";

                            $stmt_query = $conn->prepare($query);
                            $stmt_query->bind_param("sii", $method, $month, $year); // Mengikat parameter metode pembayaran, bulan, dan tahun
                            $stmt_query->execute();
                            $result_query = $stmt_query->get_result();

                            if ($result_query) {
                                $row = $result_query->fetch_assoc();
                                
                                // Gunakan nilai default 0 jika 'total_transaksi' tidak ada
                                $totalNominal = $row['total_transaksi'] ?? 0;

                                if ($totalNominal > 0) {
                                    echo '<p><strong>Total Nominal:</strong> ' . number_format($totalNominal, 2, ',', '.') . '</p>';
                                } else {
                                    echo '<p>Tidak ada transaksi untuk ' . $method . ' pada bulan ' . $month . ' tahun ' . $year . '.</p>';
                                }
                            } else {
                                echo '<p>Error: ' . mysqli_error($conn) . '</p>';
                            }
                            ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-bottom: 1.5rem;"></div>
            <hr class="divider">
            <div style="margin-bottom: 1.5rem;"></div>
            <div class="best-seller" style="display: flex; flex-direction: column; align-items: center;">
                <h2>Top 3 Best Seller</h2>
            </div>
            <div class="card-container">
                        <?php
                // Pastikan variabel bulan dan tahun diterima dari input pengguna
                $month = $_GET['month'] ?? date('m'); // Default ke bulan ini jika tidak ada input
                $year = $_GET['year'] ?? date('Y');   // Default ke tahun ini jika tidak ada input

                // Query untuk mengambil 3 menu terlaris berdasarkan bulan dan tahun
                $queryBestSeller = "
                    SELECT m.photo_tmm, m.menu_tmm, SUM(t.quantity_tto) AS total_quantity
                    FROM tbl_m_menu m
                    JOIN tbl_t_order t ON m.id_tmm = t.id_tmm
                    JOIN tbl_m_order o ON t.id_tmo = o.id_tmo
                    WHERE MONTH(o.dateOrder_tmo) = ? AND YEAR(o.dateOrder_tmo) = ?
                    GROUP BY m.id_tmm
                    ORDER BY total_quantity DESC
                    LIMIT 3";

                // Siapkan statement
                $stmtBestSeller = $conn->prepare($queryBestSeller);
                $stmtBestSeller->bind_param("ii", $month, $year); // Mengikat parameter bulan dan tahun
                $stmtBestSeller->execute();
                $resultBestSeller = $stmtBestSeller->get_result();

                // Tampilkan menu best seller
                if ($resultBestSeller->num_rows > 0) {
                    while ($row = $resultBestSeller->fetch_assoc()) {
                        echo '<div class="card" style="width: 20rem;">';
                        echo '<div class="card-header">';
                        echo "<h3>{$row['menu_tmm']}</h3>";
                        echo '</div>';
                        echo '<div class="card-body">';
                        echo '<img src="' . $row['photo_tmm'] . '" alt="Dish" class="dish-img" ">';
                        echo '<p><strong>Total Terjual:</strong> ' . $row['total_quantity'] . ' item</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada menu yang terlaris.</p>';
                }
                ?>
            </div>
            <div class="btn">
                <a href="#" id="btn-pdf">PDF</a>
            </div>
        </main>
    </div>
</body>
<script>
    document.getElementById('btn-pdf').addEventListener('click', function (e) {
        e.preventDefault(); // Mencegah link langsung berjalan

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Laporan akan dicetak dalam format PDF!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Cetak!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke halaman cetak laporan
                window.location.href = '../view/cetak_laporan.php';
            }
        });
    });
</script>
</html>
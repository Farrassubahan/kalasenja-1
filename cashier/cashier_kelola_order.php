<?php
require_once('../models/Auth.php');
require_once('../models/Cart.php');
include('../php/config.php');
session_start();

checkCashierRole();

$filter_condition = ""; // Default condition is no filter

if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];

    if ($filter == 'today') {
        $filter_condition = " AND DATE(o.dateOrder_tmo) = CURDATE()";
    } elseif ($filter == 'week') {
        $filter_condition = " AND YEARWEEK(o.dateOrder_tmo, 1) = YEARWEEK(CURDATE(), 1)";
    } elseif ($filter == 'month') {
        $filter_condition = " AND MONTH(o.dateOrder_tmo) = MONTH(CURDATE()) AND YEAR(o.dateOrder_tmo) = YEAR(CURDATE())";
    }
}

$sql = "SELECT o.id_tmo, o.customerName_tmo, u.name_tmu, o.dateOrder_tmo, o.totalOrder_tmo, o.statusOrder_tmo, pm.paymentMethod_tmpm, o.typeOrder_tmo
        FROM tbl_m_order o
        JOIN tbl_m_paymentmethod pm ON o.id_tmpm = pm.id_tmpm
        JOIN tbl_m_user u ON o.id_tmu = u.id_tmu
        WHERE 1=1 $filter_condition
        ORDER BY o.dateOrder_tmo DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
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
            /* General Table Styling */
    /* General Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        font-size: 16px;
        text-align: left;
        background-color: #f9f9f9;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    thead {
        background-color: #0e004a;
        color: #fff;
    }

    thead th {
        padding: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    tbody tr {
        border-bottom: 1px solid #ddd;
    }

    tbody tr:nth-child(even) {
        background-color: #f4f4f2;
    }

    tbody tr:hover {
        background-color: #f1e7d3;
    }

    td {
        padding: 12px 15px;
        text-align: left;
        color: #000000;
    }

    th {
        padding: 12px 15px;
        text-align: left;
        color: #fff;
    }

    /* Status and Payment Method */
    tbody td:nth-child(6) {
        font-weight: bold;
        text-align: center;
    }

    tbody td:nth-child(6):contains("Close") {
        color: #27ae60;
    }

    tbody td:nth-child(6):contains("Open") {
        color: #c0392b;
    }

    /* Status Row Colors (Open and Close) */
    tr.open {
        background-color: #27ae60 !important; /* Green for Open */
        color: white;
    }

    tr.close {
        background-color: #e74c3c !important; /* Red for Close */
        color: white;
    }

    tbody tr:nth-child(even):not(.open):not(.close) {
        background-color: #f4f4f2; /* Ensure even rows are striped correctly, without affecting status rows */
    }

    tbody tr:hover {
        background-color: #f1e7d3;
    }

    a {
        text-decoration: none;
    }
    @media screen and (max-width: 600px) {
        /* Container untuk tabel dengan scroll */
.table-container {
    max-width: 100%; /* Sesuaikan lebar dengan container */
    overflow-x: auto; /* Scroll horizontal */
    overflow-y: auto; /* Scroll vertikal jika diperlukan */
    margin: 0 auto; /* Centering container */
    padding: 10px; /* Jarak untuk scroll */
}

/* Sesuaikan tabel di dalam container */
table {
    width: 100%; /* Pastikan tabel menyesuaikan dengan container */
    min-width: 600px; /* Pastikan tabel tidak terlalu kecil */
    border-collapse: collapse;
    background-color: #f9f9f9;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

thead {
    background-color: #0e004a;
    color: #fff;
}

thead th, tbody td {
    padding: 12px;
    text-align: left;
}

tbody tr:nth-child(even) {
    background-color: #f4f4f2;
}

tbody tr:hover {
    background-color: #f1e7d3;
}

th, td {
    border: 1px solid #ddd;
    text-align: left;
}

    }
    
</style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="../cashier/cashier_home.php">
            <div class="sidebar-icon " data-icon="home"><i class="ph ph-house"></i></div>
        </a>
        <a href="../cashier/cashier_kelola_order.php">
            <div class="sidebar-icon active" data-icon="orders"><i class="ph ph-note"></i></div>
        </a>
        <a href="../cashier/cashier_profile.php">
            <div class="sidebar-icon" data-icon="users"><i class="ph ph-user"></i></div>
        </a>
        <a href="javascript:void(0)" id="logout-btn" class="logout-btn">
            <div class="sidebar-icon" data-icon="logout"><i class="ph ph-sign-out"></i></div>
        </a>
    </aside>

    <!-- Navbar untuk Mobile -->
    <div class="mobile-navbar">
        <a href="../cashier/cashier_home.php">
            <div class="mobile-icon " data-icon="home"><i class="ph ph-house"></i></div>
        </a>
        <a href="../cashier/cashier_kelola_order.php">
            <div class="mobile-icon active" data-icon="orders"><i class="ph ph-note"></i></div>
        </a>
        <a href="../cashier/cashier_profile.php">
            <div class="mobile-icon" data-icon="users"><i class="ph ph-user"></i></div>
        </a>
        <a href="javascript:void(0)" id="logout-btn" class="logout-btn">
            <div class="mobile-icon" data-icon="logout"><i class="ph ph-sign-out"></i></div>
        </a>
    </div>

    <!-- Dashboard Content -->
    <div class="container">
        <main id="users" class="content-section active">
            <header>
                <div class="top-bar-users">
                    <div class="users-header">
                        <h1>Data Pesanan</h1>
                        <?php echo date('jS F Y'); ?>
                    </div>
                    <img src="../uploads/logo.jpg" alt="Profile" class="profile-img">
                </div>
                <hr class="divider">

                <!-- Filter Form -->
                <form method="GET" action="">
                    <label for="filter">Filter:</label>
                    <select name="filter" id="filter">
                        <option value="today" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'today') echo 'selected'; ?>>Hari Ini</option>
                        <option value="week" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'week') echo 'selected'; ?>>Minggu Ini</option>
                        <option value="month" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'month') echo 'selected'; ?>>Bulan Ini</option>
                    </select>
                    <button type="submit">Terapkan Filter</button>
                </form>
            </header>

            <!-- Tabel Data -->
            <div class="table-container">
            <table >
                <thead>
                    <tr>
                        <th>Kasir</th>
                        <th>Nama Customer</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Metode Pembayaran</th>
                        <th>Tipe Order</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if ($result->num_rows > 0) {
                        // Output data untuk setiap baris
                        while($row = $result->fetch_assoc()) {
                            // Tentukan kelas baris berdasarkan status
                            $statusClass = "";
                            if ($row["statusOrder_tmo"] == "Open") {
                                $statusClass = "open"; // Hijau
                            } elseif ($row["statusOrder_tmo"] == "Close") {
                                $statusClass = "close"; // Merah
                            }
                            
                            echo "<tr class='$statusClass'>
                                    <td>" . $row["name_tmu"] . "</td>
                                    <td>" . $row["customerName_tmo"] . "</td>
                                    <td>" . date('d-m-Y', strtotime($row["dateOrder_tmo"])) . "</td>
                                    <td>Rp. " . number_format($row["totalOrder_tmo"], 0, ',', '.') . "</td>
                                    <td>";
                                    
                            // Menampilkan status atau tombol Done
                            if ($row["statusOrder_tmo"] == "Open") {
                                echo "<form action='../update/update_status.php' method='POST'>
                                        <input type='hidden' name='id_tmo' value='" . $row["id_tmo"] . "'>
                                        <button type='submit' class='btn btn-success'>Done</button>
                                    </form>";
                            } else {
                                echo $row["statusOrder_tmo"];
                            }

                            echo "</td>
                                    <td>" . $row["paymentMethod_tmpm"] . "</td>
                                    <td>" . $row["typeOrder_tmo"] . "</td>
                                    <td><a href='../view/order_details.php?id=" . $row["id_tmo"] . "'>Detail</a></td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>Tidak ada data untuk ditampilkan</td></tr>";
                    }
                    ?>

                </tbody>
            </table>
            </div>
        </main>
    </div>
</body>
</html>

<?php
include('../php/config.php');
include('../models/UserProfile.php');

// Inisialisasi kelas UserProfile
try {
    $userProfile = new UserProfile($conn);
    $user = $userProfile->getUserData(); // Ambil data pengguna berdasarkan sesi
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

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

</head>
<style>
a{
        text-decoration: none;
    }
</style>
<body>
    <!-- Sidebar -->

    <aside class="sidebar">
        <a href="../cashier/cashier_home.php">
            <div class="sidebar-icon " data-icon="home"><i class="ph ph-house"></i></div>
        </a>
        <a href="../cashier/cashier_kelola_order.php">
            <div class="sidebar-icon" data-icon="orders"><i class="ph ph-note"></i></div>
        </a>
        <a href="../cashier/cashier_profile.php">
            <div class="sidebar-icon active" data-icon="users"><i class="ph ph-user"></i></div>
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
            <div class="mobile-icon" data-icon="orders"><i class="ph ph-note"></i></div>
        </a>
        <a href="../cashier/cashier_profile.php">
            <div class="mobile-icon active" data-icon="users"><i class="ph ph-user"></i></div>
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
                        <h1>Cashier Profile</h1>
                        <?php
                            // Output the date in "Month Year" and "Day of the Month, Time" format
                            echo date('jS F Y');
                        ?>
                    </div>
                    <img src="../uploads/logo.jpg" alt="Profile" class="profile-img">
                </div>
                <hr class="divider">
            </header>
            <!-- Profile Section -->
            <section class="profile-section">
                <div class="profile-info">
                    <div class="info-item">
                    <label>Name</label>
                        <input type="text" id="customer-name" value="<?php echo htmlspecialchars($user['name_tmu']); ?>" readonly class="profile-input">
                    </div>
                    <div class="info-item">
                    <label>Email</label>
                        <input type="email" id="customer-email" value="<?php echo htmlspecialchars($user['email_tmu']); ?>" readonly class="profile-input">
                    </div>
                    <div class="info-item">
                    <label>Password</label>
                        <input type="password" id="customer-password" value="********" readonly class="profile-input"> <!-- Masked password -->
                    </div>
                </div>
            </section>
            <!-- Edit and Logout Actions -->
            <div class="actions">
                <a href="../update/update_profile.php" class="btn">
                <button class="btn" id="edit-profile">Edit Profile</button>
                </a>
            </div>
        </main>
    </div>
</body>
</html>

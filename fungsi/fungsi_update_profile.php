<?php
session_start();
require_once 'config.php'; // Pastikan file config.php berada di direktori yang sama

// Aktifkan error reporting untuk debugging (matikan di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan sanitasi input
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validasi input
    if (empty($email) || empty($password)) {
        $error = "Email dan password harus diisi.";
    } else {
        // Siapkan prepared statement untuk mencegah SQL injection
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) {
            $error = "Error pada statement: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                // Verifikasi password (pastikan password disimpan menggunakan password_hash)
                if (password_verify($password, $user['password'])) {
                    // Set session untuk user
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email']   = $user['email'];
                    $_SESSION['role']    = $user['role'];

                    // Redirect berdasarkan role
                    switch ($user['role']) {
                        case 'admin':
                            header("Location: dashboard_admin.php");
                            exit();
                        case 'juri_pp':
                            header("Location: dashboard_juri_pp.php");
                            exit();
                        case 'juri_rsps':
                            header("Location: dashboard_juri_rsps.php");
                            exit();
                        case 'juri_penyuluhan':
                            header("Location: dashboard_juri_penyuluhan.php");
                            exit();
                        case 'juri_karyarelawan':
                            header("Location: dashboard_juri_karyarelawan.php");
                            exit();
                        case 'juri_padus':
                            header("Location: dashboard_juri_padus.php");
                            exit();
                        case 'super_user':
                            header("Location: dashboard_super_user.php");
                            exit();
                        default:
                            $error = "Role pengguna tidak valid.";
                    }
                } else {
                    $error = "Email atau password salah.";
                }
            } else {
                $error = "Email atau password salah.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Galaksi Evaluator</title>
  <style>
      body, html {
          margin: 0;
          padding: 0;
          height: 100%;
          font-family: Arial, sans-serif;
          background: linear-gradient(to right, #f0f0f0, #dcdcdc);
      }
      .container-login {
          display: flex;
          flex-direction: column;
          height: 100vh;
      }
      .header-login {
          background: linear-gradient(to right, #00aaff, #005f99);
          height: 30vh;
          display: flex;
          justify-content: center;
          align-items: center;
          flex-direction: column;
          border-radius: 0 0 2rem 2rem;
          color: white;
          font-size: 24px;
          font-weight: bold;
          text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
      }
      .content-login {
          height: 70vh;
          display: flex;
          justify-content: center;
          align-items: center;
          flex-direction: column;
      }
      form {
          display: flex;
          flex-direction: column;
          gap: 15px;
          background: white;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
          width: 300px;
      }
      input {
          padding: 12px;
          font-size: 16px;
          border: 2px solid #ddd;
          border-radius: 5px;
          transition: 0.3s;
          outline: none;
      }
      input:focus {
          border-color: #00aaff;
          box-shadow: 0px 0px 5px rgba(0, 170, 255, 0.5);
      }
      button {
          padding: 12px;
          font-size: 16px;
          background: #00aaff;
          color: white;
          border: none;
          border-radius: 5px;
          cursor: pointer;
          transition: 0.3s;
      }
      button:hover {
          background: #0088cc;
      }
      .error {
          color: red;
          text-align: center;
      }
  </style>
</head>
<body>
<div class="container-login">
  <div class="header-login">
    <h1>Galaksi Evaluator</h1>
  </div>
  <div class="content-login">
    <?php if (!empty($error)) { echo '<p class="error">'.$error.'</p>'; } ?>
    <form action="" method="POST">
      <h2 style="text-align: center;">Login</h2>
      <input type="text" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</div>
</body>
</html>

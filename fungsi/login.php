<?php
session_start();
include('../php/config.php');

class Auth {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db->getConnection();
    }

    public function login($email, $password) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Format email tidak valid!";
        }

        $query = "SELECT id_tmu, email_tmu, name_tmu, password_tmu, role_tmu FROM tbl_m_user WHERE email_tmu = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_tmu'])) {
                $_SESSION['user_id'] = $user['id_tmu'];
                $_SESSION['email'] = $user['email_tmu'];
                $_SESSION['name'] = $user['name_tmu'];
                $_SESSION['role'] = $user['role_tmu'];

                session_regenerate_id(true);
                return true;
            } else {
                return "Password salah!";
            }
        } else {
            return "Email tidak ditemukan!";
        }
    }
}

$db = new Database();
$auth = new Auth($db);

$error = null;
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $result = $auth->login($email, $password);

    if ($result === true) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin/admin_home.php");
        } elseif ($_SESSION['role'] === 'cashier') {
            header("Location: ../cashier/cashier_home.php");
        } else {
            $error = "Role tidak dikenali!";
        }
        exit();
    } else {
        $error = $result;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kala Senja Coffee</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Old+Standard+TT:wght@700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
        * {
            box-sizing: border-box;
        }
        h1 {
            font-family: "Old Standard TT", serif;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1b23;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #2a2c36;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }
        label {
            font-size: 14px;
            margin-bottom: 5px;
            display: block;
            width: 100%;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: #333;
            color: #fff;
            font-size: 14px;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #5c6bc0;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #5c6bc0;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button[type="submit"]:hover {
            background-color: #3f51b5;
        }
        .error {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            width: 100%;
        }
        .register-link,
        .forgot-password-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .register-link a,
        .forgot-password-link a {
            color: #5c6bc0;
            text-decoration: none;
        }
        .register-link a:hover,
        .forgot-password-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form action="" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>
    <div class="forgot-password-link">
        <span>Lupa Kata Sandi? </span><a href="forgot_password.php">Reset sekarang</a>
    </div>
</div>
</body>
</html>

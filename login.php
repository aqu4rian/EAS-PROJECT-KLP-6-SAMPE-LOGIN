<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM database_login WHERE email='$email'");

    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            $_SESSION['email'] = $user['email'];
            header("Location: index.html");
            exit;
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Email belum terdaftar, silakan signup dulu!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT Petrokimia Gresik</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7f4, #e6eee9);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 460px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .header {
            background: linear-gradient(135deg, #1f6f4a, #3b9469);
            color: white;
            text-align: center;
            padding: 35px 25px 45px;
            position: relative;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.4);
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 34px;
        }

        .header h2 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .body {
            padding: 28px 32px 20px;
        }

        .tab {
            display: flex;
            background: #eef2f1;
            border-radius: 8px;
            padding: 5px;
            margin-bottom: 28px;
        }

        .tab a {
            width: 50%;
            text-align: center;
            padding: 13px;
            text-decoration: none;
            color: #777;
            font-weight: bold;
            border-radius: 7px;
            font-size: 14px;
        }

        .tab a.active {
            background: white;
            color: #24734f;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #666;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        .input-group input:focus {
            border-color: #2f855a;
        }

        .icon-left {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #aaa;
        }

        .icon-right {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #aaa;
            cursor: pointer;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .options label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            letter-spacing: 0;
            font-weight: normal;
        }

        .options a {
            color: #1682b4;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #24734f, #3b9469);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(47, 133, 90, 0.35);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #1e5f41, #327c59);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0;
            color: #aaa;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        .btn-home {
            display: block;
            text-align: center;
            border: 1px solid #24734f;
            color: #24734f;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .footer {
            border-top: 1px solid #eee;
            text-align: center;
            padding: 18px;
            font-size: 12px;
            color: #999;
        }

        .footer span {
            color: #f0a020;
            font-weight: bold;
        }

        @media (max-width: 500px) {
            .login-container {
                width: 90%;
            }

            .body {
                padding: 25px 22px 18px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            <div class="logo-circle">🌱</div>
            <h2>PT Petrokimia Gresik</h2>
            <p>Portal Laporan Kinerja Digital</p>
        </div>

        <div class="body">
            <div class="tab">
                <a href="login.php" class="active">↪ Masuk</a>
                <a href="signup.php">👥 Daftar Akun</a>
            </div>

            <form method="POST">
                <label>EMAIL / USERNAME</label>
                <div class="input-group">
                    <span class="icon-left">👤</span>
                    <input type="email" name="email" placeholder="Masukkan email atau username" required>
                </div>

                <label>PASSWORD</label>
                <div class="input-group">
                    <span class="icon-left">🔒</span>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                    <span class="icon-right" onclick="togglePassword()">👁</span>
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox">
                        Ingat saya
                    </label>

                    <a href="#">Lupa password?</a>
                </div>

                <button type="submit" name="login" class="btn-login">
                    MASUK →
                </button>
            </form>

            <div class="divider">atau</div>

            <a href="index.html" class="btn-home">🏠 Kembali ke Beranda</a>
        </div>

        <div class="footer">
            © 2026 <span>PT Petrokimia Gresik</span> — Mendukung Ketahanan Pangan Nasional
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById("password");

            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>

</body>
</html>
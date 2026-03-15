<?php
session_start();
$pesan_login = "";
$pesan_regis = "";

if (isset($_POST['login_submit'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "123") {
        $_SESSION['user'] = $_POST['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $pesan_login = "Username atau password salah!";
    }
}

if (isset($_POST['regis_submit'])) {
    $pesan_regis = "Registrasi Berhasil! Silakan Login.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telkom Medika</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Landing.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
<header>
    <img src="Logo.png" width="50px" alt="Logo Telkom Medika" class="logo">
    <div class="Judul1">
        <h2 style="color:#5b645b;">Telkom</h2>
        <h2 style="color:#bf0b0b;font-weight:700;">Medika</h2>
    </div>
        <button onclick="openLogin()" class="login-btn">Login</button>
</header>

<div class="login-wrapper" id="loginWrapper">
    <div class="overlay" onclick="closeLogin()"></div>
    <div class="modal">
            <div id="loginForm">
                <h2>Login</h2>
                
                <p style="color: red; font-size: 12px;"><?php echo $pesan; ?></p>

                <form method="POST" action="">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login_submit" class="btn-primary">Login</button>
                    <button type="button" class="btn-secondary" onclick="showRegister()">Registrasi</button>

                </form>
            </div>

                <div id="registerForm" class="hidden">
                    <h2>Registrasi</h2>
                    
                    <?php if($pesan_regis != ""): ?>
                        <p style="color: green; font-size: 12px; font-weight: bold;"><?php echo $pesan_regis; ?></p>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="text" name="nama" placeholder="Nama Lengkap" required>
                        <input type="text" name="user_regis" placeholder="Username" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="pass_regis" placeholder="Password" required>
                        
                        <button type="submit" name="regis_submit" class="btn-primary">Daftar</button>
                        <button type="button" class="btn-secondary" onclick="showLogin()">Kembali ke Login</button>
                    </form>
                </div>
    </div>
</div>

<section class="hero">
    <div><p class="hero-title1">Telkom</p><p class="hero-title2">Medika</p></div>
    <img src="LogoTelkom.png">
</section>

<script src="Landing.js"></script>
</body>
</html>
<?php
require_once 'config.php';

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($nama) || empty($email) || empty($password)) {
        setFlashData('error', 'Semua field wajib diisi!');
        redirect('register.php');
    }

    if ($password !== $confirm_password) {
        setFlashData('error', 'Konfirmasi password tidak cocok!');
        redirect('register.php');
    }

    // Check Email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        setFlashData('error', 'Email sudah terdaftar!');
        redirect('register.php');
    }

    // Insert User
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'user')");
    
    if ($stmt->execute([$nama, $email, $hashed_password])) {
        setFlashData('success', 'Registrasi berhasil! Silakan login.');
        redirect('login.php');
    } else {
        setFlashData('error', 'Terjadi kesalahan sistem.');
        redirect('register.php');
    }
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Set Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        setFlashData('success', 'Selamat datang, ' . $user['nama'] . '!');

        if ($user['role'] === 'admin') {
            redirect('admin_dashboard.php');
        } else {
            redirect('dashboard.php');
        }
    } else {
        setFlashData('error', 'Email atau password salah!');
        redirect('login.php');
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php?logout=success");
    exit;
}
?>

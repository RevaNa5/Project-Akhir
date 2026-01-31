<?php
require_once 'config.php';
if (isLoggedIn()) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pet Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="card auth-card animate-fade-in">
            <h2 style="text-align: center; margin-bottom: 2rem;">Buat Akun Baru</h2>
            
            <?php 
            $flash = getFlashData();
            if ($flash): ?>
                <div class="alert alert-<?= $flash['status'] ?>">
                    <?= $flash['message'] ?>
                </div>
            <?php endif; ?>

            <form action="auth_process.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group" style="position: relative;">
                    <label>Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="form-group" style="position: relative;">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>

                <button type="submit" name="register" class="btn btn-primary" style="width: 100%;">DAFTAR SEKARANG</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
                Sudah punya akun? <a href="login.php" style="color: var(--primary);">Login</a>
            </p>
        </div>
    </div>
</body>
</html>

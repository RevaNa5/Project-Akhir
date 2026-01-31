<?php
require_once 'config.php';
if (isLoggedIn()) {
    if (isAdmin()) redirect('admin_dashboard.php');
    else redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pet Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; flex-direction: column;">

    <div class="card animate-slide" style="width: 100%; max-width: 450px; padding: 2.5rem;">
        
        <!-- Back Link -->
        <a href="index.php" style="display: inline-block; margin-bottom: 1.5rem; color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">
            &larr; Kembali ke Beranda
        </a>

        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🏠</div>
            <h2>Selamat Datang</h2>
            <p>Masuk untuk mengelola hewan kesayangan Anda.</p>
        </div>

        <?php 
        $flash = getFlashData();
        if ($flash): ?>
            <div class="badge badge-<?= $flash['status'] == 'error' ? 'batal' : 'selesai' ?>" style="width: 100%; text-align: center; padding: 1rem; margin-bottom: 1.5rem; display: block;">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
             <div class="badge badge-selesai" style="width: 100%; text-align: center; padding: 1rem; margin-bottom: 1.5rem; display: block;">
                Anda telah logout.
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="new-password">
            </div>
            
            <button type="submit" name="login" class="btn btn-primary btn-interactive" style="width: 100%; font-size: 1.1rem; margin-top: 1rem;">
                Masuk Sekarang
            </button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem;">
            Belum punya akun? <a href="register.php" style="font-weight: 600;">Daftar disini</a>
        </p>
    </div>

    <!-- Script for interactive buttons -->
    <script src="assets/js/main.js"></script>
</body>
</html>

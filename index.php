<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Daycare - Rumah Kedua Anabul</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container flex justify-between items-center">
            <a href="index.php" class="nav-brand">
                <span style="font-size: 1.8rem;">🐾</span> PetDaycare
            </a>
            <div class="nav-links flex items-center">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= isAdmin() ? 'admin_dashboard.php' : 'dashboard.php' ?>" style="display: flex; items-center; gap: 10px; color: var(--text-main);">
                        <div style="width: 35px; height: 35px; background: var(--secondary); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                            <?= substr($_SESSION['nama'], 0, 1) ?>
                        </div>
                        <span style="font-weight: 600;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
                    </a>
                    <a href="auth_process.php?logout=true" class="btn btn-primary btn-interactive" style="padding: 0.5rem 1.2rem; margin-left: 1.5rem; font-size: 0.9rem;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Masuk</a>
                    <a href="register.php" class="btn btn-primary btn-interactive" style="margin-left: 1.5rem;">Daftar Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="container hero">
        <div class="hero-text animate-fade-up">
            <span style="color: var(--secondary); font-weight: 600; letter-spacing: 1px; text-transform: uppercase; display: inline-block; margin-bottom: 1rem;">Penitipan Hewan Terpercaya</span>
            <h1 class="animate-fade-up delay-100">Rumah Kedua untuk <br> <span style="color: var(--primary);">Sahabat Bulu</span> Anda</h1>
            <p class="animate-fade-up delay-200" style="font-size: 1.1rem; max-width: 500px; margin-bottom: 2rem;">
                Kami menjaga hewan kesayangan Anda dengan penuh cinta, perawatan profesional, dan update harian yang menenangkan.
            </p>
            <div class="flex gap-4 animate-fade-up delay-300">
                <a href="<?= isLoggedIn() ? 'booking.php' : 'login.php' ?>" class="btn btn-primary btn-interactive">Booking Sekarang 📅</a>
                <!-- Smooth Scroll Target -->
                <a href="#features" class="btn btn-outline btn-interactive">Pelajari Layanan</a>
            </div>
        </div>
        <div class="hero-img animate-fade-up delay-200">
            <!-- Placeholder Illustration -->
            <div style="width: 100%; height: 400px; background: linear-gradient(135deg, #ffd8a8 0%, #ffccbc 100%); border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; display: flex; align-items: center; justify-content: center; position: relative;">
                <span style="font-size: 8rem;">🐶🐱</span>
                <!-- Floating Elements -->
                <div class="animate-fade-up delay-400" style="position: absolute; top: 20px; right: 20px; background: white; padding: 1rem; border-radius: 12px; box-shadow: var(--shadow);">
                    <span style="color: var(--success); font-weight: bold;">✓ Medis Standby</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Features -->
    <section id="features" class="container" style="padding: 4rem 0;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <span style="color: var(--primary); font-weight: 600;">KENAPA KAMI?</span>
            <h2>Fasilitas Premium</h2>
        </div>
        <div class="grid">
            <div class="card animate-fade-up delay-100" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--secondary);">🛡️</div>
                <h3>Penitipan Aman</h3>
                <p>Area bermain CCTV 24 jam dan pengawasan staf profesional.</p>
            </div>
            <div class="card animate-fade-up delay-200" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary);">📷</div>
                <h3>Update Harian</h3>
                <p>Kami kirimkan foto dan video kegiatan anabul setiap hari.</p>
            </div>
            <div class="card animate-fade-up delay-300" style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--success);">🩺</div>
                <h3>Kesehatan Terjamin</h3>
                <p>Pemeriksaan rutin dokter hewan dan makanan bergizi.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: white; padding: 2rem 0; text-align: center; border-top: 1px solid var(--border); margin-top: auto;">
        <p class="container">&copy; <?= date('Y') ?> Pet Daycare. Made with ❤️ and PHP.</p>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/main.js"></script>

</body>
</html>

<?php
// Determine current page for active state
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="assets/css/sidebar.css">

<!-- Mobile Toggle -->
<button class="sidebar-toggle">
    ☰
</button>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="brand-logo">
            <span class="icon">❤️</span> PetDaycare
        </a>
    </div>

    <nav class="nav-menu">
        <a href="admin_dashboard.php" class="nav-item <?= $currentPage == 'admin_dashboard.php' ? 'active' : '' ?>">
            <span class="icon">📊</span> Dashboard
        </a>
        
        <a href="admin_booking.php" class="nav-item <?= $currentPage == 'admin_booking.php' ? 'active' : '' ?>">
            <span class="icon">📅</span> Data Booking
        </a>
        
        <a href="admin_riwayat.php" class="nav-item <?= $currentPage == 'admin_riwayat.php' ? 'active' : '' ?>">
            <span class="icon">📂</span> Riwayat Booking
        </a>
        
        <a href="admin_user.php" class="nav-item <?= $currentPage == 'admin_user.php' ? 'active' : '' ?>">
            <span class="icon">👥</span> Data User
        </a>
        
        <a href="admin_hewan.php" class="nav-item <?= $currentPage == 'admin_hewan.php' ? 'active' : '' ?>">
            <span class="icon">🐾</span> Data Hewan
        </a>
        
        <a href="admin_laporan.php" class="nav-item <?= $currentPage == 'admin_laporan.php' ? 'active' : '' ?>">
            <span class="icon">💰</span> Laporan Keuangan
        </a>

        <a href="auth_process.php?logout=true" class="nav-item logout">
            <span class="icon">🚪</span> Logout
        </a>
    </nav>
</aside>

<script src="assets/js/sidebar.js"></script>

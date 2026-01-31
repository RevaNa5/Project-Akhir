<?php
require_once 'config.php';
requireAdmin();

// Stats
$totalBookings = $pdo->query("SELECT COUNT(*) FROM penitipan")->fetchColumn();
$todayBookings = $pdo->query("SELECT COUNT(*) FROM penitipan WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total_biaya) FROM penitipan WHERE status = 'selesai'")->fetchColumn();

// Latest Bookings (Limit 5)
$stmt = $pdo->query("SELECT p.*, u.nama as nama_pemilik, h.nama_hewan, h.jenis 
                     FROM penitipan p 
                     JOIN users u ON p.user_id = u.id 
                     JOIN detail_penitipan dp ON p.id = dp.penitipan_id
                     JOIN hewan h ON dp.hewan_id = h.id
                     ORDER BY p.id DESC LIMIT 5");
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="admin-layout">
        
        <?php include 'components/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="flex justify-between items-center" style="margin-bottom: 2rem;">
                <h2>👋 Dashboard Overview</h2>
                <div style="color: var(--text-muted);"><?= date('l, d F Y') ?></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid" style="margin-bottom: 2rem;">
                <div class="card animate-slide" style="animation-delay: 0.1s;">
                    <p style="margin: 0; font-size: 0.9rem; text-transform: uppercase;">Total Booking</p>
                    <h2 style="font-size: 2.5rem; color: var(--primary); margin: 0;"><?= $totalBookings ?></h2>
                </div>
                <div class="card animate-slide" style="animation-delay: 0.2s;">
                    <p style="margin: 0; font-size: 0.9rem; text-transform: uppercase;">Booking Hari Ini</p>
                    <h2 style="font-size: 2.5rem; color: var(--secondary); margin: 0;"><?= $todayBookings ?></h2>
                </div>
                <div class="card animate-slide" style="animation-delay: 0.3s;">
                    <p style="margin: 0; font-size: 0.9rem; text-transform: uppercase;">Pendapatan</p>
                    <h2 style="font-size: 2.5rem; color: var(--success); margin: 0;">Rp <?= number_format($revenue ?? 0) ?></h2>
                </div>
            </div>

            <!-- Table Preview -->
            <div class="card animate-slide" style="animation-delay: 0.4s;">
                <div class="flex justify-between items-center" style="margin-bottom: 1rem;">
                    <h3>Booking Terbaru</h3>
                    <a href="admin_booking.php" class="btn btn-outline" style="font-size: 0.8rem;">Lihat Semua</a>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Pemilik</th>
                                <th>Hewan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['nama_pemilik']) ?></td>
                                <td><?= htmlspecialchars($b['nama_hewan']) ?></td>
                                <td><?= date('d/m', strtotime($b['tanggal_masuk'])) ?></td>
                                <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

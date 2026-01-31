<?php
require_once 'config.php';
requireLogin();
if (isAdmin()) redirect('admin_dashboard.php');

$user_id = $_SESSION['user_id'];

// Stats
$totalPets = $pdo->prepare("SELECT COUNT(*) FROM hewan WHERE user_id = ?");
$totalPets->execute([$user_id]);
$countPets = $totalPets->fetchColumn();

// ... other queries same as before ...
$activeBookings = $pdo->prepare("SELECT COUNT(*) FROM penitipan WHERE user_id = ? AND status IN ('pending', 'menitipkan')");
$activeBookings->execute([$user_id]);
$countActive = $activeBookings->fetchColumn();

// Recent Bookings
$stmt = $pdo->prepare("SELECT p.*, h.nama_hewan, h.jenis 
                       FROM penitipan p 
                       JOIN detail_penitipan dp ON p.id = dp.penitipan_id 
                       JOIN hewan h ON dp.hewan_id = h.id 
                       WHERE p.user_id = ? ORDER BY p.id DESC LIMIT 5");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pet Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container flex justify-between items-center">
            <a href="index.php" class="nav-brand"><span>🐾</span> PetDaycare</a>
            <div class="nav-links flex items-center">
                <span class="text-muted" style="margin-right: 1rem;">Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b></span>
                <a href="auth_process.php?logout=true" class="btn btn-outline" style="padding: 0.5rem 1rem; margin: 0; font-size: 0.8rem;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 2rem;">
        
        <div class="flex justify-between items-center" style="margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="margin: 0;">Dashboard Pelanggan</h2>
                <p style="margin: 0;">Pantau anabul kesayangan Anda dari sini.</p>
            </div>
            <div class="flex gap-4">
                <a href="pet_manage.php" class="btn btn-secondary">🐾 Tambah Hewan</a>
                <a href="booking.php" class="btn btn-primary">📅 Booking Baru</a>
            </div>
        </div>

        <!-- Summary Cards with Hover -->
        <div class="grid" style="margin-bottom: 3rem;">
            <!-- Clickable Total Hewan Card -->
            <a href="data_hewan.php" class="card card-hover flex items-center gap-4">
                <div style="background: #e3f2fd; padding: 1rem; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    🐶
                </div>
                <div>
                    <h3 style="margin: 0; color: var(--text-main);"><?= $countPets ?></h3>
                    <p style="margin: 0; font-size: 0.9rem; color: var(--text-muted);">Total Hewan (Kelola)</p>
                </div>
                <div style="margin-left: auto; color: var(--secondary);">➜</div>
            </a>

            <div class="card flex items-center gap-4">
                <div style="background: #fff3e0; padding: 1rem; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    ⏳
                </div>
                <div>
                    <h3 style="margin: 0;"><?= $countActive ?></h3>
                    <p style="margin: 0; font-size: 0.9rem;">Sedang Menginap</p>
                </div>
            </div>

            <div class="card flex items-center gap-4">
                <div style="background: #e8f5e9; padding: 1rem; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    ✅
                </div>
                <div>
                    <h3 style="margin: 0;">Siap</h3>
                    <p style="margin: 0; font-size: 0.9rem;">Booking Selesai</p>
                </div>
            </div>
        </div>

        <!-- Recent Table -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem;">Riwayat Penitipan Terakhir</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Hewan</th>
                            <th>Tanggal</th>
                            <th>Status Badge</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr><td colspan="4" style="text-align: center;">Belum ada data booking.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 600;"><?= htmlspecialchars($b['nama_hewan']) ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($b['jenis']) ?></div>
                                </td>
                                <td><?= date('d M', strtotime($b['tanggal_masuk'])) ?> <br> <small>s/d <?= date('d M', strtotime($b['tanggal_keluar'])) ?></small></td>
                                <td>
                                    <span class="badge badge-<?= $b['status'] ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Detail</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

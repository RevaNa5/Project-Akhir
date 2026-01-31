<?php
require_once 'config.php';
requireLogin();

if (!isset($_GET['id'])) {
    if (isAdmin()) redirect('admin_booking.php');
    else redirect('dashboard.php');
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Query Logic: Secure Check
// If Admin: Can see any. If User: Can only see theirs.
if (isAdmin()) {
    $stmt = $pdo->prepare("SELECT p.*, u.nama as nama_pemilik, h.nama_hewan, h.jenis, h.umur, h.ras 
                           FROM penitipan p 
                           JOIN users u ON p.user_id = u.id 
                           JOIN detail_penitipan dp ON p.id = dp.penitipan_id
                           JOIN hewan h ON dp.hewan_id = h.id
                           WHERE p.id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("SELECT p.*, h.nama_hewan, h.jenis, h.umur, h.ras 
                           FROM penitipan p 
                           JOIN detail_penitipan dp ON p.id = dp.penitipan_id
                           JOIN hewan h ON dp.hewan_id = h.id
                           WHERE p.id = ? AND p.user_id = ?");
    $stmt->execute([$id, $user_id]);
}

$booking = $stmt->fetch();

if (!$booking) {
    echo "Booking not found or access denied.";
    exit;
}

// Handle Status Update (Admin Only)
if (isset($_POST['update_status']) && isAdmin()) {
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE penitipan SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    setFlashData('success', 'Status updated successfully');
    header("Location: booking_detail.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Detail #<?= $id ?> - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
    <?php if (isAdmin()): ?>
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <?php endif; ?>
</head>
<body>
    <?php if (isAdmin()): ?>
        <div class="admin-layout">
        <?php include 'components/sidebar.php'; ?>
        <main class="main-content">
    <?php else: ?>
        <nav class="navbar">
            <div class="container flex justify-between items-center">
                <a href="index.php" class="nav-brand"><span>🐾</span> PetDaycare</a>
                <div class="nav-links">
                    <a href="dashboard.php">Kembali ke Dashboard</a>
                </div>
            </div>
        </nav>
        <div class="container" style="padding-top: 2rem;">
    <?php endif; ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb animate-slide">
            <?php if (isAdmin()): ?>
                <a href="admin_dashboard.php">Dashboard</a> <span>/</span> 
                <a href="admin_booking.php">Booking</a> <span>/</span> 
                <span style="color: var(--text-muted);">Detail #<?= $id ?></span>
            <?php else: ?>
                <a href="dashboard.php">Dashboard</a> <span>/</span> 
                <span style="color: var(--text-muted);">Booking #<?= $id ?></span>
            <?php endif; ?>
        </div>

        <div class="card animate-slide" style="max-width: 800px; margin: 0 auto; animation-delay: 0.1s;">
            <div class="flex justify-between items-start" style="border-bottom: 1px solid var(--border); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <h2 style="margin: 0;">Booking #<?= $booking['id'] ?></h2>
                    <p style="margin: 0;">Dibuat pada: <?= date('d M Y H:i', strtotime($booking['created_at'])) ?></p>
                </div>
                <span class="badge badge-<?= $booking['status'] ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    <?= ucfirst($booking['status']) ?>
                </span>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 2rem;">
                <!-- Pet Info -->
                <div>
                    <h4 style="color: var(--secondary);">Informasi Hewan</h4>
                    <div style="background: #f8fafc; padding: 1rem; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-size: 1.2rem; font-weight: 600;"><?= htmlspecialchars($booking['nama_hewan']) ?></div>
                        <div class="text-muted"><?= htmlspecialchars($booking['jenis']) ?> • <?= htmlspecialchars($booking['ras']) ?></div>
                        <div class="text-muted"><?= $booking['umur'] ?> Tahun</div>
                    </div>
                </div>

                <!-- Booking Info -->
                <div>
                    <h4 style="color: var(--primary);">Detail Durasi</h4>
                    <div style="background: #f8fafc; padding: 1rem; border-radius: 12px; border: 1px solid var(--border);">
                        <div class="flex justify-between">
                            <span>Check-in:</span>
                            <strong><?= date('d M Y', strtotime($booking['tanggal_masuk'])) ?></strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Check-out:</span>
                            <strong><?= date('d M Y', strtotime($booking['tanggal_keluar'])) ?></strong>
                        </div>
                        <hr style="margin: 0.5rem 0; border: 0; border-top: 1px dashed #cbd5e0;">
                        <div class="flex justify-between" style="font-size: 1.1rem; color: var(--success); font-weight: 600;">
                            <span>Total Biaya:</span>
                            <span>Rp <?= number_format($booking['total_biaya']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <?php if ($booking['layanan_tambahan']): ?>
            <div style="margin-bottom: 1.5rem;">
                <h4>Layanan Tambahan</h4>
                <p><?= htmlspecialchars($booking['layanan_tambahan']) ?></p>
            </div>
            <?php endif; ?>

            <!-- Daily Report -->
            <?php if ($booking['laporan_harian']): ?>
            <div style="margin-bottom: 1.5rem;">
                <h4>📝 Laporan Harian</h4>
                <div style="background: #fff8e1; color: #5d4037; padding: 1rem; border-radius: 12px; border-left: 4px solid #ffb74d;">
                    <?= nl2br(htmlspecialchars($booking['laporan_harian'])) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Admin Actions -->
            <?php if (isAdmin()): ?>
            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <h4>Update Status</h4>
                <form action="" method="POST" class="flex gap-2">
                    <select name="status" class="form-control" style="max-width: 200px;">
                        <option value="pending" <?= $booking['status']=='pending'?'selected':'' ?>>Pending</option>
                        <option value="menitipkan" <?= $booking['status']=='menitipkan'?'selected':'' ?>>Menitipkan</option>
                        <option value="selesai" <?= $booking['status']=='selesai'?'selected':'' ?>>Selesai</option>
                        <option value="batal" <?= $booking['status']=='batal'?'selected':'' ?>>Batal</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="admin_booking.php" class="btn btn-outline">Kembali</a>
                </form>
            </div>
            <?php else: ?>
            <div style="text-align: right; margin-top: 2rem;">
                <a href="dashboard.php" class="btn btn-outline">Kembali ke Dashboard</a>
            </div>
            <?php endif; ?>

        </div>

    <?php if (isAdmin()): ?>
        </main>
        </div>
    <?php else: ?>
        </div>
    <?php endif; ?>
</body>
</html>

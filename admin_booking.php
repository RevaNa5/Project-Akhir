<?php
require_once 'config.php';
requireAdmin();

// Get Active Bookings Only (Pending / Menitipkan)
$stmt = $pdo->query("SELECT p.*, u.nama as nama_pemilik, h.nama_hewan, h.jenis 
                     FROM penitipan p 
                     JOIN users u ON p.user_id = u.id 
                     JOIN detail_penitipan dp ON p.id = dp.penitipan_id
                     JOIN hewan h ON dp.hewan_id = h.id
                     WHERE p.status IN ('pending', 'menitipkan')
                     ORDER BY p.tanggal_masuk ASC");
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking Aktif - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'components/sidebar.php'; ?>

        <main class="main-content">
            <h2 style="margin-bottom: 2rem;">📅 Booking Aktif</h2>

            <?php if (isset($_SESSION['flash'])): ?>
                <div class="toast toast-<?= $_SESSION['flash']['status'] == 'error' ? 'error' : 'success' ?>">
                    <?= $_SESSION['flash']['message'] ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="card animate-slide">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>Hewan</th>
                                <th>Check In - Out</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td>#<?= $b['id'] ?></td>
                                <td><?= htmlspecialchars($b['nama_pemilik']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($b['nama_hewan']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($b['jenis']) ?></small>
                                </td>
                                <td>
                                    <?= date('d M', strtotime($b['tanggal_masuk'])) ?> - 
                                    <?= date('d M', strtotime($b['tanggal_keluar'])) ?>
                                </td>
                                <td>
                                    <form action="admin_process.php" method="POST">
                                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                        <input type="hidden" name="update_status" value="1">
                                        <select name="status" onchange="this.form.submit()" class="form-control" style="padding: 0.3rem; font-size: 0.85rem; width: auto; border-color: var(--warning);">
                                            <option value="pending" <?= $b['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="menitipkan" <?= $b['status'] == 'menitipkan' ? 'selected' : '' ?>>Menitipkan</option>
                                            <option value="selesai">Selesai (Arsipkan)</option>
                                            <option value="batal">Batal</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="booking_detail.php?id=<?= $b['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Detail</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($bookings)): ?>
                                <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Tidak ada booking aktif saat ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

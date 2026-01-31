<?php
require_once 'config.php';
requireAdmin();

// Get History Only (Selesai / Batal)
$stmt = $pdo->query("SELECT p.*, u.nama as nama_pemilik, h.nama_hewan, h.jenis 
                     FROM penitipan p 
                     JOIN users u ON p.user_id = u.id 
                     JOIN detail_penitipan dp ON p.id = dp.penitipan_id
                     JOIN hewan h ON dp.hewan_id = h.id
                     WHERE p.status IN ('selesai', 'batal')
                     ORDER BY p.id DESC");
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'components/sidebar.php'; ?>

        <main class="main-content">
            <h2 style="margin-bottom: 2rem;">📂 Riwayat Booking</h2>

            <div class="card animate-slide">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik</th>
                                <th>Hewan</th>
                                <th>Tanggal Selesai</th>
                                <th>Status Akhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                            <tr style="opacity: 0.8;">
                                <td>#<?= $h['id'] ?></td>
                                <td><?= htmlspecialchars($h['nama_pemilik']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($h['nama_hewan']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($h['jenis']) ?></small>
                                </td>
                                <td><?= date('d M Y', strtotime($h['updated_at'] ?? $h['tanggal_keluar'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $h['status'] ?>"><?= ucfirst($h['status']) ?></span>
                                </td>
                                <td>
                                    <a href="booking_detail.php?id=<?= $h['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Detail</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($history)): ?>
                                <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada riwayat booking.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

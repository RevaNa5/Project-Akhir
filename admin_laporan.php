<?php
require_once 'config.php';
requireAdmin();

// Get Completed Bookings
$stmt = $pdo->query("SELECT p.*, u.nama as nama_pemilik 
                     FROM penitipan p 
                     JOIN users u ON p.user_id = u.id 
                     WHERE p.status = 'selesai'
                     ORDER BY p.tanggal_keluar DESC");
$reports = $stmt->fetchAll();

$totalRevenue = $pdo->query("SELECT SUM(total_biaya) FROM penitipan WHERE status = 'selesai'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'components/sidebar.php'; ?>

        <main class="main-content">
            <h2 style="margin-bottom: 2rem;">💰 Laporan Keuangan</h2>

            <div class="grid" style="margin-bottom: 2rem;">
                <div class="card">
                    <h3>Total Pendapatan</h3>
                    <h1 style="color: var(--success);">Rp <?= number_format($totalRevenue ?? 0) ?></h1>
                </div>
            </div>

            <div class="card animate-slide">
                <h3>Riwayat Transaksi Selesai</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal Selesai</th>
                                <th>Pemilik</th>
                                <th>Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $r): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($r['tanggal_keluar'])) ?></td>
                                <td><?= htmlspecialchars($r['nama_pemilik']) ?></td>
                                <td style="font-weight: bold; color: var(--success);">
                                    Rp <?= number_format($r['total_biaya']) ?>
                                </td>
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

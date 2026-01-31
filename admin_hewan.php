<?php
require_once 'config.php';
requireAdmin();

$stmt = $pdo->query("SELECT h.*, u.nama as pemilik FROM hewan h JOIN users u ON h.user_id = u.id ORDER BY h.id DESC");
$pets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan - PetDaycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'components/sidebar.php'; ?>

        <main class="main-content">
            <h2 style="margin-bottom: 2rem;">🐾 Data Hewan</h2>

            <div class="card animate-slide">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Hewan</th>
                                <th>Jenis</th>
                                <th>Pemilik</th>
                                <th>Umur</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pets as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($p['nama_hewan']) ?></strong>
                                    <br><small class="text-muted"><?= htmlspecialchars($p['ras']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($p['jenis']) ?></td>
                                <td><?= htmlspecialchars($p['pemilik']) ?></td>
                                <td><?= $p['umur'] ?> Tahun</td>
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

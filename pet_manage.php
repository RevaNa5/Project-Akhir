<?php
require_once 'config.php';
requireLogin();

$id = '';
$nama_hewan = '';
$jenis = '';
$ras = '';
$umur = '';
$catatan = '';
$alergi = '';
$riwayat_vaksin = '';
$is_edit = false;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM hewan WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $pet = $stmt->fetch();
    
    if ($pet) {
        $is_edit = true;
        $nama_hewan = $pet['nama_hewan'];
        $jenis = $pet['jenis'];
        $ras = $pet['ras'];
        $umur = $pet['umur'];
        $catatan = $pet['catatan'];
        $alergi = $pet['alergi'];
        $riwayat_vaksin = $pet['riwayat_vaksin'];
    } else {
        setFlashData('error', 'Data hewan tidak ditemukan.');
        redirect('dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_edit ? 'Edit' : 'Tambah' ?> Hewan - Pet Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container animate-fade-in" style="max-width: 800px; margin-top: 4rem;">
        <div class="card">
            <div class="flex justify-between items-center" style="margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;">
                <h2><?= $is_edit ? 'Edit Profil Hewan' : 'Registrasi Hewan Baru' ?></h2>
                <a href="dashboard.php" class="btn btn-outline" style="padding: 0.5rem 1rem; border-radius: 99px;">&larr; Kembali</a>
            </div>

            <form action="pet_process.php" method="POST">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                <?php endif; ?>

                <div class="grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="form-group">
                        <label>Nama Hewan</label>
                        <input type="text" name="nama_hewan" class="form-control" value="<?= htmlspecialchars($nama_hewan) ?>" required placeholder="Contoh: Bobi">
                    </div>

                    <div class="form-group">
                        <label>Jenis Hewan</label>
                        <select name="jenis" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Kucing" <?= $jenis == 'Kucing' ? 'selected' : '' ?>>Kucing</option>
                            <option value="Anjing" <?= $jenis == 'Anjing' ? 'selected' : '' ?>>Anjing</option>
                            <option value="Kelinci" <?= $jenis == 'Kelinci' ? 'selected' : '' ?>>Kelinci</option>
                            <option value="Lainnya" <?= $jenis == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ras (Opsional)</label>
                        <input type="text" name="ras" class="form-control" value="<?= htmlspecialchars($ras) ?>" placeholder="Contoh: Persia / Golden Retriever">
                    </div>

                    <div class="form-group">
                        <label>Umur (Tahun)</label>
                        <input type="number" name="umur" class="form-control" value="<?= htmlspecialchars($umur) ?>" required min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Alergi / Pantangan Makanan</label>
                    <input type="text" name="alergi" class="form-control" value="<?= htmlspecialchars($alergi) ?>" placeholder="Contoh: Tidak boleh makan ikan, alergi ayam">
                </div>

                <div class="form-group">
                    <label>Riwayat Vaksin</label>
                    <input type="text" name="riwayat_vaksin" class="form-control" value="<?= htmlspecialchars($riwayat_vaksin) ?>" placeholder="Contoh: Lengkap / Booster 1 / Belum ada">
                </div>

                <div class="form-group">
                    <label>Catatan Khusus (Karakter, Kebiasaan, dll)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Suka digaruk di belakang telinga..."><?= htmlspecialchars($catatan) ?></textarea>
                </div>

                <button type="submit" name="<?= $is_edit ? 'update' : 'add' ?>" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    <?= $is_edit ? 'SIMPAN PERUBAHAN' : 'TAMBAH HEWAN KESAYANGAN' ?>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
